<header class="navbar">
    <div class="container navbar-inner">
        <a href="{{ url('/') }}" class="brand">
            <img src="{{ asset('images/swiftclinic_logo.png') }}" alt="SwiftClinic Logo" class="brand-logo">
        </a>

        <nav class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/doctors') }}">Doctors</a>
            <a href="{{ url('/specialties') }}">Specialties</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>

        <a href="{{ url('/doctors') }}" class="btn btn-primary btn-sm">Find a Doctor</a>
    </div>
</header>