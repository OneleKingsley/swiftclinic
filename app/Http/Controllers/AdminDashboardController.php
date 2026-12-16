<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $hasUsersTable = class_exists(User::class) && Schema::hasTable('users');
        $hasDoctorsTable = class_exists(Doctor::class) && Schema::hasTable('doctors');

        $totalUsers = $hasUsersTable ? User::count() : 1;
        $totalPatients = $hasUsersTable && Schema::hasColumn('users', 'role')
            ? User::where('role', 'patient')->count()
            : 0;

        if ($hasDoctorsTable) {
            $query = Doctor::query();

            if (method_exists(Doctor::class, 'specialty')) {
                $query->with('specialty');
            }

            $doctors = $query->orderByDesc('created_at')->get();
            $totalDoctors = $doctors->count();

            $pendingApprovals = Schema::hasColumn('doctors', 'approval_status')
                ? Doctor::where('approval_status', 'pending')->count()
                : (Schema::hasColumn('doctors', 'status')
                    ? Doctor::where('status', 'pending')->count()
                    : 0);
        } else {
            $doctors = collect();
            $totalDoctors = 0;
            $pendingApprovals = 0;
        }

        return view('dashboards.admin', compact(
            'totalUsers',
            'totalDoctors',
            'pendingApprovals',
            'totalPatients',
            'doctors'
        ));
    }

    public function updateDoctorApproval(Request $request, $doctorProfile)
    {
        if (class_exists(Doctor::class) && Schema::hasTable('doctors')) {
            $doctor = Doctor::findOrFail($doctorProfile);

            $validated = $request->validate([
                'approval_status' => ['required', 'in:pending,approved,rejected'],
            ]);

            if (Schema::hasColumn('doctors', 'approval_status')) {
                $doctor->update(['approval_status' => $validated['approval_status']]);
            } elseif (Schema::hasColumn('doctors', 'status')) {
                $doctor->update(['status' => $validated['approval_status']]);
            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Doctor approval status updated.');
    }
}