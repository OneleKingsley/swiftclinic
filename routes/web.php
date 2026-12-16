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
    Route::get('/', function (Request $request) {
        $specialties = (class_exists(Specialty::class) && Schema::hasTable('specialties'))
            ? Specialty::orderBy('name')->get()
            : collect();

        if (class_exists(Doctor::class) && Schema::hasTable('doctors')) {
            $query = Doctor::query();

            if (method_exists(Doctor::class, 'specialty')) {
                $query->with('specialty');
            }

            if ($request->filled('search')) {
                $search = $request->string('search')->trim();
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
            }

            if ($request->filled('specialty_id')) {
                $query->where('specialty_id', $request->input('specialty_id'));
            }

            $doctors = $query->orderBy('last_name')->orderBy('first_name')->get();
        } else {
            $doctors = collect();
        }

        return view('doctors.doctors', compact('doctors', 'specialties'));
    })->name('index');

    Route::get('/create', function () {
        $specialties = (class_exists(Specialty::class) && Schema::hasTable('specialties'))
            ? Specialty::orderBy('name')->get()
            : collect();

        return view('doctors.create', compact('specialties'));
    })->name('create');

    Route::post('/', function (Request $request) {
        if (! (class_exists(Doctor::class) && Schema::hasTable('doctors'))) {
            return redirect()->route('doctors.index')->with('success', 'Doctor record submitted.');
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'specialty_id' => ['required', 'integer'],
            'licence_number' => ['required', 'string', 'max:100'],
            'availability' => ['required', 'in:Available,Unavailable'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        Doctor::create($validated);

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully.');
    })->name('store');

    Route::get('/{doctor}/edit', function ($doctor) {
        $specialties = (class_exists(Specialty::class) && Schema::hasTable('specialties'))
            ? Specialty::orderBy('name')->get()
            : collect();

        $doctorModel = (class_exists(Doctor::class) && Schema::hasTable('doctors'))
            ? Doctor::findOrFail($doctor)
            : (object) [
                'id' => $doctor,
                'first_name' => '',
                'last_name' => '',
                'email' => '',
                'phone' => '',
                'specialty_id' => null,
                'licence_number' => '',
                'availability' => 'Available',
                'consultation_fee' => null,
            ];

        return view('doctors.edit', [
            'doctor' => $doctorModel,
            'specialties' => $specialties,
        ]);
    })->name('edit');

    Route::put('/{doctor}', function (Request $request, $doctor) {
        if (! (class_exists(Doctor::class) && Schema::hasTable('doctors'))) {
            return redirect()->route('doctors.index')->with('success', 'Doctor record updated.');
        }

        $doctorModel = Doctor::findOrFail($doctor);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'specialty_id' => ['required', 'integer'],
            'licence_number' => ['required', 'string', 'max:100'],
            'availability' => ['required', 'in:Available,Unavailable'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $doctorModel->update($validated);

        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully.');
    })->name('update');

    Route::delete('/{doctor}', function ($doctor) {
        if (class_exists(Doctor::class) && Schema::hasTable('doctors')) {
            Doctor::findOrFail($doctor)->delete();
        }

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    })->name('destroy');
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

require __DIR__.'/auth.php';