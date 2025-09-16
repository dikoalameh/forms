<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('forms.existing.form2a');
});

Route::get('/forms/existing/form2b', function () {
    return view('forms.existing.form2b');
});

Route::get('/forms/existing/form2c', function () {
    return view('forms.existing.form2c');
});

Route::get('/forms/existing/form2d', function () {
    return view('forms.existing.form2d');
});

Route::get('/forms/iacuc/iacuc-review-protocol-checklist', function () {
    return view('forms.iacuc.iacuc-review-protocol-checklist');
});

Route::get('/forms/iacuc/iacuc-review-protocol-form', function () {
    return view('forms.iacuc.iacuc-review-protocol-form');
});

Route::get('/forms/reviewer/form3b', function () {
    return view('forms.reviewer.form3b');
});

Route::get('/forms/reviewer/form3d', function () {
    return view('forms.reviewer.form3d');
});

Route::get('/forms/reviewer/form3e', function () {
    return view('forms.reviewer.form3e');
});

Route::get('/forms/student/form3d', function () {
    return view('forms.student.form3d');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
