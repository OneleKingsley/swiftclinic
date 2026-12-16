<x-app-layout>
    <div class="w-full max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="w-full flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-xl font-semibold text-slate-900">Doctor Dashboard</h1>
            <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-teal-700 hover:underline">
                Account Settings
            </a>
        </div>

        @if (session('success'))
            <div class="w-full rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="w-full rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="w-full bg-white border border-slate-200 rounded-xl p-6 shadow-xs flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <img
                    src="{{ auth()->user()?->passport_photo_url }}"
                    alt="{{ $doctor->name ?? auth()->user()->name ?? 'Doctor' }} headshot"
                    class="h-14 w-14 rounded-full object-cover border border-slate-200 bg-slate-100 shrink-0"
                >
                <div>
                    <h2 class="text-base font-semibold text-slate-900">
                        Welcome, {{ $doctor->name ?? auth()->user()->name ?? 'Doctor' }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Your account approval status determines visibility and clinical access.
                    </p>
                </div>
            </div>
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-medium bg-slate-100 text-slate-800 capitalize">
                Status: {{ $doctor->approval_status ?? $doctor->status ?? 'Pending' }}
            </span>
        </div>

        <x-passport-headshot-card :user="auth()->user()" title="Doctor Passport Headshot" />

        <div class="w-full bg-white border border-slate-200 rounded-xl p-6 shadow-xs">
            <div class="mb-6">
                <h2 class="text-base font-semibold text-slate-900">Doctor Profile Details</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Keep your specialty, licensing, and consultation information up to date.
                </p>
            </div>

            <form
                method="POST"
                action="{{ \Illuminate\Support\Facades\Route::has('doctor.profile.update') ? route('doctor.profile.update') : (\Illuminate\Support\Facades\Route::has('doctors.update') && !empty($doctor?->id) ? route('doctors.update', $doctor->id) : '#') }}"
                class="space-y-5"
            >
                @csrf
                @if (\Illuminate\Support\Facades\Route::has('doctors.update') && !empty($doctor?->id) && ! \Illuminate\Support\Facades\Route::has('doctor.profile.update'))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="specialty" class="block text-sm font-medium text-slate-700">
                            Specialty
                        </label>
                        <input
                            id="specialty"
                            name="specialty"
                            type="text"
                            value="{{ old('specialty', is_object($doctor->specialty ?? null) ? ($doctor->specialty->name ?? '') : ($doctor->specialty ?? '')) }}"
                            class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:border-teal-600 focus:ring-teal-600 text-sm"
                        >
                    </div>

                    <div>
                        <label for="license_number" class="block text-sm font-medium text-slate-700">
                            License Number
                        </label>
                        <input
                            id="license_number"
                            name="license_number"
                            type="text"
                            value="{{ old('license_number', $doctor->licence_number ?? $doctor->license_number ?? '') }}"
                            class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:border-teal-600 focus:ring-teal-600 text-sm"
                        >
                    </div>

                    <div>
                        <label for="consultation_fee" class="block text-sm font-medium text-slate-700">
                            Consultation Fee
                        </label>
                        <input
                            id="consultation_fee"
                            name="consultation_fee"
                            type="text"
                            value="{{ old('consultation_fee', $doctor->consultation_fee ?? '') }}"
                            class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:border-teal-600 focus:ring-teal-600 text-sm"
                        >
                    </div>

                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-slate-700">
                            Phone Number
                        </label>
                        <input
                            id="phone_number"
                            name="phone_number"
                            type="text"
                            value="{{ old('phone_number', $doctor->phone_number ?? $doctor->phone ?? '') }}"
                            class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:border-teal-600 focus:ring-teal-600 text-sm"
                        >
                    </div>
                </div>

                <div>
                    <label for="biography" class="block text-sm font-medium text-slate-700">
                        Biography
                    </label>
                    <textarea
                        id="biography"
                        name="biography"
                        rows="5"
                        class="mt-1.5 block w-full rounded-lg border-slate-300 shadow-xs focus:border-teal-600 focus:ring-teal-600 text-sm"
                    >{{ old('biography', $doctor->biography ?? $doctor->bio ?? '') }}</textarea>
                </div>

                <div class="pt-2 flex flex-wrap items-center justify-between gap-4">
                    <span class="text-xs text-slate-500">
                        Changes are saved directly to your doctor profile.
                    </span>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-5 py-2.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2"
                    >
                        Save Doctor Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>