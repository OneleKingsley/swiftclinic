@extends('layouts.swiftclinic')

@section('title', 'Doctors')

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>Our Doctors</h1>
            <p>
                Browse qualified medical specialists at SwiftClinic, review consultation fees and bios, and book appointments with confidence.
            </p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <!-- Search and Filter Form -->
            <form method="GET" action="{{ route('doctors.index') }}" style="margin-bottom: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by name..."
                        value="{{ request('search') }}"
                    >
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <select name="specialty_id" class="form-control">
                        <option value="">All Specialties</option>
                        @foreach ($specialties as $specialty)
                            <option value="{{ $specialty->id }}" {{ request('specialty_id') == $specialty->id ? 'selected' : '' }}>
                                {{ $specialty->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
                @if (request('search') || request('specialty_id'))
                    <a href="{{ route('doctors.index') }}" class="btn btn-outline">Clear</a>
                @endif
            </form>

            @if ($doctors->isEmpty())
                <div class="empty-state">
                    <h3>No Doctors Available</h3>
                    <p>No doctors are available to display right now.</p>
                </div>
            @else
                <div class="grid-3">
                    @foreach ($doctors as $doctor)
                        @php
                            $doctorName = $doctor->name
                                ?? trim(($doctor->first_name ?? '') . ' ' . ($doctor->last_name ?? ''))
                                ?: ($doctor->user?->name ?? 'Doctor');

                            $initials = collect(explode(' ', $doctorName))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                                ->implode('') ?: 'DR';

                            $specialtyName = is_object($doctor->specialty ?? null)
                                ? ($doctor->specialty->name ?? 'General Medicine')
                                : ($doctor->specialty ?? 'General Medicine');

                            $fee = $doctor->consultation_fee ?? null;
                            $license = $doctor->licence_number ?? $doctor->license_number ?? null;
                            $bio = $doctor->biography ?? $doctor->bio ?? 'Experienced clinician providing patient-centered care at SwiftClinic.';
                            $photoUrl = $doctor->user?->passport_photo_url ?? '';
                        @endphp

                        <article class="card">
                            <div>
                                <div class="doctor-avatar">
                                    @if (! empty($photoUrl))
                                        <img src="{{ $photoUrl }}" alt="{{ $doctorName }} headshot">
                                    @else
                                        {{ $initials }}
                                    @endif
                                </div>

                                <span class="badge">{{ $specialtyName }}</span>

                                <h3>{{ $doctorName }}</h3>
                                <p>{{ $bio }}</p>

                                <ul class="meta-list">
                                    @if (! is_null($fee) && $fee !== '')
                                        <li><strong>Consultation Fee:</strong> {{ $fee }}</li>
                                    @endif
                                    @if (! empty($license))
                                        <li><strong>License:</strong> {{ $license }}</li>
                                    @endif
                                </ul>
                            </div>

                            @if (\Illuminate\Support\Facades\Route::has('doctors.show'))
                                <div class="doctor-action-grid">
                                    <a href="{{ route('doctors.show', $doctor->id) }}" class="btn btn-outline btn-sm">
                                        View Doctor
                                    </a>
                                </div>
                            @elseif (\Illuminate\Support\Facades\Route::has('login'))
                                <div class="doctor-action-grid">
                                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">
                                        Book Appointment
                                    </a>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection