<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Dashboard routes
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/filter', [DashboardController::class, 'index'])->name('dashboard.filter');
Route::get('/machines', [DashboardController::class, 'getMachines'])->name('machines.get');

// Reports routes
Route::resource('reports', ReportsController::class);
Route::get('/reports/export/csv', [ReportsController::class, 'export'])->name('reports.export');



