@php
    $logoCandidates = [
        'images/swiftclinic_logo.png',
        'images/swiftclinic-logo.png',
        'images/logo.png',
        'images/logo.jpg',
        'images/logo.svg',
    ];
    $logoFile = collect($logoCandidates)->first(fn ($path) => file_exists(public_path($path)));
@endphp

<header class="navbar">
    <div class="container navbar-inner">
        <a href="{{ url('/') }}" class="brand">
            @if ($logoFile)
                <img src="{{ asset($logoFile) }}" alt="SwiftClinic Logo" class="brand-logo">
            @else
                <span>SwiftClinic</span>
            @endif
        </a>

        @guest
            <nav class="nav-links">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/doctors') }}">Doctors</a>
                <a href="{{ url('/specialties') }}">Specialties</a>
                <a href="{{ url('/contact') }}">Contact</a>
            </nav>

            <div class="nav-actions">
                @if (\Illuminate\Support\Facades\Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Log in</a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                @endif
            </div>
        @else
            @php
                $authUser = auth()->user();
                // Use doctorProfile/patientProfile (authenticated profiles) not doctor/patient (public directory)
                $roleModel = $authUser?->doctorProfile ?? ($authUser?->patientProfile ?? null);
                $displayName = $authUser?->name ?? ($roleModel?->name ?? ($roleModel?->full_name ?? 'Member'));
                $roleLabel = ucfirst($authUser?->role ?? ($authUser?->doctorProfile ? 'Doctor' : ($authUser?->patientProfile ? 'Patient' : 'Account')));

                $rawAvatar = $authUser?->avatar_path
                    ?? ($roleModel?->avatar_path
                        ?? $roleModel?->passport_photo
                        ?? $roleModel?->photo
                        ?? $roleModel?->profile_photo_path
                        ?? ($authUser?->passport_photo_url ?? null));

                $avatarUrl = null;
                if (! empty($rawAvatar)) {
                    $avatarUrl = (\Illuminate\Support\Str::startsWith($rawAvatar, ['http://', 'https://', '/']))
                        ? $rawAvatar
                        : \Illuminate\Support\Facades\Storage::url($rawAvatar);
                }

                $profileViewUrl = \Illuminate\Support\Facades\Route::has('profile.show')
                    ? route('profile.show')
                    : (\Illuminate\Support\Facades\Route::has('profile.edit') ? route('profile.edit') : url('/profile'));
                $settingsUrl = \Illuminate\Support\Facades\Route::has('profile.edit')
                    ? route('profile.edit')
                    : url('/profile');
                $initials = collect(preg_split('/\s+/', trim($displayName)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                    ->implode('') ?: 'SC';
            @endphp

            <div class="nav-actions">
                <a href="{{ $profileViewUrl }}" class="passport-chip" title="View User Profile & Bio-Data">
                    <span class="passport-avatar">
                        @if (! empty($avatarUrl))
                            <img src="{{ $avatarUrl }}" alt="{{ $displayName }} headshot">
                        @else
                            {{ $initials }}
                        @endif
                    </span>
                    <span class="passport-meta">
                        <span class="passport-name">{{ $displayName }}</span>
                        <span class="passport-role">{{ $roleLabel }} Pass</span>
                    </span>
                </a>

                <a href="{{ $settingsUrl }}" class="icon-gear-btn" title="Account Settings" aria-label="Account Settings">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                </a>

                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Log out</button>
                    </form>
                @endif
            </div>
        @endguest
    </div>
</header>