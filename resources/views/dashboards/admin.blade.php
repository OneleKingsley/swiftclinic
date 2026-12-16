<x-app-layout>
    <div class="w-full max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-xl font-semibold text-slate-900">Admin Dashboard</h1>
            <div class="flex items-center gap-4">
                <a href="{{ route('doctors.create') }}" class="text-sm font-medium text-teal-700 hover:underline">
                    + Add Doctor
                </a>
                <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-slate-600 hover:underline">
                    Account Settings
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="w-full rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs">
                <div class="text-sm font-medium text-slate-500">Total Users</div>
                <div class="mt-2 text-2xl font-semibold text-slate-900">{{ $totalUsers ?? 1 }}</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs">
                <div class="text-sm font-medium text-slate-500">Total Doctors</div>
                <div class="mt-2 text-2xl font-semibold text-slate-900">{{ $totalDoctors ?? 0 }}</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs">
                <div class="text-sm font-medium text-slate-500">Pending Approvals</div>
                <div class="mt-2 text-2xl font-semibold text-slate-900">{{ $pendingApprovals ?? 0 }}</div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs">
                <div class="text-sm font-medium text-slate-500">Total Patients</div>
                <div class="mt-2 text-2xl font-semibold text-slate-900">{{ $totalPatients ?? 0 }}</div>
            </div>
        </div>

        <div class="w-full bg-white border border-slate-200 rounded-xl p-6 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">All Doctors on System</h2>
                    <p class="mt-1 text-sm text-slate-500">Complete list of doctors registered in the database and their approval status.</p>
                </div>
                <a href="{{ route('doctors.index') }}" class="text-sm font-medium text-teal-700 hover:underline">
                    Public Directory
                </a>
            </div>

            @if (!empty($doctors) && count($doctors) > 0)
                <div class="mt-4 w-full overflow-x-auto">
                    <table class="w-full min-w-full divide-y divide-slate-200 text-sm text-left">
                        <thead>
                            <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <th class="py-3 pr-4">Doctor</th>
                                <th class="py-3 px-4">Specialty</th>
                                <th class="py-3 px-4">License #</th>
                                <th class="py-3 px-4">Availability</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 pl-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($doctors as $doctor)
                                @php
                                    $fullName = trim(($doctor->first_name ?? '') . ' ' . ($doctor->last_name ?? ''));
                                    $displayName = $fullName !== '' ? 'Dr. ' . $fullName : ($doctor->name ?? 'Doctor #' . $doctor->id);
                                    $specialtyName = $doctor->specialty->name ?? $doctor->specialty ?? '-';
                                    $license = $doctor->licence_number ?? $doctor->license_number ?? '-';
                                    $availability = $doctor->availability ?? '-';
                                    $approvalStatus = $doctor->approval_status ?? $doctor->status ?? 'Pending';
                                @endphp
                                <tr class="hover:bg-slate-50/60">
                                    <td class="py-3.5 pr-4 font-medium text-slate-900">
                                        <div>{{ $displayName }}</div>
                                        @if (!empty($doctor->email))
                                            <div class="text-xs text-slate-500 font-normal">{{ $doctor->email }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">{{ $specialtyName }}</td>
                                    <td class="py-3.5 px-4 text-slate-600">{{ $license }}</td>
                                    <td class="py-3.5 px-4 text-slate-600">{{ $availability }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-slate-100 text-slate-800 capitalize">
                                            {{ $approvalStatus }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 pl-4 whitespace-nowrap">
                                        <div class="inline-flex items-center gap-3">
                                            @if (\Illuminate\Support\Facades\Route::has('doctors.edit'))
                                                <a href="{{ route('doctors.edit', $doctor->id) }}" class="text-teal-700 hover:underline font-medium">
                                                    Edit
                                                </a>
                                            @endif

                                            @if (\Illuminate\Support\Facades\Route::has('admin.doctors.approval'))
                                                <form method="POST" action="{{ route('admin.doctors.approval', $doctor->id) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="approval_status" value="approved">
                                                    <button type="submit" class="text-emerald-700 hover:underline font-medium">
                                                        Approve
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="mt-4 w-full overflow-x-auto">
                    <table class="w-full min-w-full text-sm text-left">
                        <thead>
                            <tr class="text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                <th class="py-3 pr-4">Doctor</th>
                                <th class="py-3 px-4">Specialty</th>
                                <th class="py-3 px-4">License #</th>
                                <th class="py-3 px-4">Availability</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 pl-4">Actions</th>
                            </tr>
                        </thead>
                    </table>
                    <p class="py-6 text-center text-sm text-slate-500">No doctors found in the database yet.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>