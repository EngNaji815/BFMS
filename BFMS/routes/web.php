<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\Employee\EmployeeTaskController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Manager\ProjectController as ManagerProjectController;
use App\Http\Controllers\Manager\TaskController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/change-password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profile/change-password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard',[AdminDashboardController::class, 'index'])->name('admin.dashboard');
       Route::resource('employees', EmployeeController::class);
       Route::resource('managers', ManagerController::class);
       Route::resource('customers', CustomerController::class)->except(['create', 'edit']);
       Route::get('projects/index',[ProjectController::class,'index'])->name('projects.index');
       
    Route::post('projects/store',[ProjectController::class,'store'])->name('projects.store');
    Route::put('projects/{project}', [ProjectController::class, 'update'])
    ->name('projects.update');

Route::delete('projects/{project}', [ProjectController::class, 'destroy'])
    ->name('projects.destroy');

});



Route::middleware(['auth', 'role:manager'])->group(function () {


    Route::get('/manager/dashboard',[ManagerDashboardController::class, 'index'])
    ->name('manager.dashboard'); 
    Route::get('/manager/projects', [ManagerProjectController::class, 'index'])
        ->name('manager.projects.index');
    Route::post('/manager/projects/{project}/employees', [ManagerProjectController::class, 'assignEmployee'])
        ->name('manager.projects.employees.assign');
    Route::delete('/manager/projects/{project}/employees/{employee}', [ManagerProjectController::class, 'removeEmployee'])
        ->name('manager.projects.employees.remove');    
    Route::get('/manager/projects/{project}', [ManagerProjectController::class, 'show'])
    ->name('manager.projects.show');

    Route::post('/manager/projects/{project}/tasks', [TaskController::class, 'store'])
    ->name('manager.projects.tasks.store');

    Route::put('/manager/projects/{project}/tasks/{task}', [TaskController::class, 'update'])
    ->name('manager.projects.tasks.update');

 Route::delete('/manager/projects/{project}/tasks/{task}', [TaskController::class, 'destroy'])
    ->name('manager.projects.tasks.destroy');
});
 

Route::middleware(['auth', 'role:employee'])->group(function () {

    Route::get('/employee/dashboard', [EmployeeDashboardController::class, 'index'])
    ->name('employee.dashboard');

    Route::post('/employee/tasks/{task}/complete',[EmployeeTaskController::class, 'complete'])
    ->name('employee.tasks.complete');
});


Route::middleware(['auth', 'role:customer'])->group(function () {

    Route::get('/customer/dashboard', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');

});