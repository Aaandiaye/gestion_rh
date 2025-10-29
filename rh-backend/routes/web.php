<?php 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\PointageController;
use App\Http\Controllers\DashboardController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('employes', EmployeController::class);
    Route::resource('conges', CongeController::class);
    Route::post('conges/{conge}/approve', [CongeController::class, 'approuver'])->name('conges.approuver');
    Route::post('conges/{conge}/refuse', [CongeController::class, 'rejeter'])->name('conges.rejeter');
    Route::resource('pointages', PointageController::class);
    Route::get('/pointages/rapport', [PointageController::class, 'rapport'])->name('pointages.rapport');
});

require __DIR__.'/auth.php';
