<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;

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




Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost'])->name('register');
    Route::get('/', [AuthController::class, 'loginOption'])->name('loginOption');
    Route::get('/student-login', [AuthController::class, 'studentlogin'])->name('studentlogin');
    Route::get('/admin-login', [AuthController::class, 'adminlogin'])->name('adminlogin');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('loginpost');
});

Route::group(['middleware' => 'auth'], function () {

    // Always define routes normally
    Route::get('/admin-dashboard', [HomeController::class, 'adminDashboard'])->name('adminDashboard');
    Route::get('/application', [HomeController::class, 'application'])->name('Application');
    Route::get('/internships', [HomeController::class, 'internships'])->name('Internships');

Route::get('/application/edit/{id}', [HomeController::class, 'editApplication'])->name('application.edit');

Route::post('/application/update/{id}', [HomeController::class, 'updateApplication'])->name('application.update');

Route::delete('/application/delete/{id}', [HomeController::class, 'deleteApplication'])->name('application.delete');




    Route::get('/admin-add-internship', [HomeController::class, 'adminAddInternship'])->name('adminAddInternship');
    Route::get('/manage-students', [HomeController::class, 'manageStudents'])->name('manageStudents');

    Route::get('/manage-students-edit/{id}', [HomeController::class, 'editStudent'])->name('manage.students.edit');

    Route::post('/manage-students-update/{id}', [HomeController::class, 'updateStudent'])->name('manage.students.update');

    Route::delete('/students/{id}', [HomeController::class, 'destroy'])->name('students.destroy');


      Route::get('/admin-profile', [HomeController::class, 'adminProfile'])->name('adminProfile');
       Route::post('/admin/profile/update', [HomeController::class, 'adminupdateProfile'])->name('admin.update');

       Route::post('/admin-add-internship-post', [HomeController::class, 'adminAddInternshipPost'])->name('adminAddInternshipPost');










    // Student Routes
    Route::get('/student-dashboard', [HomeController::class, 'studentDashboard'])->name('studentDashboard');
    Route::get('/student-internship', [HomeController::class, 'studentInternship'])->name('studentInternship');
    Route::get('/student-profile', [HomeController::class, 'studentProfile'])->name('studentProfile');
    Route::get('/student-apply/{id}', [HomeController::class, 'studentApply'])->name('studentApply');

    Route::post('/student/profile/update', [HomeController::class, 'updateProfile'])->name('student.update');

    Route::post('/student/form', [HomeController::class, 'studentForm'])->name('student.form');






    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');
});
