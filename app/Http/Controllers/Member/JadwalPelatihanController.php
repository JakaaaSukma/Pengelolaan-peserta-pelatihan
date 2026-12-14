<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\TrainingAttendance;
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
        }]);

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
        $offlineCount = Training::where('tipe', 'offline')->count();
        $onlineCount = Training::where('tipe', 'online')->count();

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
}
