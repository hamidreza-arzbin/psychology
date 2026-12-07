<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\Questionnaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttemptController extends Controller {

    public function start(Questionnaire $questionnaire) {
        $attempt = DB::transaction(function () use ($questionnaire) {

            $lockedQuestionnaire = Questionnaire::whereKey($questionnaire->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedQuestionnaire->is_active, 404);

            return Attempt::firstOrCreate(
                [
                    'user_id' => auth()->id(),
                    'questionnaire_id' => $lockedQuestionnaire->id,
                ],
                [
                    'status' => 'in_progress',
                    'started_at' => now(),
                ]
            );
        });

        if ($attempt->isSubmitted()) {
            return redirect()
                ->route('user.dashboard')
                ->with('error', 'شما قبلاً در این آزمون شرکت کرده‌اید.');
        }

        return redirect()->route('user.attempts.show', $attempt);
    }


    public function show(Attempt $attempt) {
        $result = DB::transaction(function () use ($attempt) {

            $lockedAttempt = Attempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedAttempt->user_id === auth()->id(), 403);

            if ($lockedAttempt->isSubmitted()) {
                return 'submitted';
            }

            $lockedAttempt->load('questionnaire');

            if ($this->isTimeExpired($lockedAttempt)) {
                $lockedAttempt->update([
                    'status' => 'submitted',
                    'submitted_at' => now(),
                ]);

                return 'expired';
            }

            return 'active';
        });

        if ($result === 'submitted') {
            return redirect()->route('user.attempts.result', $attempt);
        }

        if ($result === 'expired') {
            return redirect()
                ->route('user.attempts.result', $attempt)
                ->with('error', 'زمان آزمون شما به پایان رسیده است.');
        }

        $attempt->load([
            'questionnaire.questions.options',
            'answers',
        ]);

        return view('user.attempts.show', compact('attempt'));
    }


    public function saveAnswer(Request $request, Attempt $attempt) {
        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'option_id' => ['required', 'integer'],
        ]);

        $result = DB::transaction(function () use ($attempt, $validated) {

            $lockedAttempt = Attempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedAttempt->user_id === auth()->id(), 403);

            if ($lockedAttempt->isSubmitted()) {
                return 'submitted';
            }

            $lockedAttempt->load('questionnaire');

            if ($this->isTimeExpired($lockedAttempt)) {
                $lockedAttempt->update([
                    'status' => 'submitted',
                    'submitted_at' => now(),
                ]);

                return 'expired';
            }

            $question = Question::where(
                'questionnaire_id',
                $lockedAttempt->questionnaire_id
            )->findOrFail($validated['question_id']);

            $option = $question->options()
                ->whereKey($validated['option_id'])
                ->firstOrFail();

            $lockedAttempt->answers()->updateOrCreate(
                ['question_id' => $question->id],
                ['option_id' => $option->id]
            );

            return 'saved';
        });

        if ($result !== 'saved') {
            return redirect()
                ->route('user.attempts.result', $attempt)
                ->with('error', 'زمان آزمون به پایان رسیده یا آزمون قبلاً ثبت شده است.');
        }

        return redirect()
            ->route('user.attempts.show', $attempt)
            ->withFragment('question-' . $validated['question_id']);
    }


    public function submit(Attempt $attempt) {
        abort_unless($attempt->user_id === auth()->id(), 403);

        $result = DB::transaction(function () use ($attempt) {

            $lockedAttempt = Attempt::whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedAttempt->user_id === auth()->id(), 403);

            if ($lockedAttempt->isSubmitted()) {
                return 'submitted';
            }

            $lockedAttempt->load('questionnaire');

            $expired = $this->isTimeExpired($lockedAttempt);

            $totalQuestions = $lockedAttempt->questionnaire
                ->questions()
                ->count();

            $answeredQuestions = $lockedAttempt->answers()
                ->distinct()
                ->count('question_id');

            if (!$expired && (
                    $totalQuestions === 0 ||
                    $answeredQuestions !== $totalQuestions
                )) {
                return 'incomplete';
            }

            $lockedAttempt->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            return $expired ? 'expired' : 'success';
        });

        if ($result === 'incomplete') {
            return redirect()
                ->route('user.attempts.show', $attempt)
                ->with('error', 'لطفاً به تمام سؤالات پاسخ دهید.');
        }

        return redirect()
            ->route('user.attempts.result', $attempt)
            ->with(
                $result === 'expired' ? 'error' : 'success',
                $result === 'expired'
                    ? 'زمان آزمون به پایان رسید و پاسخ‌های ثبت‌شده ذخیره شدند.'
                    : 'آزمون شما با موفقیت ثبت شد.'
            );
    }


    public function result(Attempt $attempt) {
        abort_unless($attempt->user_id === auth()->id(), 403);

        abort_unless($attempt->isSubmitted(), 404);

        $attempt->load('questionnaire');

        $totalQuestions = $attempt->questionnaire
            ->questions()
            ->count();

        $answeredCount = $attempt->answers()
            ->distinct('question_id')
            ->count('question_id');

        return view('user.attempts.result', compact(
            'attempt',
            'totalQuestions',
            'answeredCount'
        ));
    }


    private function isTimeExpired(Attempt $attempt): bool {
        $duration = $attempt->questionnaire->duration_minutes;

        if (!$duration || !$attempt->started_at) {
            return false;
        }

        return now()->greaterThanOrEqualTo(
            $attempt->started_at->copy()->addMinutes($duration)
        );
    }


}
