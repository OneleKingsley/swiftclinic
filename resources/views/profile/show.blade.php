@extends('layouts.swiftclinic')

@section('title', 'My Profile')

@php
    $user = $user ?? auth()->user();
    $patientProfile = $patientProfile ?? ($user?->patientProfile ?? null);
    $doctorProfile = $doctorProfile ?? ($user?->doctorProfile ?? null);
    $patient = $patient ?? ($user?->patient ?? null);
    $doctor = $doctor ?? ($user?->doctor ?? null);
    $roleModel = $doctorProfile ?? $patientProfile ?? null;

    $fullName = $patientProfile?->name
        ?? ($patientProfile?->full_name
            ?? ($doctorProfile?->name
                ?? ($doctorProfile?->full_name
                    ?? (trim(($user?->first_name ?? '') . ' ' . ($user?->last_name ?? ''))
                        ?: ($user?->name ?? 'SwiftClinic Member')))));

    $roleLabel = ucfirst($user?->role ?? ($doctorProfile ? 'Doctor' : ($patientProfile ? 'Patient' : 'Member')));
    $memberCode = 'SC-' . strtoupper($roleLabel === 'Doctor' ? 'DOC' : 'PAT') . '-' . str_pad((string) ($user?->id ?? 0), 5, '0', STR_PAD_LEFT);

    $phone = $user?->phone
        ?? ($user?->phone_number
            ?? ($patientProfile?->phone
                ?? ($patientProfile?->phone_number
                    ?? ($doctorProfile?->phone
                        ?? ($doctorProfile?->phone_number ?? 'Not provided')))));

    $address = $user?->address
        ?? ($user?->street_address
            ?? ($patientProfile?->address
                ?? ($patientProfile?->street_address
                    ?? ($doctorProfile?->address
                        ?? ($doctorProfile?->street_address ?? 'Not provided')))));

    $dob = $patientProfile?->date_of_birth ?? ($user?->date_of_birth ?? 'Not provided');
    $gender = ucfirst($patientProfile?->gender ?? ($user?->gender ?? 'Not provided'));
    $specialty = $doctorProfile?->specialty?->name ?? ($doctorProfile?->specialty ?? null);

    $rawPhoto = $user?->avatar_path
        ?? ($user?->profile_photo_path
            ?? ($user?->photo
                ?? ($user?->passport_photo
                    ?? ($roleModel?->avatar_path
                        ?? ($roleModel?->passport_photo
                            ?? ($roleModel?->photo
                                ?? ($roleModel?->profile_photo_path
                                    ?? ($user?->passport_photo_url ?? null))))))));

    $headshotUrl = null;
    if (is_string($rawPhoto) && trim($rawPhoto) !== '') {
        $trimmed = trim($rawPhoto);

        if (\Illuminate\Support\Str::startsWith($trimmed, ['http://', 'https://'])) {
            $headshotUrl = $trimmed;
        } else {
            $normalized = ltrim($trimmed, '/');
            if (\Illuminate\Support\Str::startsWith($normalized, 'storage/')) {
                $normalized = \Illuminate\Support\Str::after($normalized, 'storage/');
            }
            $headshotUrl = asset('storage/' . $normalized);
        }

        $version = optional($roleModel?->updated_at ?? $user?->updated_at)->timestamp;
        if ($version) {
            $separator = str_contains($headshotUrl, '?') ? '&' : '?';
            $headshotUrl .= $separator . 'v=' . $version;
        }
    }

    $initials = collect(preg_split('/\s+/', trim($fullName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'SC';
@endphp

@section('content')
    <section class="section">
        <div class="container">
            @if (session('status') === 'profile-updated')
                <div class="alert alert-success" style="margin-bottom: 18px;">
                    {{ __('Profile updated successfully.') }}
                </div>
            @endif

            <div class="profile-pass-card">
                <div class="profile-pass-banner">
                    <div>
                        <span class="hero-badge" style="margin-bottom: 8px;">SwiftClinic Digital Pass</span>
                        <h1 style="margin: 0; font-size: 1.75rem; color: var(--slate-900);">{{ $fullName }}</h1>
                        <p style="margin: 4px 0 0; color: var(--slate-600); font-size: 0.9rem;">
                            {{ $roleLabel }} Account &bull; ID: <strong>{{ $memberCode }}</strong>
                        </p>
                    </div>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">Edit Profile &amp; Photo</a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('dashboard'))
                            <a href="{{ route('dashboard') }}" class="btn btn-outline btn-sm">Back to Dashboard</a>
                        @endif
                    </div>
                </div>

                <div class="profile-pass-body">
                    <div class="profile-headshot-panel">
                        <div class="profile-headshot-frame">
                            @if (! empty($headshotUrl))
                                <img src="{{ $headshotUrl }}" alt="{{ $fullName }} uploaded headshot">
                            @else
                                <span>{{ $initials }}</span>
                            @endif
                        </div>
                        <div style="text-align: center;">
                            <div style="font-weight: 700; color: var(--slate-900);">{{ $fullName }}</div>
                            <span class="badge" style="margin-top: 6px;">{{ $roleLabel }}</span>
                        </div>
                        @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline btn-sm" style="width: 100%;">
                                Upload / Change Photo
                            </a>
                        @endif
                    </div>

                    <div class="profile-details-grid">
                        <div class="profile-info-box">
                            <span class="badge">Contact Information</span>
                            <ul class="meta-list">
                                <li><strong>Full Name:</strong> {{ $fullName }}</li>
                                <li><strong>Email Address:</strong> {{ $user?->email ?? 'Not provided' }}</li>
                                <li><strong>Phone Number:</strong> {{ $phone }}</li>
                                <li><strong>Residential Address:</strong> {{ $address }}</li>
                            </ul>
                        </div>

                        <div class="profile-info-box">
                            <span class="badge">Bio-Data</span>
                            <ul class="meta-list">
                                <li><strong>Account Role:</strong> {{ $roleLabel }}</li>
                                <li><strong>Member ID:</strong> {{ $memberCode }}</li>
                                <li><strong>Date of Birth:</strong> {{ $dob }}</li>
                                <li><strong>Gender:</strong> {{ $gender }}</li>
                                @if (! empty($specialty))
                                    <li><strong>Specialty:</strong> {{ $specialty }}</li>
                                @endif
                                <li><strong>Member Since:</strong> {{ optional($user?->created_at)->format('M d, Y') ?? 'Active' }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection