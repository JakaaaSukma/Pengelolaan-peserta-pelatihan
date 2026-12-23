<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Training;
use App\Models\TrainingAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class JadwalPelatihanController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = $request->query('tipe', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = Training::with(['trainer', 'modules', 'attendances' => function ($q) use ($user) {
            $q->where('member_id', $user->id);
        }])->visibleToMember($user);

        if (in_array($filter, ['offline', 'online'])) {
            $query->where('tipe', $filter);
        }

        $query->searchTagOrTitle($search);

        $trainings = $query->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        foreach ($trainings as $item) {
            $item->ensureAttendanceCode();
        }

        $upcomingCount = $trainings->where('tanggal', '>=', Carbon::today())->count();
        $offlineCount = Training::visibleToMember($user)->where('tipe', 'offline')->count();
        $onlineCount = Training::visibleToMember($user)->where('tipe', 'online')->count();

        return view('member.jadwal-pelatihan', compact(
            'trainings',
            'filter',
            'search',
            'upcomingCount',
            'offlineCount',
            'onlineCount'
        ));
    }

    public function checkIn(Request $request, Training $training): RedirectResponse
    {
        $user = Auth::user();
        $training->ensureAttendanceCode();

        $rateKey = 'training-absen:' . $user->id . ':' . $training->id . ':' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);

            return back()
                ->with('absen_error_training_id', $training->id)
                ->withErrors([
                    'attendance_code' => "Terlalu banyak percobaan kode absen yang salah untuk sesi ini. Coba lagi dalam {$seconds} detik.",
                ]);
        }

        $validated = $request->validate([
            'attendance_code' => ['required', 'string', 'min:3', 'max:32'],
        ], [
            'attendance_code.required' => 'Kode absensi dari Trainer wajib dimasukkan.',
            'attendance_code.min' => 'Format kode absensi terlalu pendek.',
            'attendance_code.max' => 'Format kode absensi maksimal 32 karakter.',
        ]);

        $existing = TrainingAttendance::where('training_id', $training->id)
            ->where('member_id', $user->id)
            ->first();

        if ($training->is_invite_only && ! $existing) {
            abort(403, 'Anda tidak termasuk peserta yang diundang pada sesi pelatihan ini.');
        }

        if ($existing && $existing->status_kehadiran === 'hadir') {
            return back()->with('info', 'Kehadiran Anda pada sesi ' . $training->display_code . ' (' . $training->judul . ') sudah tercatat sebelumnya.');
        }

        if (! $training->verifyAttendanceCode($validated['attendance_code'])) {
            RateLimiter::hit($rateKey, 60);

            return back()
                ->with('absen_error_training_id', $training->id)
                ->withErrors([
                    'attendance_code' => 'Kode absensi tidak valid atau sudah diubah oleh Trainer untuk sesi ' . $training->display_code . ' (' . $training->judul . ').',
                ]);
        }

        RateLimiter::clear($rateKey);

        DB::transaction(function () use ($training, $user, $existing) {
            if ($existing) {
                $existing->update([
                    'status_kehadiran' => 'hadir',
                    'checked_in_at' => now(),
                ]);
            } else {
                TrainingAttendance::create([
                    'training_id' => $training->id,
                    'member_id' => $user->id,
                    'status_kehadiran' => 'hadir',
                    'checked_in_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Absensi sesi ' . $training->display_code . ' (' . $training->judul . ') berhasil dicatat sebagai Hadir!');
    }

    public function requestReschedule(Request $request, Training $training): RedirectResponse
    {
        $user = Auth::user();

        $existing = TrainingAttendance::where('training_id', $training->id)
            ->where('member_id', $user->id)
            ->first();

        if ($training->is_invite_only && ! $existing) {
            abort(403, 'Anda tidak termasuk peserta yang diundang pada sesi pelatihan ini.');
        }

        if ($existing && $existing->status_kehadiran === 'hadir') {
            return back()->with('info', 'Anda sudah tercatat Hadir pada sesi ini sehingga tidak dapat mengajukan reschedule.');
        }

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'max:500'],
        ], [
            'alasan.required' => 'Alasan pengajuan reschedule wajib diisi.',
        ]);

        TrainingAttendance::updateOrCreate(
            [
                'training_id' => $training->id,
                'member_id' => $user->id,
            ],
            [
                'status_kehadiran' => 'reschedule',
                'reschedule_reason' => trim($validated['alasan']),
                'reschedule_requested_at' => now(),
            ]
        );

        $trainers = User::where('role', 'trainer')->get();
        foreach ($trainers as $trainer) {
            Notification::create([
                'user_id' => $trainer->id,
                'judul' => 'Pengajuan Reschedule Pelatihan: ' . $user->name,
                'pesan' => $user->name . ' mengajukan reschedule untuk kelas ' . $training->display_code . ' (' . $training->judul . '). Jadwal belum ditentukan dan menunggu dihubungi kembali oleh Trainer. Alasan: ' . trim($validated['alasan']),
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Pengajuan reschedule untuk sesi ' . $training->display_code . ' berhasil dikirim. Jadwal tidak langsung ditentukan, nanti Anda akan dihubungi kembali oleh Trainer.');
    }

    public function reject(Request $request, Training $training): RedirectResponse
    {
        $user = Auth::user();

        $existing = TrainingAttendance::where('training_id', $training->id)
            ->where('member_id', $user->id)
            ->first();

        if ($training->is_invite_only && ! $existing) {
            abort(403, 'Anda tidak termasuk peserta yang diundang pada sesi pelatihan ini.');
        }

        if ($existing && $existing->status_kehadiran === 'hadir') {
            return back()->with('info', 'Anda sudah tercatat Hadir pada sesi ini.');
        }

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penolakan pelatihan wajib diisi.',
        ]);

        TrainingAttendance::updateOrCreate(
            [
                'training_id' => $training->id,
                'member_id' => $user->id,
            ],
            [
                'status_kehadiran' => 'ditolak',
                'rejection_reason' => trim($validated['alasan']),
                'rejected_at' => now(),
            ]
        );

        $trainers = User::where('role', 'trainer')->get();
        foreach ($trainers as $trainer) {
            Notification::create([
                'user_id' => $trainer->id,
                'judul' => 'Penolakan Pelatihan: ' . $user->name,
                'pesan' => $user->name . ' menolak keikutsertaan kelas ' . $training->display_code . ' (' . $training->judul . '). Alasan: ' . trim($validated['alasan']),
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Konfirmasi penolakan pelatihan untuk sesi ' . $training->display_code . ' telah dicatat.');
    }
}
