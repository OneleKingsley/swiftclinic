@extends('layouts.swiftclinic')

@section('title', 'Edit Doctor')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Edit Doctor</h1>
            <p>Update details for Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="form-card">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('doctors.update', $doctor) }}" method="POST" class="doctor-form">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $doctor->first_name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $doctor->last_name) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $doctor->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $doctor->phone) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="specialty_id">Specialty</label>
                        <select id="specialty_id" name="specialty_id" required>
                            @foreach ($specialties as $specialty)
                                <option value="{{ $specialty->id }}" {{ old('specialty_id', $doctor->specialty_id) == $specialty->id ? 'selected' : '' }}>
                                    {{ $specialty->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="licence_number">Licence Number</label>
                        <input type="text" id="licence_number" name="licence_number" value="{{ old('licence_number', $doctor->licence_number) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="availability">Availability</label>
                        <select id="availability" name="availability" required>
                            <option value="Available" {{ old('availability', $doctor->availability) == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Unavailable" {{ old('availability', $doctor->availability) == 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="consultation_fee">Consultation Fee (₦)</label>
                        <input
                            type="number"
                            id="consultation_fee"
                            name="consultation_fee"
                            class="form-control"
                            step="0.01"
                            min="0"
                            placeholder="e.g. 15000.00"
                            value="{{ old('consultation_fee', $doctor->consultation_fee ?? '') }}"
                        >
                        @error('consultation_fee')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Doctor</button>
                        <a href="{{ route('doctors.index') }}" class="btn btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection