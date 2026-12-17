<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Specialty;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $doctors = Doctor::query()->with('user');
        $specialties = Specialty::all();

        if($request->filled('search')){
            $search = $request->input('search');
            $doctors->where('first_name', 'like', '%' . $search . '%')->orWhere('last_name', 'like', '%' . $search . '%');
        }

        if($request->filled('specialty_id')){
            $doctors->where('specialty_id', $request->input('specialty_id'));
        }

        $doctors = $doctors->get();

        return view('doctors.doctors', ['doctors' => $doctors, 'specialties' => $specialties,]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         $specialties = Specialty::all();

        return view('doctors.create', ['specialties' => $specialties,]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:doctors,email',
            'phone' => 'required|string|max:11',
            'specialty_id' => 'required|exists:specialties,id',
            'licence_number' => 'required|string|unique:doctors,licence_number',
            'availability' => 'required|in:Available,Unavailable',
            'consultation_fee' => 'required|numeric|min:0'
        ]);

        $doctor = new Doctor();
        $doctor->first_name = $validated['first_name'];
        $doctor->last_name = $validated['last_name'];
        $doctor->email = $validated['email'];
        $doctor->phone = $validated['phone'];
        $doctor->specialty_id = $validated['specialty_id'];
        $doctor->licence_number = $validated['licence_number'];
        $doctor->availability = $validated['availability'];
        $doctor->consultation_fee = $validated['consultation_fee'];
        $doctor->save();

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Doctor $doctor)
    {
        //
        return redirect()->route('doctor.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Doctor $doctor)
    {
        //
        $specialties = Specialty::all();

        return view('doctors.edit', ['doctor' => $doctor, 'specialties' => $specialties,]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Doctor $doctor)
    {
        //

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:doctors,email,' . $doctor->id,
            'phone' => 'required|string|max:30',
            'specialty_id' => 'required|exists:specialties,id',
            'licence_number' => 'required|string|unique:doctors,licence_number,' . $doctor->id,
            'availability' => 'required|in:Available,Unavailable',
            'consultation_fee' => 'required|numeric|min:0',
        ]);

        $doctor->first_name = $validated['first_name'];
        $doctor->last_name = $validated['last_name'];
        $doctor->email = $validated['email'];
        $doctor->phone = $validated['phone'];
        $doctor->specialty_id = $validated['specialty_id'];
        $doctor->licence_number = $validated['licence_number'];
        $doctor->availability = $validated['availability'];
        $doctor->consultation_fee = $validated['consultation_fee'];
        $doctor->save();

        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Doctor $doctor)
    {
        //
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully!');
    }
}
