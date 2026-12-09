@extends('layouts.app')

@section('title', 'Doctors')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Our Medical Specialists</h1>
            <p>Browse our experienced physicians, view their specialties, and check their weekly consultation hours.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">

            <div class="page-actions">
                <a href="{{ route('doctors.create') }}" class="btn btn-primary btn-sm">Add Doctor</a>
            </div>
            <br>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <br>

            {{-- PUT THE SEARCH + SPECIALTY FILTER FORM HERE --}}
            <form action="{{ route('doctors.index') }}" method="GET" style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search doctor name..."
                    style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px;"
                >

                <select name="specialty_id" style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
                    <option value="">All Specialties</option>
                    @foreach ($specialties as $specialty)
                        <option value="{{ $specialty->id }}" {{ request('specialty_id') == $specialty->id ? 'selected' : '' }}>
                            {{ $specialty->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary btn-sm">Search</button>
                <a href="{{ route('doctors.index') }}" class="btn btn-outline btn-sm">Reset</a>
            </form>

            @if (count($doctors) > 0)
                <div class="grid-3">
                    @foreach ($doctors as $doctor)
                        <div class="card">
                            <div>
                                <div class="doctor-avatar">
                                    {{ strtoupper($doctor->first_name[0] . $doctor->last_name[0]) }}
                                </div>
                                <span class="badge">{{ $doctor->specialty->name }}</span>
                                <h3>Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</h3>
                                <ul class="meta-list">
                                    <li><strong>Licence Number:</strong> {{ $doctor->licence_number }}</li>
                                    <li><strong>Availability:</strong> {{ $doctor->availability }}</li>
                                    <li><strong>Consultation Fee:</strong>
                                        {{ $doctor->consultation_fee !== null ? '₦' . number_format($doctor->consultation_fee, 2) : 'Not set' }}
                                    </li>
                                </ul>
                            </div>

                            <div class="doctor-action-grid">
                                <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-outline btn-sm doc-edit-btn">Edit</a>

                                <form action="{{ route('doctors.destroy', $doctor) }}" method="POST" class="doc-delete-form" onsubmit="return confirm('Are you sure you want to delete this doctor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm doc-delete-btn">Delete</button>
                                </form>

                                <a href="{{ route('contact') }}" class="btn btn-primary btn-sm doc-book-btn">Inquire / Book</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <h3>No Doctors Found</h3>
                    <p>No doctors matched your current search or specialty filter. Try clearing your filter or check back later.</p>
                </div>
            @endif
        </div>
    </section>
@endsection