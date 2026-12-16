@props(['user' => null, 'title' => 'Passport Headshot'])

@php
    $targetUser = $user ?? auth()->user();
@endphp

<div class="w-full bg-white border border-slate-200 rounded-xl p-6 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <img
                src="{{ $targetUser?->passport_photo_url }}"
                alt="{{ $targetUser?->name ?? 'User' }} passport headshot"
                class="h-20 w-20 rounded-full object-cover border border-slate-200 bg-slate-100 shrink-0"
            >
            <div>
                <h3 class="text-base font-semibold text-slate-900">{{ $title }}</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Upload a clear front-facing photo (JPG, JPEG, PNG, or WEBP, up to 2 MB).
                </p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('passport.photo.update') }}"
            enctype="multipart/form-data"
            class="flex flex-col sm:flex-row sm:items-center gap-3"
        >
            @csrf
            <input
                type="file"
                name="passport_photo"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                required
                class="block w-full sm:w-auto text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-slate-800 hover:file:bg-slate-200"
            >
            <button
                type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-slate-800 whitespace-nowrap"
            >
                Upload Photo
            </button>
        </form>
    </div>
</div>