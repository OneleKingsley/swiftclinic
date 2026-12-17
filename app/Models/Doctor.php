<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Doctor extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'specialty_id',
        'licence_number',
        'availability',
        'consultation_fee',
    ];

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }

    // doctors table doesn't have user_id, so we match by email
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function doctorProfile(): HasOne
    {
        return $this->hasOne(DoctorProfile::class);
    }

    // Accessor for passport photo via matched user
    public function getPassportPhotoUrlAttribute(): ?string
    {
        $user = $this->user;
        if ($user && !empty($user->passport_photo) && Storage::disk('public')->exists($user->passport_photo)) {
            return asset('storage/' . ltrim($user->passport_photo, '/'));
        }
        return null;
    }
}