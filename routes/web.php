<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Member\BukuSakuController;
use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use App\Http\Controllers\Member\JadwalInterviewController;
use App\Http\Controllers\Member\JadwalPelatihanController;
use App\Http\Controllers\Member\ModuleController as MemberModuleController;
use App\Http\Controllers\Member\OnboardingController;
use App\Http\Controllers\Member\PsikotestController as MemberPsikotestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Trainer\DashboardController as TrainerDashboardController;
use App\Http\Controllers\Trainer\ExportController as TrainerExportController;
use App\Http\Controllers\Trainer\InterviewController as TrainerInterviewController;
use App\Http\Controllers\Trainer\MemberController as TrainerMemberController;
use App\Http\Controllers\Trainer\ModuleController as TrainerModuleController;
use App\Http\Controllers\Trainer\RegistrationTokenController as TrainerRegistrationTokenController;
use App\Http\Controllers\Trainer\TrainingController as TrainerTrainingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Monitoring Member Pelatihan Kerja
|--------------------------------------------------------------------------
*/

// Root redirect (plus safe Google OAuth callback forwarding when redirect URI points to root)
Route::get('/', function (Request $request) {
    if ($request->session()->has('google_oauth_state')
        && $request->filled('state')
        && ($request->filled('code') || $request->filled('error'))) {
        return app(AuthController::class)->handleGoogleCallback($request);
    }

    if (Auth::check()) {
        return Auth::user()->isTrainer()
            ? redirect()->route('trainer.dashboard')
            : redirect()->route('member.dashboard');
    }
    return redirect()->route('login');
});

// Authentication & Registration
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:60,1')
        ->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register/verify-token', [AuthController::class, 'verifyRegistrationToken'])
        ->middleware('throttle:12,1')
        ->name('register.verify-token');
    Route::post('/register/reset-token', [AuthController::class, 'resetRegistrationToken'])->name('register.reset-token');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.post');
});
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/auth/google/cancel', [AuthController::class, 'cancelPendingGoogle'])->name('auth.google.cancel');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Universal Profile Redirect
Route::middleware('auth')->get('/profile', function () {
    return Auth::user()->isTrainer()
        ? redirect()->route('trainer.profile')
        : redirect()->route('member.profile');
})->name('profile');

// Universal Module Redirect
Route::middleware('auth')->get('/modul', function () {
    return Auth::user()->isTrainer()
        ? redirect()->route('trainer.modules.index')
        : redirect()->route('member.modules.index');
})->name('modules');

// Notification Read Actions (Member & Trainer)
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::post('/read-all', [NotificationController::class, 'markAllAsRead'])->name('read-all');
    Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('read');
});

