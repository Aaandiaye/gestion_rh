<?php 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\PointageController;
use App\Http\Controllers\DashboardController;

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('employes', EmployeController::class);
    Route::resource('conges', CongeController::class);
    Route::post('conges/{conge}/approve', [CongeController::class, 'approuver'])->name('conges.approuver');
    Route::post('conges/{conge}/refuse', [CongeController::class, 'rejeter'])->name('conges.rejeter');
    Route::resource('pointages', PointageController::class);
    Route::get('/pointages/rapport', [PointageController::class, 'rapport'])->name('pointages.rapport');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';