@extends('layouts.swiftclinic')

@section('title', 'My Appointments')

@section('content')
    <section class="section">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px;">
                <div>
                    <h1 style="margin: 0;">Appointments</h1>
                    <p style="margin: 4px 0 0; color: var(--slate-600);">View and manage scheduled clinic appointments.</p>
                </div>
                <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">Book Appointment</a>
            </div>

            @if (session('status') === 'appointment-booked')
                <div class="alert alert-success" style="margin-bottom: 16px;">
                    Appointment booked successfully.
                </div>
            @elseif (session('status') === 'appointment-cancelled')
                <div class="alert alert-success" style="margin-bottom: 16px;">
                    Appointment cancelled.
                </div>
            @endif

            @if ($appointments->isEmpty())
                <div class="card" style="padding: 24px;">
                    <p style="margin: 0; color: var(--slate-600);">No appointments found yet.</p>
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
                            @foreach ($appointments as $item)
                                @php
                                    $doc = $item->doctor ?? null;
                                    $docLabel = $doc
                                        ? (trim(($doc->first_name ?? '') . ' ' . ($doc->last_name ?? '')) ?: ($doc->name ?? 'Doctor #' . $item->doctor_id))
                                        : ('Doctor #' . ($item->doctor_id ?? '—'));
                                    $status = strtolower($item->status ?? 'pending');
                                @endphp
                                <tr>
                                    <td style="padding: 10px;">{{ $docLabel }}</td>
                                    <td style="padding: 10px;">{{ $item->appointment_date ?? '—' }}</td>
                                    <td style="padding: 10px;">{{ $item->appointment_time ?? '—' }}</td>
                                    <td style="padding: 10px;">{{ ucfirst($status) }}</td>
                                    <td style="padding: 10px;">{{ $item->reason ?? ($item->notes ?? '—') }}</td>
                                    <td style="padding: 10px; text-align: right;">
                                        @if ($status !== 'cancelled')
                                            <form method="POST" action="{{ route('appointments.cancel', $item->id) }}" style="display: inline;">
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