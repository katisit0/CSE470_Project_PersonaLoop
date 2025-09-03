<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaSelectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\Admin\InsightController;
use App\Http\Controllers\Admin\QuestController;
use App\Http\Controllers\UserQuestController;
use App\Http\Controllers\Admin\AdminAchievementController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    
    Route::resource('insights', App\Http\Controllers\Admin\InsightController::class);
    Route::resource('quests', QuestController::class);

    
    Route::resource('achievements', AdminAchievementController::class);


});


Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.edit');
    Route::post('/profile/update-info', [ProfileController::class, 'updateInfo'])->name('profile.updateInfo');
    Route::delete('/profile/delete', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Persona Selection
    Route::get('/select-persona', [PersonaSelectionController::class, 'index'])->name('persona.select');
    Route::post('/select-persona', [PersonaSelectionController::class, 'store'])->name('persona.select.store');

    // Journal
    Route::get('/journal', [JournalController::class, 'create'])->name('journal.create');
    Route::post('/journal', [JournalController::class, 'store'])->name('journal.store');

    // Quests
    Route::post('/quests/{quest}/complete', [UserQuestController::class, 'complete'])->name('quests.complete');
});


require __DIR__.'/auth.php';
