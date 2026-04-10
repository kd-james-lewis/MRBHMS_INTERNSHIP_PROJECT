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

Route::middleware('role:doctor')->get('/doctor/dashboard', [GeneralController::class, 'showDashboard']);

Route::middleware('role:nurse')->get('/nurse/dashboard', function () {
    return view('Dashboard.nurse');
});

Route::middleware('role:receptionist')->get('/receptionist/dashboard', function () {
    return view('Dashboard.receptionist');
});

/* Route::middleware('role:patient')->get('/patient/dashboard', function () {
    return view('Dashboard.patient');
});*/
Route::middleware('role:patient')->get('/patient/dashboard', [GeneralController::class, 'showPatientDashboard'])->name('patient-dashboard');

Route::middleware('role:lab_technician')->get('/lab_technician/dashboard', [GeneralController::class, 'showDashboard']);

Route::middleware('role:pharmacist')->get('/pharmacy/dashboard', [GeneralController::class, 'showDashboard']);






// patient routes
Route::middleware('role:patient')->group(function () {
    Route::post('/patient/feedback/store', [AdminController::class, 'storeFeedback'])->name('patient-feedback-store');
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
// Route::get('/doctor/dashboard', [GeneralController::class, 'showDashboard']); // Removed duplicate - using middleware route
// Route::get('/patient/dashboard', [GeneralController::class, 'showDashboard']); // Removed duplicate
Route::get('/nurse/dashboard', [GeneralController::class, 'showDashboard']);
Route::get('/lab_technician/dashboard', [GeneralController::class, 'showDashboard']);
Route::get('/pharmacist/dashboard', [GeneralController::class, 'showDashboard']);

// Medical Record routes - accessible to all authenticated users (validation in controller)
Route::get('/medical-record/{patientId}', [\App\Http\Controllers\MedicalRecordController::class, 'show'])->name('medical-record-show');
Route::get('/my-medical-record', [\App\Http\Controllers\MedicalRecordController::class, 'showMyRecord'])->name('medical-record-my');
Route::post('/medical-record/{medicalRecordId}/vital', [\App\Http\Controllers\MedicalRecordVitalController::class, 'store'])->name('medical-record-vital-store');
Route::post('/medical-record/{medicalRecordId}/document', [\App\Http\Controllers\MedicalRecordDocumentController::class, 'store'])->name('medical-record-document-store');
Route::get('/medical-record/document/{documentId}/download', [\App\Http\Controllers\MedicalRecordDocumentController::class, 'download'])->name('medical-record-document-download');

// Lab Test routes
Route::post('/medical-record/{medicalRecordId}/lab-test', [\App\Http\Controllers\LabTestController::class, 'storeRequest'])->name('lab-test-store-request');
Route::post('/lab-test/{labTestId}/upload', [\App\Http\Controllers\LabTestController::class, 'uploadResult'])->name('lab-test-upload-result');
Route::get('/lab-test/{labTestId}/download', [\App\Http\Controllers\LabTestController::class, 'download'])->name('lab-test-download');
Route::get('/medical-record/{medicalRecordId}/lab-tests', [\App\Http\Controllers\LabTestController::class, 'getLabTests'])->name('lab-tests-get');
Route::get('/patient/{patientId}/lab-tests/pending', [\App\Http\Controllers\LabTestController::class, 'getPendingLabTests'])->name('lab-tests-pending');


