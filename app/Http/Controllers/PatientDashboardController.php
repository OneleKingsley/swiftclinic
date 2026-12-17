<?php

namespace App\Http\Controllers;

use App\Models\PatientProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $patientProfile = PatientProfile::firstOrCreate([
            'user_id' => $user->id,
        ]);

        return view('dashboards.patient', compact('user', 'patientProfile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $patientProfile = PatientProfile::firstOrCreate([
            'user_id' => $user->id,
        ]);

        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:30'],
            'medical_history' => ['nullable', 'string', 'max:3000'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'genotype' => ['nullable', 'string', 'max:10'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
        ]);

        $patientProfile->update($validated);

        return back()->with('status', 'Patient profile updated successfully.');
    }
}