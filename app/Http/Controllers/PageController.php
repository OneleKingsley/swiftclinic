<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
   public function display_homepage()
   {
    $featuredSpecialties = [
        ['name' => 'Cardiology', 'description' => 'Comprehensive heart health diagnostics, ECG monitoring, and preventive cardiac care.'],
        ['name' => 'Paediatrics', 'description' => 'Dedicated medical care, immunizations, and developmental checkups for infants and children.'],
        ['name' => 'Dermatology', 'description' => 'Expert treatment for skin conditions, allergies, and clinical dermatological procedures.'],
        ['name' => 'General Medicine', 'description' => 'Primary healthcare consultations, routine wellness screenings, and chronic illness management.'],
    ];

    return view('home', ['featuredSpecialties' => $featuredSpecialties]);
   }

   public function display_contactpage()
   {
    return view('contact');
   }
}
