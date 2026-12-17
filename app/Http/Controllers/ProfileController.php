<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information for either Doctor or Patient.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $phone = $validated['phone'] ?? null;
        $address = $validated['address'] ?? null;
        $newPath = null;

        if ($request->hasFile('avatar')) {
            $oldPath = $user->getAttribute('avatar_path');
            $newPath = $request->file('avatar')->store('avatars', 'public');

            if (is_string($oldPath) && $oldPath !== '' && $oldPath !== $newPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $userUpdates = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($validated['email'] !== $user->email) {
            $userUpdates['email_verified_at'] = null;
        }

        if (Schema::hasColumn('users', 'phone')) {
            $userUpdates['phone'] = $phone;
        } elseif (Schema::hasColumn('users', 'phone_number')) {
            $userUpdates['phone_number'] = $phone;
        }

        if (Schema::hasColumn('users', 'address')) {
            $userUpdates['address'] = $address;
        } elseif (Schema::hasColumn('users', 'street_address')) {
            $userUpdates['street_address'] = $address;
        }

        if ($newPath !== null && Schema::hasColumn('users', 'avatar_path')) {
            $userUpdates['avatar_path'] = $newPath;
        }

        if ($newPath !== null && Schema::hasColumn('users', 'passport_photo')) {
            $userUpdates['passport_photo'] = $newPath;
        }

        $user->forceFill($userUpdates)->save();

        $role = $user->role ?? null;
        $doctorProfile = $user->doctorProfile;
        $patientProfile = $user->patientProfile;
        $doctor = $user->doctor; // public doctor record (may not exist)
        $patient = $user->patient; // public patient record (may not exist)

        // Update doctor_profiles table (authenticated doctor profile)
        if (($role === 'doctor' || $doctorProfile !== null) && $doctorProfile) {
            $doctorProfileUpdates = [];
            if (Schema::hasColumn('doctor_profiles', 'phone')) {
                $doctorProfileUpdates['phone'] = $phone;
            }
            if (Schema::hasColumn('doctor_profiles', 'qualification')) {
                $doctorProfileUpdates['qualification'] = $doctorProfile->qualification; // keep existing
            }
            if (Schema::hasColumn('doctor_profiles', 'license_number')) {
                $doctorProfileUpdates['license_number'] = $doctorProfile->license_number;
            }
            if ($newPath !== null && Schema::hasColumn('doctor_profiles', 'certificate')) {
                // Don't overwrite certificate with avatar
            }
            if (! empty($doctorProfileUpdates)) {
                $doctorProfile->forceFill($doctorProfileUpdates)->save();
            }
        }

        // Update public doctors table if it has user_id and doctor exists
        if (($role === 'doctor' || $doctor !== null) && $doctor && Schema::hasTable('doctors') && Schema::hasColumn('doctors', 'user_id')) {
            $doctorUpdates = [];
            if (Schema::hasColumn('doctors', 'name')) {
                $doctorUpdates['name'] = $validated['name'];
            } elseif (Schema::hasColumn('doctors', 'full_name')) {
                $doctorUpdates['full_name'] = $validated['name'];
            }
            if (Schema::hasColumn('doctors', 'email')) {
                $doctorUpdates['email'] = $validated['email'];
            }
            if (Schema::hasColumn('doctors', 'phone')) {
                $doctorUpdates['phone'] = $phone;
            } elseif (Schema::hasColumn('doctors', 'phone_number')) {
                $doctorUpdates['phone_number'] = $phone;
            }
            if (Schema::hasColumn('doctors', 'address')) {
                $doctorUpdates['address'] = $address;
            } elseif (Schema::hasColumn('doctors', 'street_address')) {
                $doctorUpdates['street_address'] = $address;
            }
            if ($newPath !== null) {
                foreach (['avatar_path', 'passport_photo', 'photo', 'profile_photo_path'] as $col) {
                    if (Schema::hasColumn('doctors', $col)) {
                        $doctorUpdates[$col] = $newPath;
                    }
                }
            }
            if (! empty($doctorUpdates)) {
                $doctor->forceFill($doctorUpdates)->save();
            }
        }

        // Update patient_profiles table (authenticated patient profile)
        if (($role === 'patient' || $patientProfile !== null) && $patientProfile) {
            $patientProfileUpdates = [];
            if (Schema::hasColumn('patient_profiles', 'phone')) {
                $patientProfileUpdates['phone'] = $phone;
            }
            if (Schema::hasColumn('patient_profiles', 'address')) {
                $patientProfileUpdates['address'] = $address;
            }
            if (Schema::hasColumn('patient_profiles', 'date_of_birth')) {
                $patientProfileUpdates['date_of_birth'] = $patientProfile->date_of_birth;
            }
            if (Schema::hasColumn('patient_profiles', 'gender')) {
                $patientProfileUpdates['gender'] = $patientProfile->gender;
            }
            if (Schema::hasColumn('patient_profiles', 'blood_group')) {
                $patientProfileUpdates['blood_group'] = $patientProfile->blood_group;
            }
            if (Schema::hasColumn('patient_profiles', 'genotype')) {
                $patientProfileUpdates['genotype'] = $patientProfile->genotype;
            }
            if (Schema::hasColumn('patient_profiles', 'medical_history')) {
                $patientProfileUpdates['medical_history'] = $patientProfile->medical_history;
            }
            if (Schema::hasColumn('patient_profiles', 'emergency_contact')) {
                $patientProfileUpdates['emergency_contact'] = $patientProfile->emergency_contact;
            }
            if ($newPath !== null) {
                foreach (['avatar_path', 'passport_photo', 'photo', 'profile_photo_path'] as $col) {
                    if (Schema::hasColumn('patient_profiles', $col)) {
                        $patientProfileUpdates[$col] = $newPath;
                    }
                }
            }
            if (! empty($patientProfileUpdates)) {
                $patientProfile->forceFill($patientProfileUpdates)->save();
            }
        }

        // Update public patients table if it has user_id and patient exists
        if (($role === 'patient' || $patient !== null) && $patient && Schema::hasTable('patients') && Schema::hasColumn('patients', 'user_id')) {
            $patientUpdates = [];

            if (Schema::hasColumn('patients', 'name')) {
                $patientUpdates['name'] = $validated['name'];
            } elseif (Schema::hasColumn('patients', 'full_name')) {
                $patientUpdates['full_name'] = $validated['name'];
            }

            if (Schema::hasColumn('patients', 'email')) {
                $patientUpdates['email'] = $validated['email'];
            }

            if (Schema::hasColumn('patients', 'phone')) {
                $patientUpdates['phone'] = $phone;
            } elseif (Schema::hasColumn('patients', 'phone_number')) {
                $patientUpdates['phone_number'] = $phone;
            }

            if (Schema::hasColumn('patients', 'address')) {
                $patientUpdates['address'] = $address;
            } elseif (Schema::hasColumn('patients', 'street_address')) {
                $patientUpdates['street_address'] = $address;
            }

            if ($newPath !== null) {
                foreach (['avatar_path', 'passport_photo', 'photo', 'profile_photo_path'] as $col) {
                    if (Schema::hasColumn('patients', $col)) {
                        $patientUpdates[$col] = $newPath;
                    }
                }
            }

            if (! empty($patientUpdates)) {
                $patient->forceFill($patientUpdates)->save();
            }
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Display the user's profile and bio-data pass.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('profile.show', [
            'user' => $user,
            'patient' => $user && method_exists($user, 'patient') ? $user->patient : null,
            'patientProfile' => $user && method_exists($user, 'patientProfile') ? $user->patientProfile : null,
            'doctor' => $user && method_exists($user, 'doctor') ? $user->doctor : null,
            'doctorProfile' => $user && method_exists($user, 'doctorProfile') ? $user->doctorProfile : null,
        ]);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}