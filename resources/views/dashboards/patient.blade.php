@extends('layouts.swiftclinic')

@section('title', 'Patient Dashboard')

@php
    $user = $user ?? auth()->user();
    $patientProfile = $patientProfile ?? ($user?->patientProfile ?? null);
    $patient = $user?->patient;
    $appointments = $appointments ?? collect();

    $patientName = $patient?->name
        ?? $patientProfile?->name
        ?? $patientProfile?->full_name
        ?? trim(($patient?->first_name ?? '') . ' ' . ($patient?->last_name ?? ''))
        ?: ($user?->name ?? 'Patient');

    $phoneNumber = $patientProfile?->phone
        ?? $patient?->phone
        ?? $user?->phone
        ?? $user?->phone_number
        ?? 'Not provided';

    $address = $patientProfile?->address
        ?? $patient?->address
        ?? $user?->address
        ?? 'Not provided';

    $dateOfBirth = $patientProfile?->date_of_birth ?? $patient?->data_of_birth ?? null;
    $gender = $patientProfile?->gender ?? $patient?->gender ?? null;
    $bloodGroup = $patientProfile?->blood_group ?? null;
    $genotype = $patientProfile?->genotype ?? null;
    $medicalHistory = $patientProfile?->medical_history ?? null;
    $emergencyContact = $patientProfile?->emergency_contact ?? null;

    $photoUrl = $user?->passport_photo_url ?? '';
@endphp

@section('content')
    <div class="page-header">
        <div class="container">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    @if (! empty($photoUrl))
                        <div class="doctor-avatar" style="margin-bottom: 0;">
                            <img src="{{ $photoUrl }}" alt="{{ $patientName }} headshot">
                        </div>
                    @endif

                    <div>
                        <h1>Welcome, {{ $patientName }}</h1>
                        <p>Manage your profile details, view scheduled appointments, and browse doctors at SwiftClinic.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success" style="margin-bottom: 24px;">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" style="margin-bottom: 24px;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid-2" style="margin-bottom: 32px;">
                <div class="card">
                    <div>
                        <span class="badge">Patient Profile</span>
                        <h3>{{ $patientName }}</h3>
                        <ul class="meta-list">
                            <li><strong>Full Name:</strong> {{ $patientName }}</li>
                            <li><strong>Email:</strong> {{ $user?->email ?? 'Not provided' }}</li>
                            <li><strong>Phone Number:</strong> {{ $phoneNumber }}</li>
                            <li><strong>Address:</strong> {{ $address }}</li>
                            @if (! empty($dateOfBirth))
                                <li><strong>Date of Birth:</strong> {{ $dateOfBirth }}</li>
                            @endif
                            @if (! empty($gender))
                                <li><strong>Gender:</strong> {{ ucfirst($gender) }}</li>
                            @endif
                            @if (! empty($bloodGroup))
                                <li><strong>Blood Group:</strong> {{ $bloodGroup }}</li>
                            @endif
                            @if (! empty($genotype))
                                <li><strong>Genotype:</strong> {{ $genotype }}</li>
                            @endif
                            @if (! empty($emergencyContact))
                                <li><strong>Emergency Contact:</strong> {{ $emergencyContact }}</li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="card">
                    <div>
                        <span class="badge">Quick Actions</span>
                        <h3>Care &amp; Appointments</h3>
                        <p>Browse specialists or check your visit history with SwiftClinic doctors.</p>
                    </div>

                    <div class="doctor-action-grid">
                        @if (\Illuminate\Support\Facades\Route::has('doctors.index'))
                            <a href="{{ route('doctors.index') }}" class="btn btn-outline btn-sm">Browse Doctors</a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('specialties.index'))
                            <a href="{{ route('specialties.index') }}" class="btn btn-outline btn-sm">View Specialties</a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('appointments.create'))
                            <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">Book Appointment</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="section-header">
                <div>
                    <h2>Your Appointments</h2>
                    <p>Upcoming and past consultations linked to your account.</p>
                </div>
            </div>

            @if ($appointments->isEmpty())
                <div class="empty-state">
                    <h3>No Appointments Yet</h3>
                    <p>You don't have any appointments scheduled yet. Browse doctors to book a consultation.</p>
                </div>
            @else
                <div class="card" style="padding: 20px; overflow-x: auto;">
                    <table class="table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="text-align: left; padding: 10px;">Doctor</th>
                                <th style="text-align: left; padding: 10px;">Date</th>
                                <th style="text-align: left; padding: 10px;">Time</th>
                                <th style="text-align: left; padding: 10px;">Status</th>
                                <th style="text-align: left; padding: 10px;">Reason</th>
                                <th style="text-align: right; padding: 10px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($appointments as $appointment)
                                @php
                                    $doctor = $appointment->doctor ?? null;
                                    $doctorName = $doctor?->name
                                        ?? trim(($doctor?->first_name ?? '') . ' ' . ($doctor?->last_name ?? ''))
                                        ?: ($doctor?->user?->name ?? 'Doctor');
                                    $status = strtolower($appointment->status ?? 'pending');
                                @endphp
                                <tr>
                                    <td style="padding: 10px;">{{ $doctorName }}</td>
                                    <td style="padding: 10px;">{{ $appointment->appointment_date ?? '—' }}</td>
                                    <td style="padding: 10px;">{{ $appointment->appointment_time ?? '—' }}</td>
                                    <td style="padding: 10px;">{{ ucfirst($status) }}</td>
                                    <td style="padding: 10px;">{{ $appointment->reason ?? ($appointment->notes ?? '—') }}</td>
                                    <td style="padding: 10px; text-align: right;">
                                        @if ($status !== 'cancelled' && $status !== 'completed')
                                            <form method="POST" action="{{ route('appointments.cancel', $appointment->id) }}" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline btn-sm">Cancel</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection