<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your profile picture, contact details, and email address.") }}
        </p>
    </header>

    @php
        $roleModel = $user?->doctorProfile ?? ($user?->patientProfile ?? null);
        $rawPhoto = $user?->avatar_path
            ?? ($roleModel?->avatar_path
                ?? $roleModel?->passport_photo
                ?? $roleModel?->photo
                ?? $roleModel?->profile_photo_path
                ?? ($user?->passport_photo_url ?? null));

        $currentPhoto = null;
        if (! empty($rawPhoto)) {
            $currentPhoto = (\Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://', '/']))
                ? $rawPhoto
                : \Illuminate\Support\Facades\Storage::url($rawPhoto);
        }

        $userInitials = collect(preg_split('/\s+/', trim($user?->name ?? 'SC')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'SC';

        $defaultPhone = $user?->phone
            ?? ($user?->phone_number
                ?? ($user?->patientProfile?->phone
                    ?? ($user?->patientProfile?->phone_number
                        ?? ($user?->doctorProfile?->phone
                            ?? ($user?->doctorProfile?->phone_number ?? '')))));

        $defaultAddress = $user?->address
            ?? ($user?->street_address
                ?? ($user?->patientProfile?->address
                    ?? ($user?->patientProfile?->street_address
                        ?? ($user?->doctorProfile?->address ?? ''))));
    @endphp

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success" style="margin-top: 16px;">
            {{ __('Profile updated successfully.') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" style="margin-top: 16px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="avatar">{{ __('Profile Picture') }}</label>
            <div class="profile-photo-row">
                <div id="avatar-preview-box" class="profile-photo-preview">
                    @if (! empty($currentPhoto))
                        <img src="{{ $currentPhoto }}" alt="{{ $user->name }} profile picture">
                    @else
                        <span>{{ $userInitials }}</span>
                    @endif
                </div>
                <div style="flex: 1; min-width: 220px;">
                    <input id="avatar" name="avatar" type="file" accept="image/*">
                    <p style="font-size: 0.8rem; color: var(--slate-500); margin-top: 6px;">
                        Preview appears immediately before saving; updates both your profile and top navigation pass.
                    </p>
                </div>
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input
                id="phone"
                name="phone"
                type="text"
                :value="old('phone', $defaultPhone)"
                autocomplete="tel"
            />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input
                id="address"
                name="address"
                type="text"
                :value="old('address', $defaultAddress)"
                autocomplete="street-address"
            />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ __('Update Profile') }}</button>

            @if (\Illuminate\Support\Facades\Route::has('profile.show'))
                <a href="{{ route('profile.show') }}" class="btn btn-outline">{{ __('View Profile') }}</a>
            @endif
        </div>
    </form>

    <script>
        (function () {
            const input = document.getElementById('avatar');
            const previewBox = document.getElementById('avatar-preview-box');
            if (!input || !previewBox) return;

            let activeUrl = null;

            input.addEventListener('change', function () {
                const file = input.files && input.files[0];
                if (!file) return;

                if (activeUrl) {
                    URL.revokeObjectURL(activeUrl);
                }

                activeUrl = URL.createObjectURL(file);
                let img = previewBox.querySelector('img');

                if (!img) {
                    previewBox.innerHTML = '';
                    img = document.createElement('img');
                    img.alt = 'Selected profile photo preview';
                    previewBox.appendChild(img);
                }

                img.src = activeUrl;
            });
        })();
    </script>
</section>