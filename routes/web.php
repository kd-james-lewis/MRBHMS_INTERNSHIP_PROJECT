<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;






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

Route::middleware('role:receptionist')->get('/reception/dashboard', function () {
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
    // admin dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'showDashboard']);

    // creating a new user
    Route::post('/admin/users/create', [AdminController::class, 'createUser'])->name('admin-users-create');

    // updating admin profile
    Route::post('/admin/profile/update', [AdminController::class, 'updateProfile'])->name('admin-profile-update');

    // listing and deleting patients
    Route::get('/admin/patients', [AdminController::class, 'getPatients'])->name('admin-patients-list');
    Route::delete('/admin/patients/{id}', [AdminController::class, 'deletePatient'])->name('admin-patients-delete');

    // Staff management routes
    Route::post('/admin/staff/{id}/update', [AdminController::class, 'updateStaff'])->name('admin-staff-update');
    Route::delete('/admin/staff/{id}', [AdminController::class, 'deleteStaff'])->name('admin-staff-delete');

    // Patient management routes
    Route::get('/admin/patients/{id}/edit', [AdminController::class, 'editPatient'])->name('admin-patient-edit');
    Route::post('/admin/patients/{id}/update', [AdminController::class, 'updatePatient'])->name('admin-patient-update');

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
    Route::post('/reception/patients/create', [ReceptionController::class, 'createPatient'])->name('reception-patients-create');
});