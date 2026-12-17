<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Appointment::query()->with('doctor.specialty');

        if ($user->role === 'patient') {
            // Check for public patient record (for appointments) or fall back to patientProfile
            $patient = $user->patient;
            $patientProfile = $user->patientProfile;

            // If no public patient record but has profile, try to find by email
            if (! $patient && $patientProfile) {
                $patient = Patient::where('email', $user->email)->first();
            }

            if (! $patient) {
                abort(403, 'Patient profile not found. Please complete your profile.');
            }
            $query->where('patient_id', $patient->id);
        } elseif ($user->role === 'doctor') {
            // Check for public doctor record (for appointments) or fall back to doctorProfile
            $doctor = $user->doctor;
            $doctorProfile = $user->doctorProfile;

            // If no public doctor record but has profile, try to find by email
            if (! $doctor && $doctorProfile) {
                $doctor = Doctor::where('email', $user->email)->first();
            }

            if (! $doctor) {
                abort(403, 'Doctor profile not found. Please complete your profile and wait for approval.');
            }
            $query->where('doctor_id', $doctor->id);
        } else {
            abort(403, 'Unauthorized.');
        }

        $appointments = Schema::hasColumn('appointments', 'appointment_date')
            ? $query->orderBy('appointment_date')->latest('id')->get()
            : $query->latest('id')->get();

        return view('appointments.index', [
            'appointments' => $appointments,
        ]);
    }

    public function create(Request $request): View
    {
        $doctors = (class_exists(Doctor::class) && Schema::hasTable('doctors'))
            ? Doctor::query()
                ->when(method_exists(Doctor::class, 'specialty'), fn ($q) => $q->with('specialty'))
                ->when(Schema::hasColumn('doctors', 'availability'), fn ($q) => $q->where('availability', 'Available'))
                ->where('approval_status', 'approved') // Only show approved doctors
                ->get()
            : collect();

        return view('appointments.create', [
            'doctors' => $doctors,
            'selectedDoctorId' => $request->query('doctor_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        // The patient.profile middleware ensures profile is complete
        $patient = $user->patient;
        $patientProfile = $user->patientProfile;

        if (! $patient && $patientProfile) {
            $patient = Patient::where('email', $user->email)->first();
        }

        if (! $patient) {
            return Redirect::route('patient.dashboard')
                ->with('error', 'Patient profile not found. Please complete your profile.');
        }

        $validated = $request->validate([
            'doctor_id' => ['required', 'integer'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'string', 'max:30'],
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        if (! (class_exists(Appointment::class) && Schema::hasTable('appointments'))) {
            return Redirect::route('appointments.index')->with('status', 'appointment-booked');
        }

        // Check doctor exists and is approved
        $doctor = Doctor::findOrFail($validated['doctor_id']);
        if ($doctor->approval_status !== 'approved') {
            return Redirect::back()
                ->withInput()
                ->withErrors(['doctor_id' => 'This doctor is not available for booking.']);
        }

        $conflictExists = Appointment::query()
            ->when(Schema::hasColumn('appointments', 'doctor_id'), fn ($q) => $q->where('doctor_id', $validated['doctor_id']))
            ->when(Schema::hasColumn('appointments', 'appointment_date'), fn ($q) => $q->where('appointment_date', $validated['appointment_date']))
            ->when(Schema::hasColumn('appointments', 'appointment_time'), fn ($q) => $q->where('appointment_time', $validated['appointment_time']))
            ->when(Schema::hasColumn('appointments', 'status'), fn ($q) => $q->whereNotIn('status', ['cancelled', 'rejected']))
            ->exists();

        if ($conflictExists) {
            return Redirect::back()
                ->withInput()
                ->withErrors(['appointment_time' => 'This doctor already has an appointment at that date and time.']);
        }

        $data = [];

        if (Schema::hasColumn('appointments', 'doctor_id')) {
            $data['doctor_id'] = $validated['doctor_id'];
        }

        if ($patient && Schema::hasColumn('appointments', 'patient_id')) {
            $data['patient_id'] = $patient->id;
        }

        if ($user && Schema::hasColumn('appointments', 'user_id')) {
            $data['user_id'] = $user->id;
        }

        if (Schema::hasColumn('appointments', 'appointment_date')) {
            $data['appointment_date'] = $validated['appointment_date'];
        }

        if (Schema::hasColumn('appointments', 'appointment_time')) {
            $data['appointment_time'] = $validated['appointment_time'];
        }

        if (Schema::hasColumn('appointments', 'reason')) {
            $data['reason'] = $validated['reason'] ?? null;
        } elseif (Schema::hasColumn('appointments', 'notes')) {
            $data['notes'] = $validated['reason'] ?? null;
        }

        if (Schema::hasColumn('appointments', 'status')) {
            $data['status'] = 'pending';
        }

        Appointment::forceCreate($data);

        return Redirect::route('appointments.index')->with('status', 'appointment-booked');
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $user = $request->user();

        // Ownership check
        if ($user->role === 'patient') {
            $patient = $user->patient;
            $patientProfile = $user->patientProfile;

            if (! $patient && $patientProfile) {
                $patient = Patient::where('email', $user->email)->first();
            }

            if (! $patient || $appointment->patient_id !== $patient->id) {
                abort(403, 'You can only cancel your own appointments.');
            }
        } elseif ($user->role === 'doctor') {
            $doctor = $user->doctor;
            $doctorProfile = $user->doctorProfile;

            if (! $doctor && $doctorProfile) {
                $doctor = Doctor::where('email', $user->email)->first();
            }

            if (! $doctor || $appointment->doctor_id !== $doctor->id) {
                abort(403, 'You can only cancel appointments assigned to you.');
            }
        } else {
            abort(403, 'Unauthorized.');
        }

        if (class_exists(Appointment::class) && Schema::hasTable('appointments')) {
            if (Schema::hasColumn('appointments', 'status')) {
                $appointment->forceFill(['status' => 'cancelled'])->save();
            } else {
                $appointment->delete();
            }
        }

        return Redirect::route('appointments.index')->with('status', 'appointment-cancelled');
    }

    public function doctorIndex(Request $request): View
    {
        $user = $request->user();
        $doctor = $user->doctor;
        $doctorProfile = $user->doctorProfile;

        if (! $doctor && $doctorProfile) {
            $doctor = Doctor::where('email', $user->email)->first();
        }

        if (! $doctor) {
            abort(403, 'Doctor profile not found. Please complete your profile and wait for approval.');
        }

        $query = Appointment::query()->with('patient')
            ->where('doctor_id', $doctor->id);

        $appointments = Schema::hasColumn('appointments', 'appointment_date')
            ? $query->orderBy('appointment_date')->latest('id')->get()
            : $query->latest('id')->get();

        return view('appointments.doctor-index', [
            'appointments' => $appointments,
        ]);
    }
}