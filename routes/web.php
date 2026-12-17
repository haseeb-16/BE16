<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
Route::get('/',fn()=>redirect()->route('employees.index'));
Route::get('/employees/trash',[EmployeeController::class,'trashed'])->name('employees.trashed');
Route::patch('/employees/{id}/restore',[EmployeeController::class,'restore'])->name('employees.restore');
Route::delete('/employees/{id}/force',[EmployeeController::class,'forceDelete'])->name('employees.forceDelete');
Route::resource('employees',EmployeeController::class);
Route::resource('departments',DepartmentController::class)->except('show');
Route::resource('designations',DesignationController::class)->except('show');
