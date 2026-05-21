<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome'); 
});
//Route::view('/post/first/', 'post');
Route::get('/poswww', function () {
 return view('post');
})->name('mypost');
// --- Authentication Routes ---
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    
    Route::middleware(['checkRole:patient'])->group(function () {
        Route::get('/patient/dashboard', [\App\Http\Controllers\PatientController::class, 'index'])->name('patient.dashboard');
        Route::post('/patient/profile/save', [\App\Http\Controllers\PatientController::class, 'storeProfile'])->name('patient.profile.save');
        Route::post('/patient/account/save', [\App\Http\Controllers\PatientController::class, 'updateAccount'])->name('patient.account.save');
        Route::get('/patient/api/doctor-slots', [\App\Http\Controllers\PatientController::class, 'getDoctorSlots'])->name('patient.api.doctor-slots');
        Route::post('/patient/appointments/book', [\App\Http\Controllers\PatientController::class, 'bookAppointment'])->name('patient.appointments.book');
        Route::post('/patient/payment/verify', [\App\Http\Controllers\PatientController::class, 'verifyPayment'])->name('patient.payment.verify');
        Route::get('/patient/prescription/{id}/download', [\App\Http\Controllers\PatientController::class, 'downloadPrescriptionPdf'])->name('patient.prescription.download');
    });

    Route::middleware(['checkRole:doctor'])->group(function () {
        Route::get('/doctor/dashboard', [DoctorController::class, 'index'])->name('doctor.dashboard');
        Route::post('/doctor/profile/save', [DoctorController::class, 'storeProfile'])->name('doctor.profile.save');
        Route::post('/doctor/appointments/{id}/status', [DoctorController::class, 'updateAppointmentStatus'])->name('doctor.appointments.status');
        Route::post('/doctor/appointments/{id}/prescription', [DoctorController::class, 'savePrescription'])->name('doctor.appointments.prescription');
        Route::get('/doctor/prescription/{id}/download', [DoctorController::class, 'downloadPrescriptionPdf'])->name('doctor.prescription.download');
    });

    Route::middleware(['checkRole:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
        
        Route::post('/doctors/{id}/toggle-approve', [\App\Http\Controllers\AdminController::class, 'toggleDoctorApproval'])->name('doctor.toggle-approve');
        
        // Walk-in booking routes
        Route::get('/api/doctor-slots', [\App\Http\Controllers\AdminController::class, 'getDoctorSlots'])->name('api.doctor-slots');
        Route::post('/appointments/walkin', [\App\Http\Controllers\AdminController::class, 'bookWalkInAppointment'])->name('appointments.walkin');
    });

});

Route::get('/check-student', [StudentController::class, 'showName']);
Route::fallback(function(){
    return "<h1> Page not found</h1>";
});
Route::get('/test-mail', function () {
    Mail::raw('Hello, email is working 👍', function ($message) {
        $message->to('nikhilch0078@gmail.com')
                ->subject('Test Mail');
    });

    return "Email Sent";
});
Route::get('/doctor/appointment-row/{id}', [DoctorController::class, 'appointmentRow']);
Route::get('/doctor/appointment-row/{id}', [App\Http\Controllers\DoctorController::class, 'appointmentRow']);
