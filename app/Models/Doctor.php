<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    //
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
    
    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }
}
