<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaSelectionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\Admin\InsightController;
use App\Http\Controllers\Admin\QuestController;
use App\Http\Controllers\UserQuestController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    
    Route::resource('insights', App\Http\Controllers\Admin\InsightController::class);
     Route::resource('quests', QuestController::class);
});


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.edit');
    Route::post('/profile/update-info', [ProfileController::class, 'updateInfo'])->name('profile.updateInfo');
    Route::delete('/profile/delete', [ProfileController::class, 'destroy'])->name('profile.destroy');



    Route::post('/select-persona', [PersonaSelectionController::class, 'store'])->name('persona.select.store');
    //Route::post('/persona/select/{id}', [PersonaSelectionController::class, 'store'])->name('persona.select');

    Route::get('/select-persona', [PersonaSelectionController::class, 'index'])->name('persona.select');
    Route::post('/select-persona', [PersonaSelectionController::class, 'store'])->name('persona.select');

    Route::get('/journal', [JournalController::class, 'create'])->name('journal.create');
    Route::post('/journal', [JournalController::class, 'store'])->name('journal.store');

    
    Route::post('/quests/{quest}/complete', [UserQuestController::class, 'complete'])
        ->name('quests.complete')
        ->middleware('auth');

});

require __DIR__.'/auth.php';
