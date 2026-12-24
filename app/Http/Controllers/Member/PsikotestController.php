<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\PsikotestAnswer;
use App\Models\PsikotestAttempt;
use App\Services\ButaWarnaBank;
use App\Services\MatematikaDasarBank;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PsikotestController extends Controller
{
    public function index(): View
    {
        $attempts = PsikotestAttempt::where('user_id', Auth::id())
            ->latest('id')
            ->get();

        foreach ($attempts as $item) {
            if (in_array($item->test_type, ['matematika_dasar', 'buta_warna'], true)) {
                $item->syncExpirationIfNeeded();
            } elseif ($item->test_type === 'kraepelin' && $item->status === 'in_progress' && $item->isTimeExpired()) {
                $this->finalizePauliAttempt($item);
            }
        }

        $butaWarnaAttempt = $attempts->firstWhere('test_type', 'buta_warna');
        $butaWarnaClassification = ($butaWarnaAttempt && $butaWarnaAttempt->status !== 'in_progress')
            ? ButaWarnaBank::classify($butaWarnaAttempt)
            : null;

        return view('member.psikotest.index', [
            'matematikaAttempt' => $attempts->firstWhere('test_type', 'matematika_dasar'),
            'kraepelinAttempt' => $attempts->where('test_type', 'kraepelin')->firstWhere('status', 'submitted')
                ?? $attempts->firstWhere('test_type', 'kraepelin'),
            'butaWarnaAttempt' => $butaWarnaAttempt,
            'butaWarnaClassification' => $butaWarnaClassification,
            'butaWarnaTotalPlates' => ButaWarnaBank::TOTAL_SERVED,
            'butaWarnaDurationMinutes' => ButaWarnaBank::DURATION_MINUTES,
            'durationMinutes' => MatematikaDasarBank::DURATION_MINUTES,
            'totalQuestions' => MatematikaDasarBank::TOTAL_SERVED,
        ]);
    }

    public function example(): View|RedirectResponse
    {
        $existing = PsikotestAttempt::where('user_id', Auth::id())
            ->where('test_type', 'matematika_dasar')
            ->latest('id')
            ->first();

        if ($existing) {
            $existing->syncExpirationIfNeeded();
            if ($existing->status === 'in_progress') {
                $resumeNo = max(1, min($existing->total_questions, (int) ($existing->meta_json['current_question'] ?? 1)));

                return redirect()->route('member.psikotest.question', ['attempt' => $existing->id, 'no' => $resumeNo]);
            }
            if ($existing->status === 'expired') {
                return redirect()->route('member.psikotest.review', $existing->id);
            }

            return redirect()->route('member.psikotest.finish', $existing->id);
        }

        return view('member.psikotest.example', [
            'durationMinutes' => MatematikaDasarBank::DURATION_MINUTES,
            'totalQuestions' => MatematikaDasarBank::TOTAL_SERVED,
        ]);
    }

    public function start(): RedirectResponse
    {
        $existing = PsikotestAttempt::where('user_id', Auth::id())
            ->where('test_type', 'matematika_dasar')
            ->latest('id')
            ->first();

        if ($existing) {
            $existing->syncExpirationIfNeeded();
            if ($existing->status === 'in_progress') {
                $resumeNo = max(1, min($existing->total_questions, (int) ($existing->meta_json['current_question'] ?? 1)));

                return redirect()->route('member.psikotest.question', ['attempt' => $existing->id, 'no' => $resumeNo]);
            }
            if ($existing->status === 'expired') {
                return redirect()->route('member.psikotest.review', $existing->id);
            }

            return redirect()->route('member.psikotest.finish', $existing->id)
                ->with('info', 'Anda sudah menyelesaikan Tes Matematika Dasar.');
        }

        $questions = MatematikaDasarBank::drawTwentyQuestions();
        $startedAt = now();
        $expiresAt = $startedAt->copy()->addMinutes(MatematikaDasarBank::DURATION_MINUTES);

        $attempt = DB::transaction(function () use ($questions, $startedAt, $expiresAt) {
            $created = PsikotestAttempt::create([
                'user_id' => Auth::id(),
                'test_type' => 'matematika_dasar',
                'status' => 'in_progress',
                'total_questions' => count($questions),
                'answered_count' => 0,
                'correct_count' => 0,
                'wrong_count' => 0,
                'unanswered_count' => count($questions),
                'score_percentage' => 0,
                'started_at' => $startedAt,
                'expires_at' => $expiresAt,
            ]);

            foreach ($questions as $index => $item) {
                PsikotestAnswer::create([
                    'attempt_id' => $created->id,
                    'question_order' => $index + 1,
                    'question_number' => $item['number'],
                    'question_group' => $item['group'],
                    'question_text' => $item['prompt'],
                    'expected_display' => $item['expected_display'],
                ]);
            }

            return $created;
        });

        return redirect()->route('member.psikotest.question', [
            'attempt' => $attempt->id,
            'no' => 1,
        ]);
    }

    public function question(PsikotestAttempt $attempt, int $no): View|RedirectResponse
    {
        $this->authorizeOwner($attempt, 'matematika_dasar');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'submitted') {
            return redirect()->route('member.psikotest.finish', $attempt->id);
        }

        if ($attempt->status === 'expired' || $attempt->isTimeExpired()) {
            return redirect()->route('member.psikotest.review', $attempt->id)
                ->with('error', 'Waktu pengerjaan 10 menit telah habis. Jawaban dikunci dan tidak dapat diubah lagi.');
        }

        $no = max(1, min($attempt->total_questions, $no));

        $meta = $attempt->meta_json ?? [];
        if (($meta['current_question'] ?? null) !== $no) {
            $meta['current_question'] = $no;
            $attempt->update(['meta_json' => $meta]);
        }

        $answers = $attempt->answers()->get();
        $currentAnswer = $answers->firstWhere('question_order', $no);

        if (! $currentAnswer) {
            return redirect()->route('member.psikotest.question', ['attempt' => $attempt->id, 'no' => 1]);
        }

        $questionMeta = MatematikaDasarBank::find($currentAnswer->question_number);

        return view('member.psikotest.question', [
            'attempt' => $attempt,
            'answers' => $answers,
            'currentAnswer' => $currentAnswer,
            'questionUnit' => $questionMeta['unit'] ?? null,
            'questionNo' => $no,
            'remainingSeconds' => $attempt->remainingSeconds(),
            'expiresAtTimestamp' => $attempt->expires_at->timestamp,
        ]);
    }

    public function saveAnswer(Request $request, PsikotestAttempt $attempt, int $no): RedirectResponse
    {
        $this->authorizeOwner($attempt, 'matematika_dasar');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'submitted') {
            return redirect()->route('member.psikotest.finish', $attempt->id);
        }

        if ($attempt->status !== 'in_progress' || $attempt->isTimeExpired()) {
            return redirect()->route('member.psikotest.review', $attempt->id)
                ->with('error', 'Waktu pengerjaan telah habis. Anda tidak dapat mengubah jawaban.');
        }

        $validated = $request->validate([
            'member_answer' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'in:prev,next,jump,review'],
            'target_no' => ['nullable', 'integer', 'min:1', 'max:' . $attempt->total_questions],
        ]);

        $answer = $attempt->answers()->where('question_order', $no)->firstOrFail();
        $raw = isset($validated['member_answer']) ? trim($validated['member_answer']) : null;
        $cleaned = ($raw === '' || $raw === null) ? null : $raw;

        $eval = MatematikaDasarBank::evaluateAnswer($answer->question_number, $cleaned);

        $answer->update([
            'member_answer' => $cleaned,
            'is_correct' => $eval,
            'answered_at' => $cleaned !== null ? now() : null,
        ]);

        $answeredCount = $attempt->answers()->whereNotNull('member_answer')->count();
        $attempt->update([
            'answered_count' => $answeredCount,
            'unanswered_count' => max(0, $attempt->total_questions - $answeredCount),
        ]);

        $action = $validated['action'] ?? 'next';

        if ($action === 'review') {
            return redirect()->route('member.psikotest.review', $attempt->id);
        }

        if ($action === 'jump') {
            $target = max(1, min($attempt->total_questions, (int) ($validated['target_no'] ?? $no)));

            return redirect()->route('member.psikotest.question', ['attempt' => $attempt->id, 'no' => $target]);
        }

        if ($action === 'prev') {
            $prevNo = max(1, $no - 1);

            return redirect()->route('member.psikotest.question', ['attempt' => $attempt->id, 'no' => $prevNo]);
        }

        if ($no >= $attempt->total_questions) {
            return redirect()->route('member.psikotest.review', $attempt->id);
        }

        return redirect()->route('member.psikotest.question', ['attempt' => $attempt->id, 'no' => $no + 1]);
    }

    public function review(PsikotestAttempt $attempt): View|RedirectResponse
    {
        $this->authorizeOwner($attempt, 'matematika_dasar');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'submitted') {
            return redirect()->route('member.psikotest.finish', $attempt->id);
        }

        $answers = $attempt->answers()->get();
        $answeredCount = $answers->whereNotNull('member_answer')->count();
        $unansweredCount = $answers->count() - $answeredCount;
        $isLocked = $attempt->status !== 'in_progress' || $attempt->isTimeExpired();

        return view('member.psikotest.review', [
            'attempt' => $attempt,
            'answers' => $answers,
            'answeredCount' => $answeredCount,
            'unansweredCount' => $unansweredCount,
            'isLocked' => $isLocked,
            'remainingSeconds' => $attempt->remainingSeconds(),
            'expiresAtTimestamp' => $attempt->expires_at->timestamp,
        ]);
    }

    public function finish(PsikotestAttempt $attempt): RedirectResponse
    {
        $this->authorizeOwner($attempt, 'matematika_dasar');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'in_progress') {
            $attempt->finalize('submitted');
        }

        return redirect()->route('member.psikotest.finish', $attempt->id)
            ->with('success', 'Jawaban Tes Matematika Dasar berhasil dikirim ke Instruktur untuk penilaian.');
    }

    public function finished(PsikotestAttempt $attempt): View|RedirectResponse
    {
        $this->authorizeOwner($attempt, 'matematika_dasar');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'in_progress') {
            return redirect()->route('member.psikotest.review', $attempt->id);
        }

        return view('member.psikotest.finish', [
            'attempt' => $attempt,
        ]);
    }

    private function authorizeOwner(PsikotestAttempt $attempt, ?string $expectedType = null): void
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke sesi psikotest ini.');
        }

        if ($expectedType !== null && $attempt->test_type !== $expectedType) {
            abort(404);
        }
    }

    public function pauliShow(string $mode): View|RedirectResponse
    {
        abort_unless($mode === 'kraepelin', 404);
        $mode = 'kraepelin';

        $latest = PsikotestAttempt::where('user_id', Auth::id())
            ->where('test_type', $mode)
            ->latest('id')
            ->first();

        if ($latest && $latest->status === 'submitted') {
            return redirect()->route('member.psikotest.pauli.finish', $latest->id);
        }

        $resumeAttempt = null;
        if ($latest && $latest->status === 'in_progress') {
            if ($latest->isTimeExpired()) {
                $this->finalizePauliAttempt($latest);

                return redirect()->route('member.psikotest.pauli.finish', $latest->id);
            }

            $meta = $latest->meta_json ?? [];
            $remainingMs = max(1000, $latest->expires_at->getTimestampMs() - now()->getTimestampMs());

            $resumeAttempt = [
                'attempt_id' => $latest->id,
                'lajur' => $meta['lajur'] ?? [],
                'remaining_total_ms' => $remainingMs,
                'tab_switch_count' => (int) ($meta['tab_switch_count'] ?? 0),
                'tab_switches' => $meta['tab_switches'] ?? [],
                'duration_seconds' => (int) ($latest->duration_seconds ?? 750),
            ];
        }

        $user = Auth::user()->load('profile');

        return view('member.psikotest.pauli', [
            'mode' => $mode,
            'defaultKode' => $this->resolveEducationKode($user->profile),
            'resumeAttempt' => $resumeAttempt,
        ]);
    }

    public function pauliStart(Request $request, string $mode): JsonResponse
    {
        abort_unless($mode === 'kraepelin', 404);
        $mode = 'kraepelin';

        $latest = PsikotestAttempt::where('user_id', Auth::id())
            ->where('test_type', $mode)
            ->latest('id')
            ->first();

        if ($latest && $latest->status === 'submitted') {
            return response()->json([
                'message' => 'Anda sudah menyelesaikan tes ini.',
                'redirect' => route('member.psikotest.pauli.finish', $latest->id),
            ], 409);
        }

        if ($latest && $latest->status === 'in_progress') {
            if ($latest->isTimeExpired()) {
                $this->finalizePauliAttempt($latest);

                return response()->json([
                    'message' => 'Waktu tes telah berakhir.',
                    'redirect' => route('member.psikotest.pauli.finish', $latest->id),
                ], 409);
            }

            $meta = $latest->meta_json ?? [];

            return response()->json([
                'attempt_id' => $latest->id,
                'resumed' => true,
                'lajur' => $meta['lajur'] ?? [],
                'remaining_total_ms' => max(1000, $latest->expires_at->getTimestampMs() - now()->getTimestampMs()),
                'tab_switch_count' => (int) ($meta['tab_switch_count'] ?? 0),
                'tab_switches' => $meta['tab_switches'] ?? [],
                'started_at' => $latest->started_at->toIso8601String(),
            ]);
        }

        $totalLajur = 50;
        $digitsPerLajur = 35;
        $intervalDetik = 15;
        $transitionPauseSec = 1;
        $durationSec = $totalLajur * $intervalDetik; // 750s active work time (12.5m) for official Kraepelin scoring
        $sessionDeadlineSec = $durationSec + (($totalLajur - 1) * $transitionPauseSec); // +49s (1s pause per column switch)
        $lajur = [];
        for ($c = 0; $c < $totalLajur; $c++) {
            $digits = [];
            for ($d = 0; $d < $digitsPerLajur; $d++) {
                $digits[] = random_int(1, 9);
            }
            $lajur[] = ['angka' => $digits, 'jawaban' => []];
        }

        $user = Auth::user()->load('profile');
        $kode = $this->resolveEducationKode($user->profile);
        $now = now();

        $attempt = PsikotestAttempt::create([
            'user_id' => Auth::id(),
            'test_type' => $mode,
            'status' => 'in_progress',
            'total_questions' => count($lajur),
            'answered_count' => 0,
            'correct_count' => 0,
            'wrong_count' => 0,
            'unanswered_count' => 0,
            'score_percentage' => 0,
            'duration_seconds' => $durationSec,
            'started_at' => $now,
            'expires_at' => $now->copy()->addSeconds($sessionDeadlineSec),
            'meta_json' => [
                'mode' => $mode,
                'lajur' => $lajur,
                'kode' => $kode,
                'tab_switch_count' => 0,
                'tab_switches' => [],
            ],
        ]);

        return response()->json([
            'attempt_id' => $attempt->id,
            'resumed' => false,
            'lajur' => $lajur,
            'started_at' => $attempt->started_at->toIso8601String(),
        ]);
    }

    public function pauliSync(Request $request, PsikotestAttempt $attempt): JsonResponse
    {
        $this->authorizeOwner($attempt, 'kraepelin');

        if ($attempt->status === 'submitted') {
            return response()->json([
                'status' => 'submitted',
                'redirect' => route('member.psikotest.pauli.finish', $attempt->id),
            ], 409);
        }

        $validated = $request->validate([
            'lajur' => ['required', 'array', 'min:2', 'max:60'],
            'lajur.*.jawaban' => ['present', 'array', 'max:60'],
            'lajur.*.jawaban.*' => ['nullable', 'integer', 'min:0', 'max:9'],
            'tab_switch_count' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'tab_switches' => ['nullable', 'array', 'max:50'],
        ]);

        // Allow tiny clock grace (5s) for final in-flight beacon when finishing
        if (now()->greaterThan($attempt->expires_at->copy()->addSeconds(5))) {
            $this->finalizePauliAttempt($attempt);

            return response()->json([
                'status' => 'expired',
                'redirect' => route('member.psikotest.pauli.finish', $attempt->id),
            ], 409);
        }

        $meta = $attempt->meta_json ?? [];
        $serverLajur = is_array($meta['lajur'] ?? null) ? $meta['lajur'] : [];
        $meta['lajur'] = $this->mergeServerKraepelinAnswers($serverLajur, $validated['lajur']);
        $meta['tab_switch_count'] = max((int) ($meta['tab_switch_count'] ?? 0), (int) ($validated['tab_switch_count'] ?? 0));
        if (! empty($validated['tab_switches'])) {
            $meta['tab_switches'] = array_slice($validated['tab_switches'], 0, 50);
        }

        $attempt->update(['meta_json' => $meta]);

        return response()->json([
            'ok' => true,
            'remaining_total_ms' => max(0, $attempt->expires_at->getTimestampMs() - now()->getTimestampMs()),
        ]);
    }

    public function pauliFinish(Request $request, PsikotestAttempt $attempt): JsonResponse
    {
        $this->authorizeOwner($attempt, 'kraepelin');

        if ($attempt->status === 'submitted') {
            return response()->json([
                'redirect' => route('member.psikotest.pauli.finish', $attempt->id),
            ]);
        }

        if (now()->greaterThan($attempt->expires_at->copy()->addSeconds(5))) {
            $this->finalizePauliAttempt($attempt);

            return response()->json([
                'status' => 'expired',
                'redirect' => route('member.psikotest.pauli.finish', $attempt->id),
            ], 409);
        }

        $validated = $request->validate([
            'lajur' => ['required', 'array', 'min:2', 'max:60'],
            'lajur.*.jawaban' => ['present', 'array', 'max:60'],
            'lajur.*.jawaban.*' => ['nullable', 'integer', 'min:0', 'max:9'],
            'tab_switch_count' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'tab_switches' => ['nullable', 'array', 'max:50'],
        ]);

        $existingMeta = $attempt->meta_json ?? [];
        $serverLajur = is_array($existingMeta['lajur'] ?? null) ? $existingMeta['lajur'] : [];
        $mergedLajur = $this->mergeServerKraepelinAnswers($serverLajur, $validated['lajur']);

        $this->finalizePauliAttempt(
            $attempt,
            $mergedLajur,
            (int) ($validated['tab_switch_count'] ?? 0),
            $validated['tab_switches'] ?? []
        );

        return response()->json([
            'redirect' => route('member.psikotest.pauli.finish', $attempt->id),
        ]);
    }

    /**
     * Preserve server-generated column digits and strictly accept bounded 0-9 or null answers.
     *
     * @param  array<int, array<string, mixed>>  $serverLajur
     * @param  array<int, array<string, mixed>>  $submittedLajur
     * @return array<int, array<string, mixed>>
     */
    private function mergeServerKraepelinAnswers(array $serverLajur, array $submittedLajur): array
    {
        $merged = [];

        foreach ($serverLajur as $colIdx => $serverCol) {
            $angka = is_array($serverCol['angka'] ?? null) ? array_values($serverCol['angka']) : [];
            $maxPairs = max(0, count($angka) - 1);
            $submittedJawaban = $submittedLajur[$colIdx]['jawaban'] ?? [];

            $cleanJawaban = [];
            if (is_array($submittedJawaban)) {
                foreach (array_slice(array_values($submittedJawaban), 0, $maxPairs) as $ans) {
                    $cleanJawaban[] = ($ans === null || $ans === '') ? null : max(0, min(9, (int) $ans));
                }
            }

            $merged[] = [
                'angka' => $angka,
                'jawaban' => $cleanJawaban,
            ];
        }

        return $merged;
    }

    private function finalizePauliAttempt(
        PsikotestAttempt $attempt,
        ?array $lajurOverride = null,
        ?int $tabSwitchOverride = null,
        ?array $tabSwitchesOverride = null
    ): PsikotestAttempt {
        $existingMeta = $attempt->meta_json ?? [];
        $lajur = $lajurOverride ?? ($existingMeta['lajur'] ?? []);
        $attempt->loadMissing('user.profile');
        $kode = $existingMeta['kode'] ?? $this->resolveEducationKode($attempt->user?->profile);
        $tabCount = max((int) ($existingMeta['tab_switch_count'] ?? 0), (int) ($tabSwitchOverride ?? 0));
        $tabLog = ! empty($tabSwitchesOverride) ? $tabSwitchesOverride : ($existingMeta['tab_switches'] ?? []);

        $benar = 0;
        $salah = 0;
        $terlewat = 0;
        $diisi = 0;

        foreach ($lajur as $col) {
            $angka = $col['angka'] ?? [];
            $jawaban = $col['jawaban'] ?? [];
            foreach ($jawaban as $idx => $ans) {
                if ($ans === null) {
                    $terlewat++;
                    continue;
                }
                if (! isset($angka[$idx], $angka[$idx + 1])) {
                    continue;
                }
                $diisi++;
                $expected = ((int) $angka[$idx] + (int) $angka[$idx + 1]) % 10;
                if ((int) $ans === $expected) {
                    $benar++;
                } else {
                    $salah++;
                }
            }
        }

        $accuracy = $diisi > 0 ? round(($benar / $diisi) * 100, 2) : 0.0;

        $attempt->update([
            'status' => 'submitted',
            'total_questions' => max(count($lajur), (int) $attempt->total_questions),
            'answered_count' => $diisi,
            'correct_count' => $benar,
            'wrong_count' => $salah,
            'unanswered_count' => $terlewat,
            'score_percentage' => $accuracy,
            'duration_seconds' => (int) ($attempt->duration_seconds ?? 750),
            'submitted_at' => now(),
            'meta_json' => [
                'mode' => $attempt->test_type,
                'lajur' => $lajur,
                'kode' => $kode,
                'tab_switch_count' => $tabCount,
                'tab_switches' => array_slice($tabLog, 0, 50),
            ],
        ]);

        return $attempt->fresh();
    }

    public function pauliFinished(PsikotestAttempt $attempt): View|RedirectResponse
    {
        $this->authorizeOwner($attempt, 'kraepelin');

        if ($attempt->status !== 'submitted') {
            return redirect()->route('member.psikotest.pauli.show', 'kraepelin');
        }

        return view('member.psikotest.pauli-finish', [
            'attempt' => $attempt,
        ]);
    }

    private function resolveEducationKode(?\App\Models\MemberProfile $profile): array
    {
        $edu = mb_strtoupper((string) ($profile?->pendidikan_terakhir ?? ''));
        if (($profile && filled($profile->universitas)) || preg_match('/\b(S1|S2|S3|D3|D4|DIPLOMA|SARJANA|UNIVERSITAS)\b/', $edu)) {
            return ['panker' => 7, 'janker' => 5, 'hanker' => 6, 'tianker' => 8];
        }

        $jurusan = mb_strtoupper(trim(implode(' ', array_filter([
            $edu,
            $profile?->jurusan,
            $profile?->jurusan_sma,
            $profile?->nama_sekolah,
        ]))));
        if (str_contains($jurusan, 'STM') || str_contains($jurusan, 'SMK') || str_contains($jurusan, 'TEKNIK')) {
            return ['panker' => 2, 'janker' => 2, 'hanker' => 2, 'tianker' => 2];
        }
        if (str_contains($jurusan, 'SMEA') || str_contains($jurusan, 'AKUNTAN')) {
            return ['panker' => 1, 'janker' => 1, 'hanker' => 1, 'tianker' => 1];
        }

        return ['panker' => 3, 'janker' => 3, 'hanker' => 3, 'tianker' => 3];
    }

    public function butaWarnaExample(): View|RedirectResponse
    {
        $existing = PsikotestAttempt::where('user_id', Auth::id())
            ->where('test_type', 'buta_warna')
            ->latest('id')
            ->first();

        if ($existing) {
            $existing->syncExpirationIfNeeded();
            if ($existing->status === 'in_progress') {
                $resumeNo = max(1, min($existing->total_questions, (int) ($existing->meta_json['current_question'] ?? 1)));

                return redirect()->route('member.psikotest.buta-warna.question', ['attempt' => $existing->id, 'no' => $resumeNo]);
            }
            if ($existing->status === 'expired') {
                return redirect()->route('member.psikotest.buta-warna.review', $existing->id);
            }

            return redirect()->route('member.psikotest.buta-warna.finish', $existing->id);
        }

        $samplePlate = ButaWarnaBank::find(1);

        return view('member.psikotest.buta-warna-example', [
            'durationMinutes' => ButaWarnaBank::DURATION_MINUTES,
            'totalPlates' => ButaWarnaBank::TOTAL_SERVED,
            'samplePlate' => $samplePlate,
        ]);
    }

    public function butaWarnaStart(): RedirectResponse
    {
        $existing = PsikotestAttempt::where('user_id', Auth::id())
            ->where('test_type', 'buta_warna')
            ->latest('id')
            ->first();

        if ($existing) {
            $existing->syncExpirationIfNeeded();
            if ($existing->status === 'in_progress') {
                $resumeNo = max(1, min($existing->total_questions, (int) ($existing->meta_json['current_question'] ?? 1)));

                return redirect()->route('member.psikotest.buta-warna.question', ['attempt' => $existing->id, 'no' => $resumeNo]);
            }
            if ($existing->status === 'expired') {
                return redirect()->route('member.psikotest.buta-warna.review', $existing->id);
            }

            return redirect()->route('member.psikotest.buta-warna.finish', $existing->id)
                ->with('info', 'Anda sudah menyelesaikan Tes Buta Warna.');
        }

        $plates = ButaWarnaBank::drawTwelvePlates();
        $startedAt = now();
        $expiresAt = $startedAt->copy()->addMinutes(ButaWarnaBank::DURATION_MINUTES);

        $attempt = DB::transaction(function () use ($plates, $startedAt, $expiresAt) {
            $created = PsikotestAttempt::create([
                'user_id' => Auth::id(),
                'test_type' => 'buta_warna',
                'status' => 'in_progress',
                'total_questions' => count($plates),
                'answered_count' => 0,
                'correct_count' => 0,
                'wrong_count' => 0,
                'unanswered_count' => count($plates),
                'score_percentage' => 0,
                'duration_seconds' => ButaWarnaBank::DURATION_MINUTES * 60,
                'started_at' => $startedAt,
                'expires_at' => $expiresAt,
            ]);

            foreach ($plates as $index => $plate) {
                PsikotestAnswer::create([
                    'attempt_id' => $created->id,
                    'question_order' => $index + 1,
                    'question_number' => $plate['number'],
                    'question_group' => $plate['group'],
                    'question_text' => 'Angka apa yang terlihat pada Plat Ishihara #' . ($index + 1) . '?',
                    'expected_display' => $plate['expected_display'],
                ]);
            }

            return $created;
        });

        return redirect()->route('member.psikotest.buta-warna.question', [
            'attempt' => $attempt->id,
            'no' => 1,
        ]);
    }

    public function butaWarnaQuestion(PsikotestAttempt $attempt, int $no): View|RedirectResponse
    {
        $this->authorizeOwner($attempt, 'buta_warna');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'submitted') {
            return redirect()->route('member.psikotest.buta-warna.finish', $attempt->id);
        }

        if ($attempt->status === 'expired' || $attempt->isTimeExpired()) {
            return redirect()->route('member.psikotest.buta-warna.review', $attempt->id)
                ->with('error', 'Waktu pengerjaan 5 menit telah habis. Jawaban dikunci dan tidak dapat diubah lagi.');
        }

        $no = max(1, min($attempt->total_questions, $no));

        $meta = $attempt->meta_json ?? [];
        if (($meta['current_question'] ?? null) !== $no) {
            $meta['current_question'] = $no;
            $attempt->update(['meta_json' => $meta]);
        }

        $answers = $attempt->answers()->get();
        $currentAnswer = $answers->firstWhere('question_order', $no);

        if (! $currentAnswer) {
            return redirect()->route('member.psikotest.buta-warna.question', ['attempt' => $attempt->id, 'no' => 1]);
        }

        $plateMeta = ButaWarnaBank::find($currentAnswer->question_number) ?? ButaWarnaBank::find(1);

        return view('member.psikotest.buta-warna-question', [
            'attempt' => $attempt,
            'answers' => $answers,
            'currentAnswer' => $currentAnswer,
            'plateImageUrl' => asset($plateMeta['image']),
            'plateOptions' => $plateMeta['options'] ?? ['Tidak ada angka'],
            'questionNo' => $no,
            'remainingSeconds' => $attempt->remainingSeconds(),
            'expiresAtTimestamp' => $attempt->expires_at->timestamp,
        ]);
    }

    public function butaWarnaSaveAnswer(Request $request, PsikotestAttempt $attempt, int $no): RedirectResponse
    {
        $this->authorizeOwner($attempt, 'buta_warna');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'submitted') {
            return redirect()->route('member.psikotest.buta-warna.finish', $attempt->id);
        }

        if ($attempt->status !== 'in_progress' || $attempt->isTimeExpired()) {
            return redirect()->route('member.psikotest.buta-warna.review', $attempt->id)
                ->with('error', 'Waktu pengerjaan telah habis. Anda tidak dapat mengubah jawaban.');
        }

        $validated = $request->validate([
            'member_answer' => ['nullable', 'string', 'max:50'],
            'action' => ['nullable', 'in:prev,next,jump,review'],
            'target_no' => ['nullable', 'integer', 'min:1', 'max:' . $attempt->total_questions],
        ]);

        $answer = $attempt->answers()->where('question_order', $no)->firstOrFail();
        $raw = isset($validated['member_answer']) ? trim($validated['member_answer']) : null;
        $cleaned = ($raw === '' || $raw === null) ? null : mb_strtoupper($raw);

        $eval = ButaWarnaBank::evaluateAnswer($answer->question_number, $cleaned);

        $answer->update([
            'member_answer' => $cleaned,
            'is_correct' => $eval,
            'answered_at' => $cleaned !== null ? now() : null,
        ]);

        $answeredCount = $attempt->answers()->whereNotNull('member_answer')->count();
        $attempt->update([
            'answered_count' => $answeredCount,
            'unanswered_count' => max(0, $attempt->total_questions - $answeredCount),
        ]);

        $action = $validated['action'] ?? 'next';

        if ($action === 'review') {
            return redirect()->route('member.psikotest.buta-warna.review', $attempt->id);
        }

        if ($action === 'jump') {
            $target = max(1, min($attempt->total_questions, (int) ($validated['target_no'] ?? $no)));

            return redirect()->route('member.psikotest.buta-warna.question', ['attempt' => $attempt->id, 'no' => $target]);
        }

        if ($action === 'prev') {
            $prevNo = max(1, $no - 1);

            return redirect()->route('member.psikotest.buta-warna.question', ['attempt' => $attempt->id, 'no' => $prevNo]);
        }

        if ($no >= $attempt->total_questions) {
            return redirect()->route('member.psikotest.buta-warna.review', $attempt->id);
        }

        return redirect()->route('member.psikotest.buta-warna.question', ['attempt' => $attempt->id, 'no' => $no + 1]);
    }

    public function butaWarnaReview(PsikotestAttempt $attempt): View|RedirectResponse
    {
        $this->authorizeOwner($attempt, 'buta_warna');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'submitted') {
            return redirect()->route('member.psikotest.buta-warna.finish', $attempt->id);
        }

        $answers = $attempt->answers()->get();
        $answeredCount = $answers->whereNotNull('member_answer')->count();
        $unansweredCount = $answers->count() - $answeredCount;
        $isLocked = $attempt->status !== 'in_progress' || $attempt->isTimeExpired();

        return view('member.psikotest.buta-warna-review', [
            'attempt' => $attempt,
            'answers' => $answers,
            'answeredCount' => $answeredCount,
            'unansweredCount' => $unansweredCount,
            'isLocked' => $isLocked,
            'remainingSeconds' => $attempt->remainingSeconds(),
            'expiresAtTimestamp' => $attempt->expires_at->timestamp,
        ]);
    }

    public function butaWarnaFinish(PsikotestAttempt $attempt): RedirectResponse
    {
        $this->authorizeOwner($attempt, 'buta_warna');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'in_progress') {
            $attempt->finalize('submitted');
        }

        return redirect()->route('member.psikotest.buta-warna.finish', $attempt->id)
            ->with('success', 'Tes Buta Warna selesai! Hasil asesmen dapat langsung dilihat di bawah ini dan oleh Trainer.');
    }

    public function butaWarnaResult(PsikotestAttempt $attempt): View|RedirectResponse
    {
        $this->authorizeOwner($attempt, 'buta_warna');
        $attempt->syncExpirationIfNeeded();

        if ($attempt->status === 'in_progress') {
            return redirect()->route('member.psikotest.buta-warna.review', $attempt->id);
        }

        $attempt->load('answers');
        $classification = ButaWarnaBank::classify($attempt, $attempt->answers);

        return view('member.psikotest.buta-warna-result', [
            'attempt' => $attempt,
            'classification' => $classification,
        ]);
    }
}
