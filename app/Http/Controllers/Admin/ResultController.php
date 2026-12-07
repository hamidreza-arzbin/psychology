<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Questionnaire;
use Illuminate\Http\Request;

class ResultController extends Controller {
    public function index(Request $request) {
        $query = Attempt::with(['user', 'questionnaire'])
            ->withCount('answers');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('questionnaire')) {
            $query->where('questionnaire_id', $request->questionnaire);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attempts = $query->latest()->paginate(15)->withQueryString();

        $questionnaires = Questionnaire::orderBy('title')->get();

        return view('admin.results.index', compact(
            'attempts',
            'questionnaires'
        ));
    }

    public function show(Attempt $attempt) {
        $attempt->load([
            'user',
            'questionnaire.questions.options',
            'answers.question',
            'answers.option',
        ]);

        return view('admin.results.show', compact('attempt'));
    }
}
