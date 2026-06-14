<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ResourceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'aboutUs'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/comment-ca-marche', [HomeController::class, 'howItWorks'])->name('how-it-works');

// Services Routes
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/services/category/{category}', [ServiceController::class, 'byCategory'])->name('services.category');

// Courses Routes
Route::get('/formations', [CourseController::class, 'index'])->name('courses.index');
Route::get('/formations/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/formations/category/{category}', [CourseController::class, 'byCategory'])->name('courses.category');
Route::post('/formations/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
Route::get('/formations/{enrollment}/confirmation', [CourseController::class, 'enrollmentConfirmation'])->name('courses.enrollment-confirmation');

// Appointments Routes
Route::get('/rendez-vous', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/rendez-vous', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/rendez-vous/{appointment}/confirmation', [AppointmentController::class, 'confirmation'])->name('appointments.confirmation');

// Resources Routes
Route::get('/ressources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/ressources/{resource}', [ResourceController::class, 'show'])->name('resources.show');
Route::get('/ressources/type/{type}', [ResourceController::class, 'byType'])->name('resources.type');
Route::get('/ressources/category/{category}', [ResourceController::class, 'byCategory'])->name('resources.category');
Route::get('/ressources/{resource}/download', [ResourceController::class, 'download'])->name('resources.download');
Route::get('/ressources/{resource}/redirect', [ResourceController::class, 'redirect'])->name('resources.redirect');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::get('/mes-formations', [CourseController::class, 'enrollmentIndex'])->name('courses.my-enrollments');
});

// Admin Routes
use App\Http\Controllers\AdminController;
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/{appointment}', [AdminController::class, 'appointmentShow'])->name('appointments.show');
    Route::patch('/appointments/{appointment}', [AdminController::class, 'appointmentUpdate'])->name('appointments.update');

    Route::get('/enrollments', [AdminController::class, 'enrollments'])->name('enrollments');
    Route::get('/enrollments/{enrollment}', [AdminController::class, 'enrollmentShow'])->name('enrollments.show');
    Route::patch('/enrollments/{enrollment}', [AdminController::class, 'enrollmentUpdate'])->name('enrollments.update');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}', [AdminController::class, 'userShow'])->name('users.show');

    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::get('/courses/create', [AdminController::class, 'courseCreate'])->name('courses.create');
    Route::post('/courses', [AdminController::class, 'courseStore'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminController::class, 'courseEdit'])->name('courses.edit');
    Route::patch('/courses/{course}', [AdminController::class, 'courseUpdate'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminController::class, 'courseDestroy'])->name('courses.destroy');

    Route::get('/services', [AdminController::class, 'services'])->name('services');
    Route::get('/services/create', [AdminController::class, 'serviceCreate'])->name('services.create');
    Route::post('/services', [AdminController::class, 'serviceStore'])->name('services.store');
    Route::get('/services/{service}/edit', [AdminController::class, 'serviceEdit'])->name('services.edit');
    Route::patch('/services/{service}', [AdminController::class, 'serviceUpdate'])->name('services.update');
    Route::delete('/services/{service}', [AdminController::class, 'serviceDestroy'])->name('services.destroy');

    Route::get('/resources', [AdminController::class, 'resources'])->name('resources');
    Route::get('/resources/create', [AdminController::class, 'resourceCreate'])->name('resources.create');
    Route::post('/resources', [AdminController::class, 'resourceStore'])->name('resources.store');
    Route::get('/resources/{resource}/edit', [AdminController::class, 'resourceEdit'])->name('resources.edit');
    Route::patch('/resources/{resource}', [AdminController::class, 'resourceUpdate'])->name('resources.update');
    Route::delete('/resources/{resource}', [AdminController::class, 'resourceDestroy'])->name('resources.destroy');
});

// Breeze Authentication Routes
require __DIR__.'/auth.php';
