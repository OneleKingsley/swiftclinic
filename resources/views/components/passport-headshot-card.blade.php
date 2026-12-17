@props(['user' => null, 'title' => 'Passport Headshot'])

@php
    $targetUser = $user ?? auth()->user();
@endphp

<div class="card" style="padding: 20px;">
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div class="doctor-avatar" style="width: 56px; height: 56px; margin-bottom: 0; flex-shrink: 0;">
                @if (! empty($targetUser?->passport_photo_url))
                    <img src="{{ $targetUser->passport_photo_url }}" alt="{{ $targetUser?->name ?? 'User' }} passport headshot" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                @else
                    <span style="font-size: 1.15rem; font-weight: 700; color: var(--white);">
                        {{ collect(preg_split('/\s+/', trim($targetUser?->name ?? 'DR')))->filter()->take(2)->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))->implode('') ?: 'DR' }}
                    </span>
                @endif
            </div>
            <div>
                <h3 style="margin: 0 0 4px; font-size: 1rem; font-weight: 600; color: var(--slate-900);">{{ $title }}</h3>
                <p style="margin: 0; font-size: 0.85rem; color: var(--slate-600);">
                    Upload a clear front-facing photo (JPG, JPEG, PNG, or WEBP, up to 2 MB).
                </p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('passport.photo.update') }}"
            enctype="multipart/form-data"
            style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;"
        >
            @csrf
            <input
                type="file"
                name="passport_photo"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                required
                style="display: none;"
                id="passport-photo-input"
            >
            <label for="passport-photo-input" class="btn btn-outline btn-sm" style="cursor: pointer;">
                Choose Photo
            </label>
            <button type="submit" class="btn btn-primary btn-sm">
                Upload Photo
            </button>
        </form>
    </div>
</div>