// Member Routes
Route::middleware(['auth', 'role:member'])->prefix('member')->name('member.')->group(function () {
    // Onboarding (Form data pencari kerja)
    Route::get('/onboarding', [OnboardingController::class, 'create'])->name('onboarding');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    // Dashboard
    Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('dashboard');

    // Modul Pelatihan (PPT / PDF)
    Route::get('/modul', [MemberModuleController::class, 'index'])->name('modules.index');
    Route::get('/modul/{id}/preview', [MemberModuleController::class, 'preview'])->name('modules.preview');
    Route::get('/modul/{id}/download', [MemberModuleController::class, 'download'])->name('modules.download');

    // Buku Saku Digital
    Route::get('/buku-saku', [BukuSakuController::class, 'index'])->name('buku-saku');

    // Jadwal Pelatihan & Absensi Kode Sesi
    Route::get('/jadwal-pelatihan', [JadwalPelatihanController::class, 'index'])->name('jadwal-pelatihan');
    Route::post('/jadwal-pelatihan/{training}/absen', [JadwalPelatihanController::class, 'checkIn'])
        ->middleware('throttle:20,1')
        ->name('jadwal-pelatihan.absen');
    Route::post('/jadwal-pelatihan/{training}/reschedule', [JadwalPelatihanController::class, 'requestReschedule'])
        ->name('jadwal-pelatihan.reschedule');
    Route::post('/jadwal-pelatihan/{training}/tolak', [JadwalPelatihanController::class, 'reject'])
        ->name('jadwal-pelatihan.reject');

    // Penolakan Penawaran Penempatan Kerja
    Route::post('/penempatan/{placement}/tolak', [MemberDashboardController::class, 'rejectPlacement'])
        ->name('placement.reject');

    // Jadwal Interview & Konfirmasi Kehadiran
    Route::get('/jadwal-interview', [JadwalInterviewController::class, 'index'])->name('jadwal-interview');
    Route::post('/jadwal-interview/{interview}/confirm', [JadwalInterviewController::class, 'confirm'])->name('jadwal-interview.confirm');

    // Psikotest Peserta
    Route::prefix('psikotest')->name('psikotest.')->group(function () {
        Route::get('/', [MemberPsikotestController::class, 'index'])->name('index');
        Route::get('/matematika-dasar/contoh', [MemberPsikotestController::class, 'example'])->name('example');
        Route::post('/matematika-dasar/mulai', [MemberPsikotestController::class, 'start'])->name('start');
        Route::get('/attempt/{attempt}/soal/{no}', [MemberPsikotestController::class, 'question'])->name('question');
        Route::post('/attempt/{attempt}/soal/{no}', [MemberPsikotestController::class, 'saveAnswer'])->name('save-answer');
        Route::get('/attempt/{attempt}/review', [MemberPsikotestController::class, 'review'])->name('review');
        Route::post('/attempt/{attempt}/selesai', [MemberPsikotestController::class, 'finish'])->name('finish.post');
        Route::get('/attempt/{attempt}/selesai', [MemberPsikotestController::class, 'finished'])->name('finish');

        // Simulasi Tes Kraepelin
        Route::get('/simulasi/{mode}', [MemberPsikotestController::class, 'pauliShow'])
            ->whereIn('mode', ['kraepelin'])
            ->name('pauli.show');
        Route::post('/simulasi/{mode}/mulai', [MemberPsikotestController::class, 'pauliStart'])
            ->whereIn('mode', ['kraepelin'])
            ->name('pauli.start');
        Route::post('/simulasi/attempt/{attempt}/sync', [MemberPsikotestController::class, 'pauliSync'])->name('pauli.sync');
        Route::post('/simulasi/attempt/{attempt}/selesai', [MemberPsikotestController::class, 'pauliFinish'])->name('pauli.finish.post');
        Route::get('/simulasi/attempt/{attempt}/selesai', [MemberPsikotestController::class, 'pauliFinished'])->name('pauli.finish');

        // Tes Buta Warna (Ishihara)
        Route::get('/buta-warna/contoh', [MemberPsikotestController::class, 'butaWarnaExample'])->name('buta-warna.example');
        Route::post('/buta-warna/mulai', [MemberPsikotestController::class, 'butaWarnaStart'])->name('buta-warna.start');
        Route::get('/buta-warna/attempt/{attempt}/soal/{no}', [MemberPsikotestController::class, 'butaWarnaQuestion'])->name('buta-warna.question');
        Route::post('/buta-warna/attempt/{attempt}/soal/{no}', [MemberPsikotestController::class, 'butaWarnaSaveAnswer'])->name('buta-warna.save-answer');
        Route::get('/buta-warna/attempt/{attempt}/review', [MemberPsikotestController::class, 'butaWarnaReview'])->name('buta-warna.review');
        Route::post('/buta-warna/attempt/{attempt}/selesai', [MemberPsikotestController::class, 'butaWarnaFinish'])->name('buta-warna.finish.post');
        Route::get('/buta-warna/attempt/{attempt}/hasil', [MemberPsikotestController::class, 'butaWarnaResult'])->name('buta-warna.finish');
    });

    // Profil Akun Member, CV & Berkas Pelamaran PDF
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/cv', [ProfileController::class, 'viewCv'])->name('cv');
    Route::get('/berkas-lamaran', [ProfileController::class, 'viewBerkasLamaran'])->name('berkas-lamaran');
});

