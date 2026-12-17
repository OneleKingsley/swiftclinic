@extends('layouts.swiftclinic')

@section('title', 'Doctor Dashboard')

@php
    $doctor = $doctorProfile ?? null;
    $user = $user ?? auth()->user();
    $doctorName = $doctor?->name
        ?? trim(($doctor?->first_name ?? '') . ' ' . ($doctor?->last_name ?? ''))
        ?: ($user?->name ?? 'Doctor');
@endphp

@section('content')
    <div class="page-header">
        <div class="container">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    @if (! empty($user?->passport_photo_url))
                        <div class="doctor-avatar" style="margin-bottom: 0;">
                            <img src="{{ $user->passport_photo_url }}" alt="{{ $doctorName }} headshot">
                        </div>
                    @endif

                    <div>
                        <h1>Welcome, Dr. {{ $doctorName }}</h1>
                        <p>Manage your professional profile, credentials, and view appointments.</p>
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

            @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 24px;">
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Approval Status Card -->
            <div class="card" style="margin-bottom: 24px;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        @if (! empty($user?->passport_photo_url))
                            <div class="doctor-avatar" style="margin-bottom: 0;">
                                <img src="{{ $user->passport_photo_url }}" alt="{{ $doctorName }} headshot">
                            </div>
                        @endif
                        <div>
                            <h3 style="margin: 0 0 4px;">Profile Status</h3>
                            <p style="margin: 0; color: var(--slate-600);">
                                Your account approval status determines visibility and clinical access.
                            </p>
                        </div>
                    </div>
                    <span class="badge" style="font-size: 0.85rem; padding: 8px 16px; text-transform: capitalize;">
                        {{ $doctor->approval_status ?? 'Pending' }}
                    </span>
                </div>
            </div>

            <!-- Profile Form -->
            <div class="card">
                <div style="margin-bottom: 24px;">
                    <span class="badge">Professional Details</span>
                    <h3 style="margin: 12px 0 4px;">Doctor Profile Details</h3>
                    <p style="margin: 0; color: var(--slate-600);">
                        Keep your specialty, licensing, and consultation information up to date.
                    </p>
                </div>

                <form method="POST" action="{{ route('doctor.profile.update') }}" enctype="multipart/form-data" style="display: grid; gap: 20px;">
                    @csrf
                    @method('PATCH')

                    <div class="grid-2" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                        <div>
                            <label for="specialty_id" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; color: var(--slate-700);">Specialty</label>
                            <select id="specialty_id" name="specialty_id" class="form-control">
                                <option value="">Select Specialty</option>
                                @foreach (\App\Models\Specialty::orderBy('name')->get() as $specialty)
                                    <option value="{{ $specialty->id }}" {{ old('specialty_id', $doctor->specialty_id ?? '') == $specialty->id ? 'selected' : '' }}>
                                        {{ $specialty->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('specialty_id')
                                <p class="text-danger" style="font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="license_number" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; color: var(--slate-700);">License Number</label>
                            <input id="license_number" name="license_number" type="text" class="form-control" value="{{ old('license_number', $doctor->license_number ?? '') }}" maxlength="100">
                            @error('license_number')
                                <p class="text-danger" style="font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="consultation_fee" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; color: var(--slate-700);">Consultation Fee</label>
                            <input id="consultation_fee" name="consultation_fee" type="number" step="0.01" min="0" class="form-control" value="{{ old('consultation_fee', $doctor->consultation_fee ?? '') }}">
                            @error('consultation_fee')
                                <p class="text-danger" style="font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; color: var(--slate-700);">Phone Number</label>
                            <input id="phone" name="phone" type="text" class="form-control" value="{{ old('phone', $doctor->phone ?? '') }}" maxlength="30">
                            @error('phone')
                                <p class="text-danger" style="font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="qualification" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; color: var(--slate-700);">Qualification</label>
                            <input id="qualification" name="qualification" type="text" class="form-control" value="{{ old('qualification', $doctor->qualification ?? '') }}" maxlength="255" placeholder="e.g., MBBS, MD, FRCS">
                            @error('qualification')
                                <p class="text-danger" style="font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="years_of_experience" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; color: var(--slate-700);">Years of Experience</label>
                            <input id="years_of_experience" name="years_of_experience" type="number" min="0" max="100" class="form-control" value="{{ old('years_of_experience', $doctor->years_of_experience ?? '') }}">
                            @error('years_of_experience')
                                <p class="text-danger" style="font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="biography" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; color: var(--slate-700);">Biography</label>
                        <textarea id="biography" name="biography" rows="5" class="form-control">{{ old('biography', $doctor->biography ?? '') }}</textarea>
                        @error('biography')
                            <p class="text-danger" style="font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="certificate" style="display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 6px; color: var(--slate-700);">
                            Medical Certificate / Credentials <span style="font-weight: 400; color: var(--slate-500);">(PDF, JPG, PNG - max 5MB)</span>
                        </label>
                        <input id="certificate" name="certificate" type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                        @if ($doctor->certificate)
                            <p style="font-size: 0.8rem; color: var(--slate-500); margin-top: 6px;">
                                Current: <a href="{{ Storage::url($doctor->certificate) }}" target="_blank" style="color: var(--teal);">View Certificate</a>
                            </p>
                        @endif
                        @error('certificate')
                            <p class="text-danger" style="font-size: 0.8rem; margin-top: 4px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="display: flex; gap: 12px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid var(--slate-100);">
                        <span style="font-size: 0.85rem; color: var(--slate-500); align-self: center;">
                            Changes are saved to your doctor profile. Uploading a new certificate replaces the existing one.
                        </span>
                        <button type="submit" class="btn btn-primary">Save Doctor Profile</button>
                    </div>
                </form>
            </div>

            <!-- Quick Actions -->
            <div class="card" style="margin-top: 24px;">
                <div style="margin-bottom: 16px;">
                    <span class="badge">Quick Actions</span>
                    <h3 style="margin: 12px 0 4px;">Appointments</h3>
                </div>
                <div class="doctor-action-grid">
                    @if (\Illuminate\Support\Facades\Route::has('doctor.appointments.index'))
                        <a href="{{ route('doctor.appointments.index') }}" class="btn btn-primary">View My Appointments</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline">Account Settings</a>
                </div>
            </div>
        </div>
    </section>
@endsection