<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\MemberDeletionHistory;
use App\Models\MemberProfile;
use App\Models\Notification;
use App\Models\Placement;
use App\Models\ProgressNote;
use App\Models\PsikotestAttempt;
use App\Models\TrainingAttendance;
use App\Models\User;
use App\Services\MemberDeletionService;
use App\Services\MemberDirectoryFilter;
use App\Services\MemberNikLookupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $filters = MemberDirectoryFilter::extractFromRequest($request);
        $search = $filters['q'];
        $tahap = $filters['tahap'];

        $query = User::where('role', 'member')
            ->with(['profile', 'latestPlacement'])
            ->withCount([
                'attendances as trainings_attended_count' => fn ($q) => $q->where('status_kehadiran', 'hadir'),
                'attendances as training_rejections_count' => fn ($q) => $q->where('status_kehadiran', 'ditolak'),
                'attendances as training_reschedules_count' => fn ($q) => $q->where('status_kehadiran', 'reschedule'),
                'interviews as interviews_count',
                'placements as placement_rejections_count' => fn ($q) => $q->where('status', 'ditolak'),
            ])
            ->latest();

        MemberDirectoryFilter::apply($query, $filters);

        $members = $query->paginate(10)->withQueryString();
        $stages = MemberProfile::stageList();
        $codeReffOptions = MemberDirectoryFilter::codeReffOptions();
        $educationOptions = MemberDirectoryFilter::educationOptions();
        $progressOptions = MemberDirectoryFilter::progressOptions();
        $placementOptions = MemberDirectoryFilter::placementOptions();
        $exportMembersList = User::where('role', 'member')
            ->with('profile:id,user_id,tahap_saat_ini,jurusan')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
        $deletionHistoryCount = MemberDeletionHistory::count();

        return view('trainer.members.index', compact(
            'members',
            'filters',
            'search',
            'tahap',
            'stages',
            'codeReffOptions',
            'educationOptions',
            'progressOptions',
            'placementOptions',
            'exportMembersList',
            'deletionHistoryCount'
        ));
    }

    public function deletionHistory(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $actorType = trim((string) $request->query('actor_type', ''));

        $query = MemberDeletionHistory::query()->latest('deleted_at');

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('member_name', 'like', "%{$search}%")
                    ->orWhere('member_email', 'like', "%{$search}%")
                    ->orWhere('code_reff', 'like', "%{$search}%")
                    ->orWhere('deleted_by_name', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('alasan', 'like', "%{$search}%");
            });
        }

        if (in_array($actorType, ['instruktur', 'sistem'], true)) {
            $query->where('deleted_by_type', $actorType);
        }

        $histories = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => MemberDeletionHistory::count(),
            'instruktur' => MemberDeletionHistory::where('deleted_by_type', 'instruktur')->count(),
            'sistem' => MemberDeletionHistory::where('deleted_by_type', 'sistem')->count(),
        ];

        return view('trainer.members.deletion-history', compact(
            'histories',
            'search',
            'actorType',
            'stats'
        ));
    }

    public function destroy(Request $request, User $member): RedirectResponse
    {
        if (! $member->isMember()) {
            abort(404);
        }

        $validated = $request->validate([
            'alasan' => ['nullable', 'string', 'max:500'],
        ]);

        $memberName = $member->name;

        MemberDeletionService::deleteMember(
            member: $member,
            actor: Auth::user(),
            ipAddress: $request->ip(),
            reason: $validated['alasan'] ?? null,
            userAgent: $request->userAgent(),
        );

        return redirect()
            ->route('trainer.members.index')
            ->with('success', 'Member "' . $memberName . '" berhasil dihapus dan tercatat dalam Riwayat Penghapusan Member.');
    }

    public function show(User $member): View
    {
        if (! $member->isMember()) {
            abort(404);
        }

        $member->load([
            'profile',
            'latestPlacement',
            'placements',
            'attendances.training.trainer',
            'interviews.confirmation',
            'progressNotesAsMember.trainer',
            'psikotestAttempts.answers',
        ]);

        foreach ($member->psikotestAttempts as $psikotest) {
            $psikotest->syncExpirationIfNeeded();
        }

        $stages = MemberProfile::stageList();
        $timelineStages = $member->profile ? $member->profile->stage_details : [];

        $memberActivityStats = [
            'trainings_attended' => $member->attendances->where('status_kehadiran', 'hadir')->count(),
            'interviews' => $member->interviews->count(),
            'training_rejections' => $member->attendances->where('status_kehadiran', 'ditolak')->count(),
            'training_reschedules' => $member->attendances->where('status_kehadiran', 'reschedule')->count(),
            'placement_rejections' => $member->placements->where('status', 'ditolak')->count(),
        ];

        return view('trainer.members.show', compact('member', 'stages', 'timelineStages', 'memberActivityStats'));
    }

    public function lookupByNik(Request $request, MemberNikLookupService $lookupService): JsonResponse
    {
        $validated = $request->validate([
            'niks' => ['required'],
        ], [
            'niks.required' => 'Masukkan minimal 1 NIK peserta terlebih dahulu.',
        ]);

        $rawNiks = $validated['niks'];
        if (is_string($rawNiks) && mb_strlen($rawNiks) > 5000) {
            return response()->json([
                'message' => 'Input NIK terlalu panjang (maksimal 5000 karakter).',
            ], 422);
        }

        $parsed = MemberNikLookupService::parseNiks($rawNiks);
        if (empty($parsed)) {
            return response()->json([
                'message' => 'Masukkan minimal 1 NIK yang valid.',
                'matched' => [],
                'not_found' => [],
                'requested_count' => 0,
            ], 422);
        }

        if (count($parsed) > 200) {
            return response()->json([
                'message' => 'Maksimal pencarian 200 NIK sekaligus.',
            ], 422);
        }

        return response()->json($lookupService->lookup($parsed));
    }

    public function viewBerkasLamaran(Request $request, User $member): StreamedResponse
    {
        if (! $member->isMember() || ! $member->profile) {
            abort(404, 'Data peserta tidak ditemukan.');
        }

        return $member->profile->streamBerkasLamaran($request->boolean('download'));
    }

    public function viewCv(Request $request, User $member): StreamedResponse
    {
        if (! $member->isMember() || ! $member->profile) {
            abort(404, 'Data peserta tidak ditemukan.');
        }

        return $member->profile->streamCv($request->boolean('download'));
    }

    public function viewFollowProof(Request $request, User $member, int $slot): StreamedResponse
    {
        if (! $member->isMember() || ! $member->profile || ! in_array($slot, [1, 2], true)) {
            abort(404, 'Data peserta tidak ditemukan.');
        }

        return $member->profile->streamFollowProof($slot, $request->boolean('download'));
    }

    public function resetPsikotest(User $member, PsikotestAttempt $attempt): RedirectResponse
    {
        if (! $member->isMember() || $attempt->user_id !== $member->id) {
            abort(404);
        }

        $attempt->delete();

        return back()->with('success', 'Sesi psikotest peserta berhasil direset. Peserta dapat mengerjakan tes ulang dengan paket soal acak baru.');
    }

    public function updateStage(Request $request, User $member): RedirectResponse
    {
        if (! $member->isMember()) {
            abort(404);
        }

        $validated = $request->validate([
            'tahap' => ['required', 'in:pendaftaran,melengkapi_data,pelatihan,evaluasi,interview,penempatan_kerja'],
        ]);

        $this->applyStageUpdate($member, $validated['tahap']);

        return back()->with('success', 'Tahap perjalanan member ' . $member->name . ' berhasil diperbarui.');
    }

    public function bulkUpdateStage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_ids' => ['required', 'array', 'min:1'],
            'member_ids.*' => ['integer'],
            'tahap' => ['required', 'in:pendaftaran,melengkapi_data,pelatihan,evaluasi,interview,penempatan_kerja'],
        ], [
            'member_ids.required' => 'Pilih minimal 1 member yang akan diperbarui.',
            'member_ids.min' => 'Pilih minimal 1 member yang akan diperbarui.',
            'tahap.required' => 'Tahap perjalanan tujuan wajib dipilih.',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['member_ids'])));
        $members = User::where('role', 'member')->whereIn('id', $ids)->get();

        if ($members->isEmpty()) {
            return back()->withErrors([
                'bulk_action' => 'Tidak ada peserta member valid yang terpilih.',
            ]);
        }

        DB::transaction(function () use ($members, $validated) {
            foreach ($members as $member) {
                $this->applyStageUpdate($member, $validated['tahap']);
            }
        });

        $stageLabel = MemberProfile::stageList()[$validated['tahap']]['label'] ?? $validated['tahap'];

        return back()->with('success', 'Tahap perjalanan ' . $members->count() . ' member berhasil diperbarui menjadi ' . $stageLabel . '.');
    }

    public function addNote(Request $request, User $member): RedirectResponse
    {
        if (! $member->isMember()) {
            abort(404);
        }

        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:1000'],
        ], [
            'catatan.required' => 'Catatan perkembangan tidak boleh kosong.',
        ]);

        ProgressNote::create([
            'member_id' => $member->id,
            'trainer_id' => Auth::id(),
            'catatan' => $validated['catatan'],
        ]);

        Notification::create([
            'user_id' => $member->id,
            'judul' => 'Catatan Perkembangan Baru',
            'pesan' => Auth::user()->name . ' menambahkan catatan perkembangan pada Buku Saku Anda.',
            'is_read' => false,
        ]);

        return back()->with('success', 'Catatan perkembangan berhasil ditambahkan.');
    }

    public function updatePlacement(Request $request, User $member): RedirectResponse
    {
        if (! $member->isMember()) {
            abort(404);
        }

        $validated = $request->validate([
            'perusahaan' => ['required', 'string', 'max:150'],
            'posisi' => ['required', 'string', 'max:150'],
            'tanggal_mulai' => ['nullable', 'date'],
            'status' => ['required', 'in:proses,ditempatkan,selesai,batal,ditolak'],
        ], [
            'perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'posisi.required' => 'Posisi pekerjaan wajib diisi.',
            'status.required' => 'Status penempatan wajib dipilih.',
        ]);

        $this->applyPlacementUpdate($member, $validated);

        return back()->with('success', 'Data penempatan kerja berhasil disimpan.');
    }

    public function bulkUpdatePlacement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_ids' => ['required', 'array', 'min:1'],
            'member_ids.*' => ['integer'],
            'perusahaan' => ['required', 'string', 'max:150'],
            'posisi' => ['required', 'string', 'max:150'],
            'tanggal_mulai' => ['nullable', 'date'],
            'status' => ['required', 'in:proses,ditempatkan,selesai,batal,ditolak'],
        ], [
            'member_ids.required' => 'Pilih minimal 1 member untuk diinput penempatan kerjanya.',
            'member_ids.min' => 'Pilih minimal 1 member untuk diinput penempatan kerjanya.',
            'perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'posisi.required' => 'Posisi pekerjaan wajib diisi.',
            'status.required' => 'Status penempatan wajib dipilih.',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['member_ids'])));
        $members = User::where('role', 'member')->whereIn('id', $ids)->get();

        if ($members->isEmpty()) {
            return back()->withErrors([
                'bulk_action' => 'Tidak ada peserta member valid yang terpilih.',
            ]);
        }

        $placementData = [
            'perusahaan' => $validated['perusahaan'],
            'posisi' => $validated['posisi'],
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'status' => $validated['status'],
        ];

        DB::transaction(function () use ($members, $placementData) {
            foreach ($members as $member) {
                $this->applyPlacementUpdate($member, $placementData);
            }
        });

        return back()->with('success', 'Data penempatan ' . $members->count() . ' member berhasil diperbarui (' . $validated['perusahaan'] . ' - ' . $validated['posisi'] . ').');
    }

    private function applyStageUpdate(User $member, string $tahap): void
    {
        $profile = MemberProfile::firstOrCreate(['user_id' => $member->id]);
        $profile->tahap_saat_ini = $tahap;
        $profile->save();

        $stageLabels = [
            'pendaftaran' => 'Pendaftaran',
            'melengkapi_data' => 'Melengkapi Data',
            'pelatihan' => 'Pelatihan Vokasi',
            'evaluasi' => 'Evaluasi Kompetensi',
            'interview' => 'Interview Mitra Industri',
            'penempatan_kerja' => 'Penempatan Kerja Resmi',
        ];

        Notification::create([
            'user_id' => $member->id,
            'judul' => 'Perubahan Tahap Perjalanan',
            'pesan' => 'Selamat! Trainer telah memperbarui tahap perjalanan Anda menjadi: ' . ($stageLabels[$tahap] ?? $tahap),
            'is_read' => false,
        ]);
    }

    /**
     * @param  array{perusahaan: string, posisi: string, tanggal_mulai?: string|null, status: string}  $validated
     */
    private function applyPlacementUpdate(User $member, array $validated): void
    {
        DB::transaction(function () use ($member, $validated) {
            $latest = Placement::where('member_id', $member->id)->latest('id')->first();
            $sameAssignment = $latest
                && $latest->perusahaan === $validated['perusahaan']
                && $latest->posisi === $validated['posisi']
                && $latest->status !== 'ditolak';

            $placement = $sameAssignment ? $latest : new Placement(['member_id' => $member->id]);
            $placement->fill($validated);
            if ($validated['status'] === 'ditolak' && ! $placement->rejected_at) {
                $placement->rejected_at = now();
            }
            $placement->save();

            if ($validated['status'] === 'ditempatkan') {
                $profile = MemberProfile::firstOrCreate(['user_id' => $member->id]);
                $profile->tahap_saat_ini = 'penempatan_kerja';
                $profile->save();
            }

            Notification::create([
                'user_id' => $member->id,
                'judul' => 'Pembaruan Status Penempatan Kerja',
                'pesan' => 'Status penempatan Anda di ' . $validated['perusahaan'] . ' sebagai ' . $validated['posisi'] . ' diperbarui menjadi: ' . strtoupper($validated['status']),
                'is_read' => false,
            ]);
        });
    }
}

