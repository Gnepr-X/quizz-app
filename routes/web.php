<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\QuizPlayController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

// Page d'accueil : redirige vers le dashboard si connecté, sinon vers login
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| Routes authentifiées
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // ---------- Espace collaborateur ----------
    Route::get('/dashboard', [QuizPlayController::class, 'dashboard'])->name('dashboard');

    // Quiz
    Route::prefix('quiz/{quiz}')->name('quiz.')->group(function () {
        Route::get('/start',  [QuizPlayController::class, 'start'])->name('start');
        Route::post('/submit', [QuizPlayController::class, 'submit'])->name('submit');
        Route::get('/result', [QuizPlayController::class, 'result'])->name('result');
    });

    // ---------- Profil utilisateur (Breeze) ----------
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ---------- Espace admin ----------
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        // Rôles : seulement index, store, destroy
        Route::resource('roles', RoleController::class)
            ->only(['index', 'store', 'destroy']);

        // Utilisateurs : seulement index, store, destroy
        Route::resource('users', UserController::class)
            ->only(['index', 'store', 'destroy']);

        // Quiz : index, create, store, show, destroy
        Route::resource('quizzes', QuizController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy']);

            
            // Catégories d'un quiz
            Route::post('quizzes/{quiz}/categories', [CategoryController::class, 'store'])
            ->name('categories.store');
            Route::delete('categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');
            
            // Questions d'une catégorie
            Route::post('categories/{category}/questions', [QuestionController::class, 'store'])
            ->name('questions.store');
            Route::delete('questions/{question}', [QuestionController::class, 'destroy'])
            ->name('questions.destroy');
            
            // Rapports
            Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('reports/quiz/{quiz}', [ReportController::class, 'quizReport'])->name('reports.quiz');
            Route::get('reports/attempt/{attempt}/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
            Route::get('reports/quiz/{quiz}/ranking-pdf', [ReportController::class, 'rankingPdf'])
            ->name('reports.ranking-pdf');
            });
});

/*
|--------------------------------------------------------------------------
| Routes d'authentification (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';