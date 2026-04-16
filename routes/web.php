<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
//    Route::resource('tasks', TaskController::class);
    Route::controller(TaskController::class)->group(function () {
        Route::get('/tasks', 'index')->name('tasks.index');
        Route::get('/tasks/create', 'create')->name('tasks.create');
        Route::post('/tasks', 'store')->name('tasks.store');
        Route::get('/tasks/{task}', 'show')->name('tasks.show');
        Route::get('/tasks/{task}/edit', 'edit')->name('tasks.edit');
        Route::put('/tasks/{task}', 'update')->name('tasks.update');
        Route::delete('/tasks/{task}', 'destroy')->name('tasks.destroy');
        Route::put('/tasks/{task}/done', 'done')->name('tasks.done');
        Route::put('/tasks/{task}/pending', 'pending')->name('tasks.pending');
    });

    Route::controller(EmployeeController::class)->group(function () {
        Route::get('/employees', 'index')->name('employees.index');
        Route::get('/employees/create', 'create')->name('employees.create');
        Route::post('/employees', 'store')->name('employees.store');
        Route::get('/employees/{employee}', 'show')->name('employees.show');
        Route::get('/employees/{employee}/edit', 'edit')->name('employees.edit');
        Route::put('/employees/{employee}', 'update')->name('employees.update');
        Route::delete('/employees/{employee}', 'destroy')->name('employees.destroy');
        Route::put('/employees/{employee}/active', 'active')->name('employees.active');
        Route::put('/employees/{employee}/inactive', 'inactive')->name('employees.inactive');
    });
//    Route::resource('employees', EmployeeController::class);
    Route::get('/departments', function () {
        return 'Department';
    })->name('departments');
    Route::get('/roles', function () {
        return 'Role';
    })->name('roles');
    Route::get('/presences', function () {
        return 'Presence';
    })->name('presences');

    Route::get('/payrolls', function () {
        return 'Payroll';
    })->name('payrolls');
    Route::get('/leave-requests', function () {
        return 'Leave Request';
    })->name('leave-requests');
});

