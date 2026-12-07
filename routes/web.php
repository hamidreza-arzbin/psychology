
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\QuestionnaireController as AdminQuestionnaireController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\User\QuestionnaireController as UserQuestionnaireController;
use App\Http\Controllers\User\AttemptController;
use App\Http\Controllers\Admin\ResultController;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', UserController::class)
            ->except(['show']);

        Route::resource('questionnaires', AdminQuestionnaireController::class)
            ->except(['show']);

        Route::get(
            '/questionnaires/{questionnaire}/questions',
            [QuestionController::class, 'index']
        )->name('questionnaires.questions.index');

        Route::get(
            '/questionnaires/{questionnaire}/questions/create',
            [QuestionController::class, 'create']
        )->name('questionnaires.questions.create');

        Route::post(
            '/questionnaires/{questionnaire}/questions',
            [QuestionController::class, 'store']
        )->name('questionnaires.questions.store');

        Route::get(
            '/questionnaires/{questionnaire}/questions/{question}/edit',
            [QuestionController::class, 'edit']
        )->name('questionnaires.questions.edit');

        Route::put(
            '/questionnaires/{questionnaire}/questions/{question}',
            [QuestionController::class, 'update']
        )->name('questionnaires.questions.update');

        Route::delete(
            '/questionnaires/{questionnaire}/questions/{question}',
            [QuestionController::class, 'destroy']
        )->name('questionnaires.questions.destroy');

        Route::get('/results', [ResultController::class, 'index'])
            ->name('results.index');

        Route::get('/results/{attempt}', [ResultController::class, 'show'])
            ->name('results.show');

    });

Route::middleware('auth')->prefix('user')->name('user.')->group(function () {

    Route::get('/questionnaires', [UserQuestionnaireController::class, 'index'])
        ->name('questionnaires.index');

    Route::post('/questionnaires/{questionnaire}/start', [AttemptController::class, 'start'])
        ->name('questionnaires.start');

    Route::get('/attempts/{attempt}', [AttemptController::class, 'show'])
        ->name('attempts.show');

    Route::post('/attempts/{attempt}/answer', [AttemptController::class, 'saveAnswer'])
        ->name('attempts.answer');

    Route::post('/attempts/{attempt}/submit', [AttemptController::class, 'submit'])
        ->name('attempts.submit');

    Route::get('/attempts/{attempt}/result', [AttemptController::class, 'result'])
        ->name('attempts.result');

});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [UserQuestionnaireController::class, 'index'])
        ->name('user.dashboard');

});

Route::redirect('/', '/login');
