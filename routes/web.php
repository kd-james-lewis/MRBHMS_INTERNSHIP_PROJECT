<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('landingP');
});

// authentication controllers

//login
Route::get('/login',[AuthController::class, 'showLogin'])->name('login');
Route::post('/login',[AuthController::class, 'Login']);

//register
// Route::get('/register',[AuthController::class, 'showRegister'])->name('register');
// Route::post('/register', [AuthController::class, 'register']);

// logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

//dashboard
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







// creating a new user
Route::middleware('role:admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'showDashboard']);
    // Route::get('/admin/users/create', [AdminController::class, 'showCreateUser'])->name('admin-users-create');
    Route::post('/admin/users/create', [AdminController::class, 'createUser'])->name('admin-users-create');
});


// creating patient by receptionist

Route::middleware('role:receptionist')->group(function () {
    // Route::get('/reception/patients/create', [ReceptionController::class, 'showCreatePatient'])->name('reception-patients-create');
    Route::post('/reception/patients/create', [ReceptionController::class, 'createPatient'])->name('reception-patients-create');
});