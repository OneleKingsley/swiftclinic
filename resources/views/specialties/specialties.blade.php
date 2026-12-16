@extends('layouts.swiftclinic')

@section('title', 'Specialties')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Medical Specialties</h1>
            <p>Explore the specialized healthcare departments available at SwiftClinic for diagnosis, treatment, and preventive care.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if (count($specialties) > 0)
                <div class="grid-3">
                    @foreach ($specialties as $specialty)
                        <div class="card">
                            <div>
                                <span class="badge">{{ $specialty->doctors_count }} Specialists Available</span>
                                <h3>{{ $specialty->name }}</h3>
                                <p>{{ $specialty->description }}</p>
                            </div>
                            <a href="{{ route('doctors.index') }}" class="btn btn-outline btn-sm">View Doctors</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <h3>No Medical Specialties Available</h3>
                    <p>Our department listings are currently unavailable. Please contact the clinic for assistance.</p>
                </div>
            @endif
        </div>
    </section>
@endsection