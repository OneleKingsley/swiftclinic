<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDoctorApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->role !== 'doctor') {
            return $next($request);
        }

        $doctorProfile = $user->doctorProfile;

        // Check if doctor profile is complete and approved
        $isComplete = $doctorProfile
            && filled($doctorProfile->specialty_id)
            && filled($doctorProfile->license_number)
            && filled($doctorProfile->qualification);

        $isApproved = $doctorProfile && $doctorProfile->approval_status === 'approved';

        if (! $isComplete) {
            return redirect()
                ->route('doctor.dashboard')
                ->with('error', 'Please complete your profile and upload required credentials before accessing appointments.');
        }

        if (! $isApproved) {
            return redirect()
                ->route('doctor.dashboard')
                ->with('error', 'Your profile is pending administrator approval. You cannot access appointments until approved.');
        }

        return $next($request);
    }
}