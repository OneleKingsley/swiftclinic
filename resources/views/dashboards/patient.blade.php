@extends('layouts.swiftclinic')

@section('title', 'Patient Dashboard')

@php
    $user = $user ?? auth()->user();
    $patient = $patient ?? ($user?->patient ?? null);
    $appointments = $appointments ?? collect();

    $patientName = $patient->name
        ?? trim(($patient->first_name ?? '') . ' ' . ($patient->last_name ?? ''))
        ?: ($user?->name ?? 'Patient');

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

                <div class="nav-actions">
                    @if (\Illuminate\Support\Facades\Route::has('doctors.index'))
                        <a href="{{ route('doctors.index') }}" class="btn btn-primary btn-sm">Find a Doctor</a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline btn-sm">Account Settings</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container">
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid-2" style="margin-bottom: 32px;">
                <div class="card">
                    <div>
                        <span class="badge">Patient Profile</span>
                        <h3>{{ $patientName }}</h3>
                        <ul class="meta-list">
                            <li><strong>Email:</strong> {{ $user?->email ?? 'Not provided' }}</li>
                            @if (! empty($patient?->phone ?? $user?->phone ?? null))
                                <li><strong>Phone:</strong> {{ $patient->phone ?? $user->phone }}</li>
                            @endif
                            @if (! empty($patient?->date_of_birth ?? null))
                                <li><strong>Date of Birth:</strong> {{ $patient->date_of_birth }}</li>
                            @endif
                            @if (! empty($patient?->gender ?? null))
                                <li><strong>Gender:</strong> {{ ucfirst($patient->gender) }}</li>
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
                <div class="grid-3">
                    @foreach ($appointments as $appointment)
                        @php
                            $doctor = $appointment->doctor ?? null;
                            $doctorName = $doctor?->name
                                ?? trim(($doctor?->first_name ?? '') . ' ' . ($doctor?->last_name ?? ''))
                                ?: ($doctor?->user?->name ?? 'Doctor');
                            $status = ucfirst($appointment->status ?? 'Scheduled');
                        @endphp

                        <article class="card">
                            <div>
                                <span class="badge">{{ $status }}</span>
                                <h3>{{ $doctorName }}</h3>
                                <ul class="meta-list">
                                    @if (! empty($appointment->appointment_date ?? $appointment->scheduled_at ?? null))
                                        <li><strong>Date:</strong> {{ $appointment->appointment_date ?? $appointment->scheduled_at }}</li>
                                    @endif
                                    @if (! empty($appointment->appointment_time ?? null))
                                        <li><strong>Time:</strong> {{ $appointment->appointment_time }}</li>
                                    @endif
                                    @if (! empty($appointment->reason ?? $appointment->notes ?? null))
                                        <li><strong>Notes:</strong> {{ $appointment->reason ?? $appointment->notes }}</li>
                                    @endif
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection