<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Questionnaire;

class QuestionnaireController extends Controller
{
    public function index()
    {
        $questionnaires = Questionnaire::where('is_active', true)
            ->withCount('questions')
            ->with(['attempts' => function ($query) {
                $query->where('user_id', auth()->id());
            }])
            ->latest()
            ->get();

        return view('user.dashboard', compact('questionnaires'));
    }
}
