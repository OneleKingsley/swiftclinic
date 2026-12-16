@extends('layouts.swiftclinic')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <div class="container hero-inner">
            <span class="hero-badge">Modern Outpatient Healthcare</span>
            <h1>Accessible, Fast, and Expert Healthcare For You</h1>
            <p>Connect with board-certified specialists, explore our clinical departments, and manage your medical care seamlessly with SwiftClinic.</p>
            <div class="hero-actions">
                <a href="{{ url('/doctors') }}" class="btn btn-primary">Meet Our Doctors</a>
                <a href="{{ url('/specialties') }}" class="btn btn-outline">Explore Specialties</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2>Our Core Specialties</h2>
                    <p>Comprehensive clinical care across key medical departments.</p>
                </div>
                <a href="{{ url('/specialties') }}" class="btn btn-outline btn-sm">View All Specialties</a>
            </div>

            @if (!empty($featuredSpecialties))
                <div class="grid-2">
                    @foreach ($featuredSpecialties as $specialty)
                        <div class="card">
                            <div>
                                <span class="badge">Department</span>
                                <h3>{{ $specialty['name'] }}</h3>
                                <p>{{ $specialty['description'] }}</p>
                            </div>
                            <a href="{{ url('/specialties') }}" style="color: var(--teal); font-weight: 600; font-size: 0.9rem;">Learn more &rarr;</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <h3>No Specialties Available</h3>
                    <p>Clinical departments will be listed here shortly.</p>
                </div>
            @endif
        </div>
    </section>
@endsection