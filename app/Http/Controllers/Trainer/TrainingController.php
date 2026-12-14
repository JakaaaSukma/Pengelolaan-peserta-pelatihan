<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Training;
use App\Models\TrainingAttendance;
use App\Models\User;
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

        return view('trainer.trainings.index', compact('trainings', 'search'));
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
            'link_meeting' => ['nullable', 'url', 'max:255'],
            'platform' => ['nullable', 'string', 'max:100'],
            'attendance_code' => ['nullable', 'string', 'min:4', 'max:32', 'regex:/^[A-Za-z0-9\-_]+$/'],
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
        unset($validated['attendance_code']);

        if (filled($customCode) && Training::isCodeUsedByOtherSession($customCode)) {
            return back()
                ->withErrors(['attendance_code' => 'Kode absensi tersebut sudah digunakan oleh sesi pelatihan lain. Gunakan kode yang berbeda untuk tiap sesi.'])
                ->withInput();
        }

        $validated['trainer_id'] = Auth::id();
        $training = Training::create($validated);

        if (filled($customCode)) {
            $training->setAttendanceCode($customCode);
        } else {
            $training->ensureAttendanceCode();
        }

        // Auto enroll active members
        $members = User::where('role', 'member')
            ->whereHas('profile', function ($q) {
                $q->whereIn('tahap_saat_ini', ['pelatihan', 'evaluasi', 'interview', 'penempatan_kerja']);
            })
            ->get();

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

        return redirect()->route('trainer.trainings.index')
            ->with('success', 'Jadwal pelatihan ' . $training->display_code . ' berhasil ditambahkan beserta kode absensi unik sesi ini.');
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
            'link_meeting' => ['nullable', 'url', 'max:255'],
            'platform' => ['nullable', 'string', 'max:100'],
        ]);

        $training->update($validated);

        return redirect()->route('trainer.trainings.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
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
            'attendances.*.status_kehadiran' => ['required', 'in:belum_mulai,hadir,izin,sakit,alpa'],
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
                $attendance->update([
                    'status_kehadiran' => $data['status_kehadiran'],
                    'nilai' => ($rawNilai !== null && $rawNilai !== '') ? (int) $rawNilai : null,
                    'catatan' => $data['catatan'] ?? null,
                ]);
            }
        }

        return back()->with('success', 'Absensi dan nilai peserta berhasil diperbarui.');
    }
}
