<?php

use App\Http\Controllers\Admin\AdminAchievementController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\InsightController;
use App\Http\Controllers\Admin\PersonaController;
use App\Http\Controllers\Admin\QuestController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\PersonaSelectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserQuestController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/select-persona', [PersonaSelectionController::class, 'index'])->name('persona.select');
    Route::post('/select-persona', [PersonaSelectionController::class, 'store'])->name('persona.select.store');

    Route::post('/quests/{quest}/complete', [UserQuestController::class, 'complete'])->name('quests.complete');

    Route::get('/journal', [JournalController::class, 'create'])->name('journal.create');
    Route::post('/journal', [JournalController::class, 'store'])->name('journal.store');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    Route::resource('insights', InsightController::class)->except('show');
    Route::resource('quests', QuestController::class)->except('show');
    Route::resource('achievements', AdminAchievementController::class)->except('show');
    Route::resource('personas', PersonaController::class)->except('show');
    Route::resource('users', UserController::class)->only('index', 'create', 'store', 'destroy');
    Route::patch('users/{user}/make-admin', [UserController::class, 'makeAdmin'])->name('users.makeAdmin');
});

require __DIR__.'/auth.php';
