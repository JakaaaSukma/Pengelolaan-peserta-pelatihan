<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Training;
use App\Models\TrainingAttendance;
use App\Models\User;
use App\Services\MemberDirectoryFilter;
use App\Services\TrainingReminderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = Training::with(['trainer', 'attendances.member'])
            ->searchTagOrTitle($search);

        $trainings = $query->orderBy('tanggal', 'desc')
            ->orderBy('jam_mulai', 'desc')
            ->paginate(10)
            ->withQueryString();

        foreach ($trainings as $item) {
            $item->ensureAttendanceCode();
        }

        $inviteMembers = User::where('role', 'member')
            ->with('profile:id,user_id,code_reff')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'created_at']);
        $codeReffOptions = MemberDirectoryFilter::codeReffOptions();

        return view('trainer.trainings.index', compact('trainings', 'search', 'inviteMembers', 'codeReffOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'session_code' => ['nullable', 'string', 'min:3', 'max:20', 'regex:/^#?[A-Za-z0-9\-_]+$/'],
            'judul' => ['required', 'string', 'max:200'],
            'materi' => ['required', 'string'],
            'tipe' => ['required', 'in:offline,online'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
            'lokasi' => ['nullable', 'string', 'max:200'],
            'link_meeting' => ['nullable', 'url:http,https', 'max:255'],
            'platform' => ['nullable', 'string', 'max:100'],
            'attendance_code' => ['nullable', 'string', 'min:4', 'max:32', 'regex:/^[A-Za-z0-9\-_]+$/'],
            'invite_scope' => ['nullable', 'in:selected,all'],
            'member_ids' => ['required_if:invite_scope,selected', 'nullable', 'array', 'min:1'],
            'member_ids.*' => ['integer'],
        ], [
            'session_code.min' => 'Tanda kelas/sesi minimal 3 karakter.',
            'session_code.max' => 'Tanda kelas/sesi maksimal 20 karakter.',
            'session_code.regex' => 'Tanda kelas hanya boleh berisi huruf, angka, #, -, atau _ (misal: #plth01).',
            'judul.required' => 'Judul pelatihan wajib diisi.',
            'materi.required' => 'Materi pelatihan wajib diisi.',
            'tipe.required' => 'Tipe pelatihan wajib dipilih.',
            'tanggal.required' => 'Tanggal pelaksanaan wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'attendance_code.min' => 'Kode absensi minimal 4 karakter.',
            'attendance_code.max' => 'Kode absensi maksimal 32 karakter.',
            'attendance_code.regex' => 'Kode absensi hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'member_ids.required_if' => 'Pilih minimal 1 peserta yang akan diundang pada sesi pelatihan ini.',
            'member_ids.min' => 'Pilih minimal 1 peserta yang akan diundang pada sesi pelatihan ini.',
        ]);

        if (filled($validated['session_code'] ?? null)) {
            $normalizedSessionCode = Training::normalizeSessionCode($validated['session_code']);
            if (Training::where('session_code', $normalizedSessionCode)->exists()) {
                return back()
                    ->withErrors(['session_code' => 'Tanda kelas ' . $normalizedSessionCode . ' sudah digunakan oleh sesi lain.'])
                    ->withInput();
            }
            $validated['session_code'] = $normalizedSessionCode;
        } else {
            unset($validated['session_code']);
        }

        $customCode = $validated['attendance_code'] ?? null;
        $inviteScope = $validated['invite_scope'] ?? 'all';
        $selectedIds = array_values(array_unique(array_map('intval', $validated['member_ids'] ?? [])));
        unset($validated['attendance_code'], $validated['invite_scope'], $validated['member_ids']);

        if (filled($customCode) && Training::isCodeUsedByOtherSession($customCode)) {
            return back()
                ->withErrors(['attendance_code' => 'Kode absensi tersebut sudah digunakan oleh sesi pelatihan lain. Gunakan kode yang berbeda untuk tiap sesi.'])
                ->withInput();
        }

        if ($inviteScope === 'selected') {
            $members = User::where('role', 'member')
                ->with('profile')
                ->whereIn('id', $selectedIds)
                ->get();

            if ($members->isEmpty()) {
                return back()
                    ->withErrors(['member_ids' => 'Pilih minimal 1 peserta member yang valid untuk diundang.'])
                    ->withInput();
            }
        } else {
            $members = User::where('role', 'member')
                ->with('profile')
                ->whereHas('profile', function ($q) {
                    $q->whereIn('tahap_saat_ini', ['pelatihan', 'evaluasi', 'interview', 'penempatan_kerja']);
                })
                ->get();
        }

        $validated['trainer_id'] = Auth::id();
        $validated['is_invite_only'] = ($inviteScope === 'selected');
        $training = Training::create($validated);

        if (filled($customCode)) {
            $training->setAttendanceCode($customCode);
        } else {
            $training->ensureAttendanceCode();
        }

        foreach ($members as $member) {
            TrainingAttendance::firstOrCreate([
                'training_id' => $training->id,
                'member_id' => $member->id,
            ], [
                'status_kehadiran' => 'belum_mulai',
            ]);

            Notification::create([
                'user_id' => $member->id,
                'judul' => 'Jadwal Pelatihan Baru (' . $training->display_code . ')',
                'pesan' => 'Pelatihan ' . $training->display_code . ' telah ditambahkan: ' . $training->judul . ' pada tanggal ' . $training->tanggal->format('d M Y'),
                'is_read' => false,
            ]);
        }

        $reminderService = app(TrainingReminderService::class);
        $mailResult = $reminderService->sendScheduleEmails($training, $members, false);

        $redirect = redirect()->route('trainer.trainings.index')
            ->with('success', 'Jadwal pelatihan ' . $training->display_code . ' berhasil ditambahkan untuk ' . $members->count() . ' peserta terundang.');

        if ($mailResult['failed'] > 0) {
            $redirect->with('warning', $this->formatMailFailureWarning($mailResult));
        }

        return $redirect;
    }

    public function show(Training $training): View
    {
        $training->load(['trainer', 'attendances.member.profile']);
        $attendanceCodePlain = $training->ensureAttendanceCode();
        $members = User::where('role', 'member')->with('profile')->get();

        return view('trainer.trainings.show', compact('training', 'members', 'attendanceCodePlain'));
    }

    public function update(Request $request, Training $training): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'materi' => ['required', 'string'],
            'tipe' => ['required', 'in:offline,online'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
            'lokasi' => ['nullable', 'string', 'max:200'],
            'link_meeting' => ['nullable', 'url:http,https', 'max:255'],
            'platform' => ['nullable', 'string', 'max:100'],
        ]);

        $training->update($validated);

        if ($training->wasChanged(['judul', 'materi', 'tipe', 'tanggal', 'jam_mulai', 'jam_selesai', 'lokasi', 'link_meeting', 'platform'])) {
            $training->refresh();

            if ($training->is_invite_only) {
                $members = User::where('role', 'member')
                    ->with('profile')
                    ->whereHas('attendances', fn ($q) => $q->where('training_id', $training->id))
                    ->get();
            } else {
                $members = User::where('role', 'member')
                    ->with('profile')
                    ->where(function ($query) use ($training) {
                        $query->whereHas('attendances', fn ($q) => $q->where('training_id', $training->id))
                            ->orWhereHas('profile', fn ($q) => $q->whereIn('tahap_saat_ini', ['pelatihan', 'evaluasi', 'interview', 'penempatan_kerja']));
                    })
                    ->get();
            }

            foreach ($members as $member) {
                Notification::create([
                    'user_id' => $member->id,
                    'judul' => 'Pembaruan Jadwal (' . $training->display_code . ')',
                    'pesan' => 'Jadwal pelatihan ' . $training->display_code . ': ' . $training->judul . ' diperbarui untuk tanggal ' . $training->tanggal->format('d M Y') . '.',
                    'is_read' => false,
                ]);
            }

            $mailResult = app(TrainingReminderService::class)->sendScheduleEmails($training, $members, true);

            $redirect = redirect()->route('trainer.trainings.index')
                ->with('success', 'Data pelatihan berhasil diperbarui.');

            if ($mailResult['failed'] > 0) {
                $redirect->with('warning', $this->formatMailFailureWarning($mailResult));
            }

            return $redirect;
        }

        return redirect()->route('trainer.trainings.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    public function sendReminder(Training $training, TrainingReminderService $reminderService): RedirectResponse
    {
        $result = $reminderService->sendReminderForTraining($training, true);

        if ($result['total_members'] === 0) {
            return back()->with('warning', 'Belum ada peserta yang memenuhi syarat atau terdaftar pada sesi pelatihan ini.');
        }

        if ($result['failed'] > 0 && $result['sent'] === 0) {
            return back()->with('error', 'Gagal mengirim reminder email ke peserta: ' . ($result['last_error'] ?? 'Periksa konfigurasi SMTP .env dan jalankan php artisan config:clear.'));
        }

        $redirect = back()->with('success', 'Reminder jadwal pelatihan ' . $training->display_code . ' berhasil dikirim ke ' . $result['sent'] . ' peserta melalui email & notifikasi aplikasi.');

        if ($result['failed'] > 0) {
            $redirect->with('warning', $this->formatMailFailureWarning($result));
        }

        return $redirect;
    }

    public function destroy(Training $training): RedirectResponse
    {
        $training->delete();

        return redirect()->route('trainer.trainings.index')
            ->with('success', 'Jadwal pelatihan berhasil dihapus.');
    }

    public function updateAttendanceCode(Request $request, Training $training): RedirectResponse
    {
        $validated = $request->validate([
            'attendance_code' => ['required', 'string', 'min:4', 'max:32', 'regex:/^[A-Za-z0-9\-_]+$/'],
        ], [
            'attendance_code.required' => 'Kode absensi sesi wajib diisi.',
            'attendance_code.min' => 'Kode absensi minimal 4 karakter.',
            'attendance_code.max' => 'Kode absensi maksimal 32 karakter.',
            'attendance_code.regex' => 'Kode absensi hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'member_ids.required_if' => 'Pilih minimal 1 peserta yang akan diundang pada sesi pelatihan ini.',
            'member_ids.min' => 'Pilih minimal 1 peserta yang akan diundang pada sesi pelatihan ini.',
        ]);

        if (Training::isCodeUsedByOtherSession($validated['attendance_code'], $training->id)) {
            return back()->withErrors([
                'attendance_code' => 'Kode absensi ini sudah digunakan oleh sesi pelatihan lain. Setiap sesi wajib memiliki kode yang berbeda.',
            ]);
        }

        $training->setAttendanceCode($validated['attendance_code']);

        return back()->with('success', 'Kode absensi sesi berhasil diubah dan dienkripsi. Kode lama otomatis tidak berlaku.');
    }

    public function regenerateAttendanceCode(Training $training): RedirectResponse
    {
        $training->setAttendanceCode(Training::generateUniqueAttendanceCode());

        return back()->with('success', 'Kode absensi acak baru untuk sesi ini berhasil dibuat. Kode lama otomatis dinonaktifkan.');
    }

    public function updateAttendance(Request $request, Training $training): RedirectResponse
    {
        $validated = $request->validate([
            'attendances' => ['required', 'array'],
            'attendances.*.status_kehadiran' => ['required', 'in:belum_mulai,hadir,izin,sakit,alpa,reschedule,ditolak'],
            'attendances.*.nilai' => ['nullable', 'integer', 'min:0', 'max:100'],
            'attendances.*.catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'attendances.*.nilai.integer' => 'Nilai evaluasi harus berupa angka bulat.',
            'attendances.*.nilai.min' => 'Nilai evaluasi minimal 0.',
            'attendances.*.nilai.max' => 'Nilai evaluasi maksimal 100.',
        ]);

        foreach ($validated['attendances'] as $attendanceId => $data) {
            $attendance = TrainingAttendance::where('training_id', $training->id)
                ->where('id', $attendanceId)
                ->first();

            if ($attendance) {
                $rawNilai = $data['nilai'] ?? null;
                $payload = [
                    'status_kehadiran' => $data['status_kehadiran'],
                    'nilai' => ($rawNilai !== null && $rawNilai !== '') ? (int) $rawNilai : null,
                    'catatan' => $data['catatan'] ?? null,
                ];
                if ($data['status_kehadiran'] === 'ditolak' && ! $attendance->rejected_at) {
                    $payload['rejected_at'] = now();
                }
                if ($data['status_kehadiran'] === 'reschedule' && ! $attendance->reschedule_requested_at) {
                    $payload['reschedule_requested_at'] = now();
                }
                $attendance->update($payload);
            }
        }

        return back()->with('success', 'Absensi dan nilai peserta berhasil diperbarui.');
    }

    /**
     * Format a trainer-friendly warning when SMTP delivery fails or is partially blocked.
     *
     * @param  array{sent: int, failed: int, skipped_no_email: int, last_error: ?string}  $result
     */
    private function formatMailFailureWarning(array $result): string
    {
        $detail = $result['last_error']
            ? ' (' . $result['last_error'] . ')'
            : '';

        return 'Pengiriman email gagal ke ' . $result['failed'] . ' peserta' . $detail
            . '. Pastikan MAIL_MAILER=smtp, konfigurasi SMTP di .env benar, dan jalankan php artisan config:clear pada server.';
    }
}
