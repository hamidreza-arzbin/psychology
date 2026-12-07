<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;
use Illuminate\Http\Request;

class QuestionnaireController extends Controller {
    public function index() {
        $questionnaires = Questionnaire::latest()->paginate(10);

        return view('admin.questionnaires.index', compact('questionnaires'));
    }

    public function create() {
        return view('admin.questionnaires.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:1|max:600',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Questionnaire::create($validated);

        return redirect()
            ->route('admin.questionnaires.index')
            ->with('success', 'آزمون جدید با موفقیت ایجاد شد.');
    }

    public function edit(Questionnaire $questionnaire) {
        return view('admin.questionnaires.edit', compact('questionnaire'));
    }

    public function update(Request $request, Questionnaire $questionnaire) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:1|max:600',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $questionnaire->update($validated);

        return redirect()
            ->route('admin.questionnaires.index')
            ->with('success', 'اطلاعات آزمون با موفقیت ویرایش شد.');
    }

    public function destroy(Questionnaire $questionnaire) {
        if ($questionnaire->attempts()->exists()) {
            return back()->with(
                'error',
                'این آزمون دارای سابقه شرکت کاربران است و امکان حذف آن وجود ندارد.'
            );
        }

        $questionnaire->delete();

        return redirect()
            ->route('admin.questionnaires.index')
            ->with('success', 'آزمون حذف شد.');
    }
}
