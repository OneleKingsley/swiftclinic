<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PassportHeadshotController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'passport_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $user = $request->user();

        if (! empty($user->passport_photo) && Storage::disk('public')->exists($user->passport_photo)) {
            Storage::disk('public')->delete($user->passport_photo);
        }

        $path = $validated['passport_photo']->store('headshots', 'public');

        $user->update([
            'passport_photo' => $path,
        ]);

        return back()->with('success', 'Passport headshot uploaded successfully.');
    }
}