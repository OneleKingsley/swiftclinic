<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DoctorDashboardController;
use App\Http\Controllers\PatientDashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Doctor;
use App\Models\Specialty;
use App\Http\Controllers\PassportHeadshotController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\AppointmentController;

Route::get('/', function () {
    $featuredSpecialties = (class_exists(Specialty::class) && Schema::hasTable('specialties'))
        ? Specialty::query()->take(4)->get()->map(fn ($specialty) => [
            'name' => $specialty->name,
            'description' => $specialty->description,
        ])->all()
        : [];

    return view('home', compact('featuredSpecialties'));
})->name('home');

Route::get('/specialties', function () {
    $specialties = (class_exists(Specialty::class) && Schema::hasTable('specialties'))
        ? Specialty::withCount('doctors')->orderBy('name')->get()
        : collect();

    return view('specialties.specialties', compact('specialties'));
})->name('specialties.index');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::prefix('doctors')->name('doctors.')->group(function () {
    Route::get('/', [App\Http\Controllers\DoctorController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\DoctorController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\DoctorController::class, 'store'])->name('store');
    Route::get('/{doctor}/edit', [App\Http\Controllers\DoctorController::class, 'edit'])->name('edit');
    Route::put('/{doctor}', [App\Http\Controllers\DoctorController::class, 'update'])->name('update');
    Route::delete('/{doctor}', [App\Http\Controllers\DoctorController::class, 'destroy'])->name('destroy');
});

Route::get('/dashboard', function (Request $request) {
    $role = $request->user()?->role;

    return match ($role) {
        'admin' => redirect(route('admin.dashboard', absolute: false)),
        'doctor' => redirect(route('doctor.dashboard', absolute: false)),
        default => redirect(route('patient.dashboard', absolute: false)),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/doctors/{doctorProfile}/approval', [AdminDashboardController::class, 'updateDoctorApproval'])
        ->name('admin.doctors.approval');
});

Route::middleware(['auth', 'verified', 'role:doctor'])->group(function () {
    Route::get('/doctor/dashboard', [DoctorDashboardController::class, 'index'])->name('doctor.dashboard');
    Route::patch('/doctor/profile', [DoctorDashboardController::class, 'updateProfile'])->name('doctor.profile.update');
});

Route::middleware(['auth', 'verified', 'role:patient'])->group(function () {
    Route::get('/patient/dashboard', [PatientDashboardController::class, 'index'])->name('patient.dashboard');
    Route::patch('/patient/profile', [PatientDashboardController::class, 'updateProfile'])->name('patient.profile.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::post('/passport-headshot', [PassportHeadshotController::class, 'update'])
        ->name('passport.photo.update');
});

Route::get('/user/profile', [ProfileController::class, 'show'])->name('profile.show');

Route::middleware(['auth', 'verified', 'role:patient', 'patient.profile'])->group(function () {
    Route::get('/appointments/book', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
});

Route::middleware(['auth', 'verified', 'role:patient'])->group(function () {
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
});

Route::middleware(['auth', 'verified', 'role:doctor', 'doctor.approved'])->group(function () {
    Route::get('/doctor/appointments', [AppointmentController::class, 'doctorIndex'])->name('doctor.appointments.index');
});

require __DIR__.'/auth.php';