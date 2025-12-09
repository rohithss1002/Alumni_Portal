<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\DepartmentController;
use App\Http\Controllers\SuperAdmin\InstitutionController;
use App\Http\Controllers\SuperAdmin\AlumniController as SuperAdminAlumniController;
use App\Http\Controllers\DepartmentAdmin\DashboardController as DeptAdminDashboardController;
use App\Http\Controllers\DepartmentAdmin\AlumniController as DeptAdminAlumniController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|---------------------------------------------------------
| Authenticated user profile routes
|---------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|---------------------------------------------------------
| Superadmin area (uses role:superadmin)
| All superadmin routes are inside this prefix & middleware
|---------------------------------------------------------
*/
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Institutions CRUD
        Route::resource('institutions', InstitutionController::class);

        // Departments CRUD (keeps your existing DepartmentController)
        Route::resource('departments', DepartmentController::class);

        // Alumni management for superadmin
        Route::resource('alumni', SuperAdminAlumniController::class);
        Route::post('alumni/{id}/approve', [SuperAdminAlumniController::class, 'approve'])
            ->name('alumni.approve');
        Route::post('alumni/{id}/reject', [SuperAdminAlumniController::class, 'reject'])
            ->name('alumni.reject');
    });

/*
|---------------------------------------------------------
| Department admin area (uses role:department_admin)
|---------------------------------------------------------
*/
Route::middleware(['auth', 'role:department_admin'])
    ->prefix('department-admin')
    ->name('department_admin.')
    ->group(function () {

        Route::get('/dashboard', [DeptAdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('alumni', DeptAdminAlumniController::class)
            ->except(['show']);

        Route::post('alumni/{id}/approve', [DeptAdminAlumniController::class, 'approve'])
            ->name('alumni.approve');

        Route::post('alumni/{id}/reject', [DeptAdminAlumniController::class, 'reject'])
            ->name('alumni.reject');
    });

require __DIR__ . '/auth.php';
