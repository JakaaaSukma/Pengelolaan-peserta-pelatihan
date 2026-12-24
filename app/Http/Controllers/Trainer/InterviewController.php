<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\InterviewConfirmation;
use App\Models\Notification;
use App\Models\User;
use App\Services\MemberDirectoryFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InterviewController extends Controller
{
    public function index(): View
    {
        $interviews = Interview::with(['member.profile', 'confirmation'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc')
            ->paginate(10);

        $members = User::where('role', 'member')
            ->with('profile:id,user_id,code_reff')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'created_at']);
        $codeReffOptions = MemberDirectoryFilter::codeReffOptions();

        return view('trainer.interviews.index', compact('interviews', 'members', 'codeReffOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'member_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'member')],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', Rule::exists('users', 'id')->where('role', 'member')],
            'perusahaan' => ['required', 'string', 'max:150'],
            'posisi' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'jam' => ['required'],
            'tipe' => ['required', 'in:offline,online'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'url:http,https', 'max:255'],
        ], [
            'member_id.exists' => 'Kandidat member yang dipilih tidak valid.',
            'member_ids.*.exists' => 'Salah satu kandidat member yang dipilih tidak valid.',
            'perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'posisi.required' => 'Posisi pekerjaan wajib diisi.',
            'tanggal.required' => 'Tanggal wawancara wajib diisi.',
            'jam.required' => 'Jam wawancara wajib diisi.',
        ]);

        $targetMemberIds = collect($validated['member_ids'] ?? [])
            ->when(filled($validated['member_id'] ?? null), fn ($c) => $c->push((int) $validated['member_id']))
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values();

        if ($targetMemberIds->isEmpty()) {
            return back()
                ->withErrors(['member_ids' => 'Pilih minimal 1 kandidat member (melalui daftar atau pencarian NIK).'])
                ->withInput();
        }

        $basePayload = collect($validated)
            ->except(['member_id', 'member_ids'])
            ->all();

        DB::transaction(function () use ($targetMemberIds, $basePayload) {
            foreach ($targetMemberIds as $memberId) {
                $interview = Interview::create(array_merge($basePayload, [
                    'member_id' => $memberId,
                ]));

                InterviewConfirmation::create([
                    'interview_id' => $interview->id,
                    'status' => 'menunggu',
                ]);

                Notification::create([
                    'user_id' => $memberId,
                    'judul' => 'Jadwal Interview Baru Masuk',
                    'pesan' => 'Anda dijadwalkan wawancara dengan ' . $basePayload['perusahaan'] . ' untuk posisi ' . $basePayload['posisi'] . ' pada tanggal ' . $interview->tanggal->format('d M Y') . '. Harap segera konfirmasi kehadiran Anda.',
                    'is_read' => false,
                ]);
            }
        });

        $count = $targetMemberIds->count();
        $message = $count === 1
            ? 'Jadwal interview berhasil dibuat dan diteruskan ke member.'
            : "Jadwal interview berhasil dibuat untuk {$count} peserta dan diteruskan ke seluruh kandidat terpilih.";

        return redirect()->route('trainer.interviews.index')
            ->with('success', $message);
    }

    public function update(Request $request, Interview $interview): RedirectResponse
    {
        $validated = $request->validate([
            'perusahaan' => ['required', 'string', 'max:150'],
            'posisi' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'jam' => ['required'],
            'tipe' => ['required', 'in:offline,online'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'url:http,https', 'max:255'],
            'hasil' => ['required', 'in:belum_ada,lolos,tidak_lolos,menunggu_hasil'],
            'feedback' => ['nullable', 'string'],
        ]);

        $interview->update($validated);

        return redirect()->route('trainer.interviews.index')
            ->with('success', 'Data interview berhasil diperbarui.');
    }

    public function destroy(Interview $interview): RedirectResponse
    {
        $interview->delete();

        return redirect()->route('trainer.interviews.index')
            ->with('success', 'Jadwal interview berhasil dihapus.');
    }

    public function updateResult(Request $request, Interview $interview): RedirectResponse
    {
        $validated = $request->validate([
            'hasil' => ['required', 'in:belum_ada,lolos,tidak_lolos,menunggu_hasil'],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        $interview->update($validated);

        $labels = [
            'lolos' => 'LOLOS',
            'tidak_lolos' => 'TIDAK LOLOS',
            'menunggu_hasil' => 'MENUNGGU HASIL',
        ];

        Notification::create([
            'user_id' => $interview->member_id,
            'judul' => 'Hasil Interview Dirilis: ' . $interview->perusahaan,
            'pesan' => 'Hasil wawancara Anda di ' . $interview->perusahaan . ' telah diperbarui menjadi: ' . ($labels[$validated['hasil']] ?? $validated['hasil']) . ($validated['feedback'] ? '. Feedback: ' . $validated['feedback'] : ''),
            'is_read' => false,
        ]);

        return back()->with('success', 'Hasil dan feedback interview berhasil disimpan.');
    }
}
