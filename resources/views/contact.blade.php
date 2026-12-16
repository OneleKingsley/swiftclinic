@extends('layouts.swiftclinic')

@section('title', 'Contact')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Contact SwiftClinic</h1>
            <p>Have a question about our doctors, departments, or clinic hours? Reach out to our patient support team.</p>
        </div>
    </section>

    <section class="section">
        <div class="container contact-grid">
            <div class="card">
                <div>
                    <span class="badge">Clinic Information</span>
                    <h3>Visit or Call Us</h3>
                    <p>Our outpatient reception desk is open six days a week to assist with inquiries and patient guidance.</p>
                    <ul class="meta-list">
                        <li><strong>Address:</strong> 24 Admiralty Way, Lekki Phase 1, Lagos</li>
                        <li><strong>Phone:</strong> +234 (0) 800 794 3825</li>
                        <li><strong>Email:</strong> care@swiftclinic.ng</li>
                        <li><strong>Hours:</strong> Mon – Sat: 8:00 AM – 6:00 PM</li>
                    </ul>
                </div>
                <a href="{{ route('doctors.index') }}" class="btn btn-outline btn-sm">Browse Doctors</a>
            </div>

            <div class="card">
                <h3>Send Us a Message</h3>
                <p>Fill out the form below and our front-desk coordinator will respond shortly.</p>
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Thank you! Your inquiry has been received.');">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" class="form-control" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" class="form-control" placeholder="you@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" rows="4" class="form-control" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </section>
@endsection