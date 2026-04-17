<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\CoachingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SchoolController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('home');

Route::get('/dashboard', DashboardController::class)
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::view('imports', 'imports.index')->name('imports.index');

    Route::get('coachings/export', [CoachingController::class, 'export'])->name('coachings.export');
    Route::get('coachings/sample', [CoachingController::class, 'sample'])->name('coachings.sample');
    Route::post('coachings/import', [CoachingController::class, 'import'])->name('coachings.import');
    Route::resource('coachings', CoachingController::class)->except(['show']);

    Route::get('categories/export', [CategoryController::class, 'export'])->name('categories.export');
    Route::get('categories/sample', [CategoryController::class, 'sample'])->name('categories.sample');
    Route::post('categories/import', [CategoryController::class, 'import'])->name('categories.import');
    Route::resource('categories', CategoryController::class)->except(['show']);

    Route::get('exams/export', [ExamController::class, 'export'])->name('exams.export');
    Route::get('exams/sample', [ExamController::class, 'sample'])->name('exams.sample');
    Route::post('exams/import', [ExamController::class, 'import'])->name('exams.import');
    Route::resource('exams', ExamController::class)->except(['show']);

    Route::resource('colleges', CollegeController::class)->except(['show']);
    Route::resource('leads', LeadController::class)->except(['show']);
    Route::resource('reviews', ReviewController::class)->except(['show']);
    Route::resource('schools', SchoolController::class)->except(['show']);
});

require __DIR__.'/auth.php';
