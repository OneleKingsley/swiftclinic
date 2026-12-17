<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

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
            'specialty_id' => ['nullable', 'integer', 'exists:specialties,id'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
            'phone' => ['nullable', 'string', 'max:30'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'years_of_experience' => ['nullable', 'integer', 'min:0', 'max:100'],
            'biography' => ['nullable', 'string', 'max:2000'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        // Handle certificate upload
        if ($request->hasFile('certificate')) {
            // Delete old certificate if exists
            if ($doctorProfile->certificate && Storage::disk('public')->exists($doctorProfile->certificate)) {
                Storage::disk('public')->delete($doctorProfile->certificate);
            }

            $certificatePath = $request->file('certificate')->store('certificates', 'public');
            $validated['certificate'] = $certificatePath;
        }

        $doctorProfile->update($validated);

        return back()->with('status', 'Doctor profile updated successfully.');
    }
}