// Trainer Routes
Route::middleware(['auth', 'role:trainer'])->prefix('trainer')->name('trainer.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TrainerDashboardController::class, 'index'])->name('dashboard');

    // Modul Pelatihan (CRUD PPT / PDF)
    Route::get('/modul', [TrainerModuleController::class, 'index'])->name('modules.index');
    Route::post('/modul', [TrainerModuleController::class, 'store'])->name('modules.store');
    Route::get('/modul/{id}/preview', [TrainerModuleController::class, 'preview'])->name('modules.preview');
    Route::delete('/modul/{id}', [TrainerModuleController::class, 'destroy'])->name('modules.destroy');
    Route::get('/modul/{id}/download', [TrainerModuleController::class, 'download'])->name('modules.download');

    // Daftar & Detail Member
    Route::get('/members', [TrainerMemberController::class, 'index'])->name('members.index');
    Route::post('/members/lookup-nik', [TrainerMemberController::class, 'lookupByNik'])->name('members.lookup-nik');
    Route::get('/members/riwayat-hapus', [TrainerMemberController::class, 'deletionHistory'])->name('members.deletion-history');
    Route::post('/members/bulk-stage', [TrainerMemberController::class, 'bulkUpdateStage'])->name('members.bulk-stage');
    Route::post('/members/bulk-placement', [TrainerMemberController::class, 'bulkUpdatePlacement'])->name('members.bulk-placement');
    Route::get('/members/{member}', [TrainerMemberController::class, 'show'])->name('members.show');
    Route::delete('/members/{member}', [TrainerMemberController::class, 'destroy'])->name('members.destroy');
    Route::get('/members/{member}/berkas-lamaran', [TrainerMemberController::class, 'viewBerkasLamaran'])->name('members.berkas-lamaran');
    Route::get('/members/{member}/cv', [TrainerMemberController::class, 'viewCv'])->name('members.cv');
    Route::get('/members/{member}/follow-proof/{slot}', [TrainerMemberController::class, 'viewFollowProof'])
        ->whereIn('slot', ['1', '2'])
        ->name('members.follow-proof');
    Route::post('/members/{member}/stage', [TrainerMemberController::class, 'updateStage'])->name('members.update-stage');
    Route::post('/members/{member}/note', [TrainerMemberController::class, 'addNote'])->name('members.add-note');
    Route::post('/members/{member}/placement', [TrainerMemberController::class, 'updatePlacement'])->name('members.update-placement');
    Route::delete('/members/{member}/psikotest/{attempt}', [TrainerMemberController::class, 'resetPsikotest'])->name('members.psikotest.reset');

    // Export Data Member & Hasil Psikotest (Excel / CSV)
    Route::post('/export/members', [TrainerExportController::class, 'exportMembers'])->name('export.members');
    Route::post('/export/psikotest', [TrainerExportController::class, 'exportPsikotest'])->name('export.psikotest');

    // Token Pendaftaran Terenkripsi
    Route::get('/token-pendaftaran', [TrainerRegistrationTokenController::class, 'index'])->name('registration-token.index');
    Route::put('/token-pendaftaran', [TrainerRegistrationTokenController::class, 'update'])->name('registration-token.update');
    Route::post('/token-pendaftaran/generate', [TrainerRegistrationTokenController::class, 'generate'])->name('registration-token.generate');

    // Kelola Pelatihan
    Route::resource('trainings', TrainerTrainingController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::post('trainings/{training}/reminder', [TrainerTrainingController::class, 'sendReminder'])->name('trainings.reminder');
    Route::put('trainings/{training}/attendance-code', [TrainerTrainingController::class, 'updateAttendanceCode'])->name('trainings.update-attendance-code');
    Route::post('trainings/{training}/attendance-code/regenerate', [TrainerTrainingController::class, 'regenerateAttendanceCode'])->name('trainings.regenerate-attendance-code');
    Route::post('trainings/{training}/attendance', [TrainerTrainingController::class, 'updateAttendance'])->name('trainings.update-attendance');

    // Kelola Interview
    Route::resource('interviews', TrainerInterviewController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('interviews/{interview}/result', [TrainerInterviewController::class, 'updateResult'])->name('interviews.update-result');

    // Profil Akun Trainer
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
