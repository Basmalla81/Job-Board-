<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes للمرشحين (لازم يكونوا مسجلين دخول)
Route::middleware('auth')->group(function () {
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::post('/jobs/{job}/apply', [JobApplicationController::class, 'store'])->name('jobs.apply');
    Route::get('/my-applications', [JobApplicationController::class, 'myApplications'])->name('applications.index');
    Route::delete('/applications/{application}', [JobApplicationController::class, 'destroy'])->name('applications.destroy');

    Route::get('/chatbot', fn () => view('chatbot'))->name('chatbot.index');
    Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');
});

// Routes خاصة بالأدمن بس
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('jobs', AdminJobController::class)->names('admin.jobs');
    Route::resource('categories', CategoryController::class)->names('admin.categories');
    Route::get('/candidates', [AdminJobController::class, 'candidates'])->name('admin.candidates');
    Route::get('/applications', [AdminJobController::class, 'applications'])->name('admin.applications');
    Route::patch('/applications/{application}/status', [AdminJobController::class, 'updateApplicationStatus'])->name('admin.applications.updateStatus');
});

require __DIR__.'/auth.php';