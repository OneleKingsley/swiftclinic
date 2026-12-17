@extends('layouts.swiftclinic')

@section('title', 'Book an Appointment')

@section('content')
    <section class="section">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px;">
                <div>
                    <h1 style="margin: 0;">Book an Appointment</h1>
                    <p style="margin: 4px 0 0; color: var(--slate-600);">Choose a doctor, preferred date, and time slot.</p>
                </div>
                <a href="{{ route('appointments.index') }}" class="btn btn-outline btn-sm">My Appointments</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 16px;">
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('appointments.store') }}" class="card" style="padding: 24px; display: grid; gap: 16px;">
                @csrf

                <div>
                    <label for="doctor_id">Doctor</label>
                    <select id="doctor_id" name="doctor_id" class="form-control" required>
                        <option value="">Select a doctor</option>
                        @foreach ($doctors as $doc)
                            @php
                                $docName = trim(($doc->first_name ?? '') . ' ' . ($doc->last_name ?? '')) ?: ($doc->name ?? 'Doctor #' . $doc->id);
                                $specName = $doc->specialty?->name ?? (is_string($doc->specialty ?? null) ? $doc->specialty : null);
                                $currentDocId = old('doctor_id', $selectedDoctorId ?? '');
                            @endphp
                            <option value="{{ $doc->id }}" @selected((string) $currentDocId === (string) $doc->id)>
                                {{ $docName }}{{ $specName ? ' — ' . $specName : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="appointment_date">Appointment Date</label>
                    <input
                        id="appointment_date"
                        name="appointment_date"
                        type="date"
                        class="form-control"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('appointment_date') }}"
                        required
                    >
                </div>

                <div>
                    <label for="appointment_time">Preferred Time</label>
                    <select id="appointment_time" name="appointment_time" class="form-control" required>
                        @php $chosenTime = old('appointment_time'); @endphp
                        <option value="">Select time slot</option>
                        @foreach (['09:00 AM', '10:00 AM', '11:00 AM', '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM'] as $slot)
                            <option value="{{ $slot }}" @selected($chosenTime === $slot)>{{ $slot }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="reason">Reason for Visit (Optional)</label>
                    <textarea id="reason" name="reason" rows="3" class="form-control">{{ old('reason') }}</textarea>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-primary">Confirm Booking</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </section>
@endsection