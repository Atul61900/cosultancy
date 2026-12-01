@extends('admin.layout')

@section('title', 'Site Information | EDUCITY Admin')
@section('heading', 'Site information')

@section('content')
    <div class="page-head">
        <div>
            <h2>Consultancy details</h2>
            <p>These details are shown across the website and used by the AI assistant. Changes appear on the site immediately after saving.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <form class="card card-pad" method="POST" action="{{ route('admin.site-settings.update') }}">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="field">
                <label for="name">Consultancy name *</label>
                <input id="name" name="name" value="{{ old('name', $site->name) }}" required>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="short_name">Short name *</label>
                <input id="short_name" name="short_name" value="{{ old('short_name', $site->short_name) }}" required>
                @error('short_name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="tagline">Tagline *</label>
                <input id="tagline" name="tagline" value="{{ old('tagline', $site->tagline) }}" required>
                @error('tagline')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" value="{{ old('email', $site->email) }}">
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="phone">Phone</label>
                <input id="phone" name="phone" value="{{ old('phone', $site->phone) }}">
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="mobile">Mobile</label>
                <input id="mobile" name="mobile" value="{{ old('mobile', $site->mobile) }}">
                @error('mobile')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="website">Website</label>
                <input id="website" name="website" value="{{ old('website', $site->website) }}">
                @error('website')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="address">Address</label>
                <input id="address" name="address" value="{{ old('address', $site->address) }}">
                @error('address')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="address_note">Address note</label>
                <input id="address_note" name="address_note" value="{{ old('address_note', $site->address_note) }}">
                @error('address_note')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="opening_status">Opening status</label>
                <input id="opening_status" name="opening_status" value="{{ old('opening_status', $site->opening_status) }}">
                @error('opening_status')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="rating_label">Rating label</label>
                <input id="rating_label" name="rating_label" value="{{ old('rating_label', $site->rating_label) }}">
                @error('rating_label')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field wide">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4">{{ old('description', $site->description) }}</textarea>
                @error('description')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field wide">
                <label for="hours">Opening hours (JSON)</label>
                <textarea id="hours" name="hours" rows="4">{{ old('hours', json_encode($site->hours ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) }}</textarea>
                <p class="help">JSON array of {"days": "...", "time": "..."} objects.</p>
                @error('hours')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="field wide">
                <label for="social">Social links (JSON)</label>
                <textarea id="social" name="social" rows="4">{{ old('social', json_encode($site->social ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) }}</textarea>
                <p class="help">JSON array of {"label": "...", "href": "..."} objects.</p>
                @error('social')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Save site information</button>
        </div>
    </form>
@endsection
