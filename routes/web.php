<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\ApplicationController;

Route::get('/', [PageController::class, 'home']);
Route::get('/actors', [PageController::class, 'actors']);
Route::get('/database', [PageController::class, 'database']);
Route::get('/design', [PageController::class, 'design']);

Route::resource('students', StudentController::class)->except(['show']);
Route::get('students/print/all', [StudentController::class, 'print'])->name('students.print');

Route::resource('companies', CompanyController::class)->except(['show']);
Route::get('companies/print/all', [CompanyController::class, 'print'])->name('companies.print');

Route::resource('supervisors', SupervisorController::class)->except(['show']);
Route::get('supervisors/print/all', [SupervisorController::class, 'print'])->name('supervisors.print');

Route::resource('internships', InternshipController::class)->except(['show']);
Route::get('internships/print/all', [InternshipController::class, 'print'])->name('internships.print');

Route::resource('applications', ApplicationController::class)->except(['show']);
Route::get('applications/print/all', [ApplicationController::class, 'print'])->name('applications.print');
