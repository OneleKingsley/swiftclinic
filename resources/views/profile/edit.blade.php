@extends('layouts.swiftclinic')

@section('title', 'Account Settings')

@section('content')
    <section class="section">
        <div class="container" style="display: grid; gap: 24px; max-width: 760px;">
            <div class="form-card" style="max-width: 100%;">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="form-card" style="max-width: 100%;">
                @include('profile.partials.update-password-form')
            </div>

            <div class="form-card" style="max-width: 100%;">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </section>
@endsection
