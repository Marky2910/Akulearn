<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\MateriController;
use App\Http\Controllers\Admin\QuizController;

use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Login form
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

// Login submit
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->name('login.store');

// Logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |------------------------
        | DASHBOARD
        |------------------------
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |------------------------
        | DOSEN (FULL CRUD)
        |------------------------
        */
        Route::resource('dosen', DosenController::class);


        /*
        |------------------------
        | MATA KULIAH (FULL CRUD)
        |------------------------
        */
        Route::resource('matakuliah', MataKuliahController::class);


        /*
        |------------------------
        | MATERI (FULL CRUD)
        |------------------------
        */
        Route::resource('materi', MateriController::class);


        /*
        |------------------------
        | QUIZ (FULL CRUD)
        |------------------------
        */
        Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::post('quiz/generate',
            [QuizController::class, 'generateWithGemini']
        )->name('quiz.generate');

        Route::resource('quiz', QuizController::class);

    });
        Route::resource('quiz', QuizController::class);
        Route::post('quiz/generate', 
    [QuizController::class,'generateWithGemini'])
    ->name('quiz.generate');

        /*
        |------------------------
        | STATIC VIEWS
        |------------------------
        */
        Route::view('/achievement', 'admin.achievement.index')
            ->name('achievement.index');

        Route::view('/progress', 'admin.progress.index')
            ->name('progress.index');
    });

/*
|--------------------------------------------------------------------------
| DOSEN PANEL (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])
            ->name('dashboard');

        // Materi
        Route::resource('materi', DosenMateriController::class);

        // Quiz
        Route::resource('quiz', DosenQuizController::class);

        // Monitoring Nilai
        Route::get('/nilai', [DosenNilaiController::class, 'index'])
            ->name('nilai.index');
    });