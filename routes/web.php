<?php

use App\Http\Controllers\GeneralController;
use App\Http\Controllers\ReceptionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReceptionistController;






Route::get('/', function () {
    return view('landingP');
});







// authentication controllers

//login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'Login']);



//register
// Route::get('/register',[AuthController::class, 'showRegister'])->name('register');
// Route::post('/register', [AuthController::class, 'register']);




// logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');




//dashboard related routes
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');




Route::middleware('role:admin')->get('/admin/dashboard', function () {
    return view('Dashboard.admin');
});

Route::middleware('role:doctor')->get('/doctor/dashboard', function () {
    return view('Dashboard.doctor');
});

Route::middleware('role:nurse')->get('/nurse/dashboard', function () {
    return view('Dashboard.nurse');
});

Route::middleware('role:receptionist')->get('/receptionist/dashboard', function () {
    return view('Dashboard.receptionist');
});

Route::middleware('role:patient')->get('/patient/dashboard', function () {
    return view('Dashboard.patient');
});

Route::middleware('role:lab_technician')->get('/lab/dashboard', function () {
    return view('Dashboard.lab');
});

Route::middleware('role:pharmacist')->get('/pharmacy/dashboard', function () {
    return view('Dashboard.pharmacist');
});








// admin routes
Route::middleware('role:admin')->group(function () {

    // creating a new user
    Route::post('/admin/users/create', [AdminController::class, 'createUser'])->name('admin-users-create');

    // Staff management routes
    Route::post('/admin/staff/{id}/update', [AdminController::class, 'updateStaff'])->name('admin-staff-update');
    Route::delete('/admin/staff/{id}', [AdminController::class, 'deleteStaff'])->name('admin-staff-delete');

    // Patient management routes
    Route::post('/admin/patients/{id}/update', [AdminController::class, 'updatePatient'])->name('admin-patient-update');
    Route::delete('/admin/patients/{id}', [AdminController::class, 'deletePatient'])->name('admin-patients-delete');

    // Department CRUD routes
    Route::get('/admin/departments', [AdminController::class, 'listDepartments'])->name('admin-departments-list');
    Route::post('/admin/departments', [AdminController::class, 'storeDepartment'])->name('admin-departments-store');
    Route::get('/admin/departments/{id}/edit', [AdminController::class, 'editDepartment'])->name('admin-departments-edit');
    Route::post('/admin/departments/{id}/update', [AdminController::class, 'updateDepartment'])->name('admin-departments-update');
    Route::delete('/admin/departments/{id}', [AdminController::class, 'deleteDepartment'])->name('admin-departments-delete');


});









// receptionist routes
Route::middleware('role:receptionist')->group(function () {
    // creating patient by receptionist  
    Route::post('/reception/patients/create', [ReceptionistController::class, 'createPatient'])->name('receptionist-patients-create');

    // Patient management routes
    Route::post('/receptionist/patients/{id}/update', [ReceptionistController::class, 'updatePatient'])->name('receptionist-patient-update');
    Route::get('/receptionist/patients', [ReceptionistController::class, 'getPatients'])->name('receptionist-patients-list');
    Route::delete('/receptionist/patients/{id}', [ReceptionistController::class, 'deletePatient'])->name('receptionist-patients-delete');

});









// general routes for all authenticated users

// update profile route for all users
Route::post('/update', [GeneralController::class, 'updateProfile'])->name('user-profile-update');

// show dashboard route for all users
Route::get('/admin/dashboard', [GeneralController::class, 'showDashboard']);
Route::get('/receptionist/dashboard', [GeneralController::class, 'showDashboard']);
Route::get('/doctor/dashboard', [GeneralController::class, 'showDashboard']);
Route::get('/patient/dashboard', [GeneralController::class, 'showDashboard']);
Route::get('/nurse/dashboard', [GeneralController::class, 'showDashboard']);
Route::get('/lab_technician/dashboard', [GeneralController::class, 'showDashboard']);
Route::get('/pharmacist/dashboard', [GeneralController::class, 'showDashboard']);

