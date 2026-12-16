<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Doctor Dashboard') }}
            </h2>
            <a href="{{ route('profile.edit') }}" class="text-sm text-indigo-600 hover:text-indigo-900 underline">
                {{ __('Account Settings') }}
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-md text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Approval Status Banner -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">
                            {{ __('Welcome, :name', ['name' => $user->name]) }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ __('Your account approval status determines visibility and clinical access.') }}
                        </p>
                    </div>

                    @php
                        $status = $doctorProfile->approval_status ?? 'pending';
                        $badgeClasses = match ($status) {
                            'approved' => 'bg-green-100 text-green-800',
                            'rejected' => 'bg-red-100 text-red-800',
                            default => 'bg-amber-100 text-amber-800',
                        };
                    @endphp

                    <span class="px-3 py-1.5 text-xs font-semibold rounded-full {{ $badgeClasses }}">
                        {{ __('Status: :status', ['status' => ucfirst($status)]) }}
                    </span>
                </div>
            </div>

            <!-- Doctor Profile Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Doctor Profile Details') }}</h3>
                <p class="mt-1 text-sm text-gray-500">{{ __('Keep your specialty, licensing, and consultation information up to date.') }}</p>

                <form method="POST" action="{{ route('doctor.profile.update') }}" class="mt-6 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="specialty" :value="__('Specialty')" />
                            <x-text-input id="specialty" name="specialty" type="text" class="mt-1 block w-full"
                                :value="old('specialty', $doctorProfile->specialty)" />
                            <x-input-error :messages="$errors->get('specialty')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="license_number" :value="__('License Number')" />
                            <x-text-input id="license_number" name="license_number" type="text" class="mt-1 block w-full"
                                :value="old('license_number', $doctorProfile->license_number)" />
                            <x-input-error :messages="$errors->get('license_number')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="consultation_fee" :value="__('Consultation Fee')" />
                            <x-text-input id="consultation_fee" name="consultation_fee" type="number" step="0.01" min="0" class="mt-1 block w-full"
                                :value="old('consultation_fee', $doctorProfile->consultation_fee)" />
                            <x-input-error :messages="$errors->get('consultation_fee')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="phone" :value="__('Phone Number')" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
                                :value="old('phone', $doctorProfile->phone)" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="bio" :value="__('Biography')" />
                        <textarea id="bio" name="bio" rows="4"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('bio', $doctorProfile->bio) }}</textarea>
                        <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>
                            {{ __('Save Doctor Profile') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>