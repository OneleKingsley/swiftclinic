<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePatientProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->role !== 'patient') {
            return $next($request);
        }

        $patientProfile = $user->patientProfile;

        // Check if patient profile is complete with required fields
        $isComplete = $patientProfile
            && filled($patientProfile->phone)
            && filled($patientProfile->date_of_birth)
            && filled($patientProfile->gender)
            && filled($patientProfile->address)
            && filled($patientProfile->blood_group)
            && filled($patientProfile->genotype);

        if (! $isComplete) {
            return redirect()
                ->route('patient.dashboard')
                ->with('error', 'Please complete your profile before booking an appointment.');
        }

        return $next($request);
    }
}