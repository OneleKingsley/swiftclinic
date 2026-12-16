<header class="navbar">
    <div class="container navbar-inner">
        <a href="{{ url('/') }}" class="brand">
            @if (file_exists(public_path('images/swiftclinic_logo.png')))
                <img src="{{ asset('images/swiftclinic_logo.png') }}" alt="SwiftClinic Logo" class="brand-logo">
            @else
                <span>SwiftClinic</span>
            @endif
        </a>

        <nav class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/doctors') }}">Doctors</a>
            <a href="{{ url('/specialties') }}">Specialties</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>

        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline btn-sm">Dashboard</a>
                <a href="{{ url('/doctors') }}" class="btn btn-primary btn-sm">Find a Doctor</a>
            @else
                @if (\Illuminate\Support\Facades\Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Log in</a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register as Patient</a>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('doctors.apply'))
                    <a href="{{ route('doctors.apply') }}" class="btn btn-outline btn-sm">Apply as Specialist</a>
                @elseif (\Illuminate\Support\Facades\Route::has('doctors.register'))
                    <a href="{{ route('doctors.register') }}" class="btn btn-outline btn-sm">Apply as Specialist</a>
                @elseif (\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register', ['role' => 'doctor']) }}" class="btn btn-outline btn-sm">Apply as Specialist</a>
                @endif
            @endauth
        </div>
    </div>
</header>