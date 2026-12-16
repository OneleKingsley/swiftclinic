<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Patient Dashboard') }}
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

            <!-- Welcome Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900">
                    {{ __('Welcome, :name', ['name' => $user->name]) }}
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Manage your personal contact information and health profile details.') }}
                </p>
            </div>

            <!-- Patient Profile Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Patient Profile Details') }}</h3>
                <p class="mt-1 text-sm text-gray-500">{{ __('Keep your contact details and medical summary accurate.') }}</p>

                <form method="POST" action="{{ route('patient.profile.update') }}" class="mt-6 space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="phone" :value="__('Phone Number')" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
                                :value="old('phone', $patientProfile->phone)" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="date_of_birth" :value="__('Date of Birth')" />
                            <x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full"
                                :value="old('date_of_birth', optional($patientProfile->date_of_birth)->format('Y-m-d') ?? $patientProfile->date_of_birth)" />
                            <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="gender" :value="__('Gender')" />
                            <select id="gender" name="gender"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                @php $currentGender = old('gender', $patientProfile->gender); @endphp
                                <option value="" @selected($currentGender === null || $currentGender === '')>{{ __('Select gender') }}</option>
                                <option value="female" @selected($currentGender === 'female')>{{ __('Female') }}</option>
                                <option value="male" @selected($currentGender === 'male')>{{ __('Male') }}</option>
                                <option value="other" @selected($currentGender === 'other')>{{ __('Other') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="address" :value="__('Address')" />
                            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full"
                                :value="old('address', $patientProfile->address)" />
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="medical_history" :value="__('Medical History')" />
                        <textarea id="medical_history" name="medical_history" rows="4"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('medical_history', $patientProfile->medical_history) }}</textarea>
                        <x-input-error :messages="$errors->get('medical_history')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>
                            {{ __('Save Patient Profile') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>