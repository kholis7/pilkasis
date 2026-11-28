<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ElectionResetController;
use App\Http\Controllers\Admin\SchoolSettingController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\QuickCountController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\VoterAuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::get('/hasil', [QuickCountController::class, 'index'])->name('quick-count.index');
Route::get('/hasil/data', [QuickCountController::class, 'data'])->name('quick-count.data');
Route::get('/login', [VoterAuthController::class, 'create'])->name('voter.login');
Route::post('/login', [VoterAuthController::class, 'store'])->middleware('throttle:10,1')->name('voter.login.store');
Route::post('/logout', [VoterAuthController::class, 'destroy'])->name('voter.logout');
Route::middleware('voter')->group(function () {
    Route::get('/pemilihan', [VoteController::class, 'index'])->name('vote.index');
    Route::post('/pemilihan', [VoteController::class, 'store'])->name('vote.store');
});
Route::get('/pemilihan/berhasil', [VoteController::class, 'success'])->name('vote.success');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    Route::middleware('admin')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('election/reset', ElectionResetController::class)->name('election.reset');
        Route::get('settings', [SchoolSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SchoolSettingController::class, 'update'])->name('settings.update');
        Route::get('students/cards/print', [StudentController::class, 'cards'])->name('students.cards');
        Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
        Route::resource('students', StudentController::class)->except('show');
        Route::resource('candidates', CandidateController::class)->except('show');
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    });
});
