<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Question;
use App\Models\Questionnaire;
use App\Models\Attempt;

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'users' => User::where('role', 'user')->count(),

            'admins' => User::where('role', 'admin')->count(),

            'questionnaires' => Questionnaire::count(),

            'active_questionnaires' => Questionnaire::where('is_active', true)->count(),

            'questions' => Question::count(),

            'attempts' => Attempt::count(),

            'submitted' => Attempt::where('status', 'submitted')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers'));
    }
}
