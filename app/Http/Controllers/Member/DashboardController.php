<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\Notification;
use App\Models\Placement;
use App\Models\Training;
use App\Models\TrainingAttendance;
use App\Models\TrainingModule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->load('profile', 'latestPlacement');
        $profile = $user->profile;

        // Next upcoming training (respecting selective invitations)
        $nextTraining = Training::with('trainer')
            ->visibleToMember($user)
            ->where('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->first();

        // Next upcoming interview
        $nextInterview = Interview::with('confirmation')
            ->where('member_id', $user->id)
            ->where('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal')
            ->orderBy('jam')
            ->first();

        // Recent Notifications
        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();
        $unreadNotificationsCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        // Attendance stats
        $totalTrainingsAttended = TrainingAttendance::where('member_id', $user->id)
            ->where('status_kehadiran', 'hadir')
            ->count();

        $totalInterviews = Interview::where('member_id', $user->id)->count();

        $timelineStages = $profile ? $profile->stage_details : [];
        $progressPercentage = $profile ? $profile->progress_percentage : 16;

        $featuredModules = TrainingModule::with('trainer')->latest()->take(6)->get();
        $upcomingTrainings = Training::with('trainer')
            ->visibleToMember($user)
            ->where('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->take(4)
            ->get();

        $latestPlacement = $user->latestPlacement;

        return view('member.dashboard', compact(
            'user',
            'profile',
            'latestPlacement',
            'nextTraining',
            'nextInterview',
            'notifications',
            'unreadNotificationsCount',
            'totalTrainingsAttended',
            'totalInterviews',
            'timelineStages',
            'progressPercentage',
            'featuredModules',
            'upcomingTrainings'
        ));
    }

    public function rejectPlacement(Request $request, Placement $placement): RedirectResponse
    {
        if ($placement->member_id !== Auth::id()) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if ($placement->status === 'ditolak') {
            return back()->with('info', 'Penawaran penempatan kerja ini sudah tercatat ditolak.');
        }

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'max:500'],
        ], [
            'alasan.required' => 'Alasan penolakan penempatan kerja wajib diisi.',
        ]);

        $placement->update([
            'status' => 'ditolak',
            'rejection_reason' => trim($validated['alasan']),
            'rejected_at' => now(),
        ]);

        $user = Auth::user();
        $trainers = User::where('role', 'trainer')->get();
        foreach ($trainers as $trainer) {
            Notification::create([
                'user_id' => $trainer->id,
                'judul' => 'Penolakan Penempatan Kerja: ' . $user->name,
                'pesan' => $user->name . ' menolak penempatan kerja di ' . $placement->perusahaan . ' (' . $placement->posisi . '). Alasan: ' . trim($validated['alasan']),
                'is_read' => false,
            ]);
        }

        return back()->with('success', 'Penolakan penempatan kerja di ' . $placement->perusahaan . ' telah dicatat.');
    }
}

