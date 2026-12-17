<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'data_of_birth',
        'gender',
        'address',
    ];

    // patients table doesn't have user_id, so we match by email
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function patientProfile(): HasOne
    {
        return $this->hasOne(PatientProfile::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    // Accessor for passport photo via matched user
    public function getPassportPhotoUrlAttribute(): ?string
    {
        $user = $this->user;
        if ($user && !empty($user->passport_photo)) {
            return $user->passport_photo_url;
        }
        return null;
    }
}