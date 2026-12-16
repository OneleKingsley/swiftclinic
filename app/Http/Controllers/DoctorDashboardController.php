<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $doctorProfile = DoctorProfile::firstOrCreate([
            'user_id' => $user->id,
        ], [
            'approval_status' => 'pending',
        ]);

        return view('dashboards.doctor', compact('user', 'doctorProfile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $doctorProfile = DoctorProfile::firstOrCreate([
            'user_id' => $user->id,
        ], [
            'approval_status' => 'pending',
        ]);

        $validated = $request->validate([
            'specialty' => ['nullable', 'string', 'max:255'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        $doctorProfile->update($validated);

        return back()->with('status', 'Doctor profile updated successfully.');
    }
}