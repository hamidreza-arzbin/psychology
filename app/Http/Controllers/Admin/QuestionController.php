<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Questionnaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller {
    private function optionLabels(): array {
        return [
            'همیشه یا بیشتر اوقات',
            'بعضی اوقات',
            'به ندرت یا هرگز',
        ];
    }

    private function ensureQuestionnaireEditable(Questionnaire $questionnaire) {
        if ($questionnaire->attempts()->exists()) {
            abort(403, 'به دلیل شروع آزمون توسط کاربران، امکان تغییر سؤالات این پرسشنامه وجود ندارد.');
        }
    }

    public function index(Questionnaire $questionnaire) {
        $questions = $questionnaire->questions()
            ->with('options')
            ->paginate(15);

        $isLocked = $questionnaire->attempts()->exists();

        return view('admin.questions.index', compact(
            'questionnaire',
            'questions',
            'isLocked'
        ));
    }

    public function create(Questionnaire $questionnaire) {
        $this->ensureQuestionnaireEditable($questionnaire);

        return view('admin.questions.create', [
            'questionnaire' => $questionnaire,
            'optionLabels' => $this->optionLabels(),
        ]);
    }

    public function store(Request $request, Questionnaire $questionnaire) {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'sort_order' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $questionnaire) {

            $lockedQuestionnaire = Questionnaire::whereKey($questionnaire->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureQuestionnaireEditable($lockedQuestionnaire);

            $question = $lockedQuestionnaire->questions()
                ->create($validated);

            foreach ($this->optionLabels() as $index => $label) {
                $question->options()->create([
                    'option_text' => $label,
                    'score' => 3 - $index,
                    'sort_order' => $index + 1,
                ]);
            }
        });

        return redirect()
            ->route('admin.questionnaires.questions.index', $questionnaire)
            ->with('success', 'سؤال جدید با موفقیت اضافه شد.');
    }

    public function edit(Questionnaire $questionnaire, Question $question) {
        $this->ensureQuestionnaireEditable($questionnaire);

        $question = $questionnaire->questions()
            ->with('options')
            ->findOrFail($question->id);

        return view('admin.questions.edit', compact(
            'questionnaire',
            'question'
        ));
    }

    public function update(
        Request       $request,
        Questionnaire $questionnaire,
        Question      $question
    ) {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'sort_order' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $questionnaire, $question) {

            $lockedQuestionnaire = Questionnaire::whereKey($questionnaire->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureQuestionnaireEditable($lockedQuestionnaire);

            $lockedQuestionnaire->questions()
                ->findOrFail($question->id)
                ->update($validated);
        });

        return redirect()
            ->route('admin.questionnaires.questions.index', $questionnaire)
            ->with('success', 'سؤال با موفقیت ویرایش شد.');
    }

    public function destroy(Questionnaire $questionnaire, Question $question) {
        DB::transaction(function () use ($questionnaire, $question) {

            $lockedQuestionnaire = Questionnaire::whereKey($questionnaire->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureQuestionnaireEditable($lockedQuestionnaire);

            $lockedQuestionnaire->questions()
                ->findOrFail($question->id)
                ->delete();
        });

        return redirect()
            ->route('admin.questionnaires.questions.index', $questionnaire)
            ->with('success', 'سؤال حذف شد.');
    }
}
