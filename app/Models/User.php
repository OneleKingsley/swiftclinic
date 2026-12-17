<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'passport_photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getPassportPhotoUrlAttribute(): string
    {
        if (! empty($this->passport_photo) && Storage::disk('public')->exists($this->passport_photo)) {
            return asset('storage/' . ltrim($this->passport_photo, '/'));
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" fill="none">'
            . '<rect width="120" height="120" rx="60" fill="#E2E8F0"/>'
            . '<circle cx="60" cy="46" r="20" fill="#64748B"/>'
            . '<path d="M24 102c5-18 19-28 36-28s31 10 36 28" fill="#64748B"/>'
            . '</svg>';

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }

    public function doctorProfile(): HasOne
    {
        return $this->hasOne(DoctorProfile::class);
    }

    public function patientProfile(): HasOne
    {
        return $this->hasOne(PatientProfile::class);
    }

    public function doctor(): HasOne
    {
        return $this->hasOne(Doctor::class, 'email', 'email');
    }

    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class, 'email', 'email');
    }
}