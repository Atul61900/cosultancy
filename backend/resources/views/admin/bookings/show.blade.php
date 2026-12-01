@extends('admin.layout')

@section('title', 'Booking #'.$booking->id.' | EDUCITY Admin')
@section('heading', 'Booking #'.$booking->id)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $booking->full_name }}</h2>
            <p>Submitted {{ $booking->created_at?->format('Y-m-d H:i') }} · <span class="badge {{ $booking->status }}">{{ $booking->status }}</span></p>
        </div>
        <a class="btn" href="{{ route('admin.bookings.index') }}">Back to bookings</a>
    </div>

    <div class="stack">
        <section class="card card-pad">
            <h2 style="font-size:18px">Request details</h2>
            <dl class="detail-grid">
                <div><dt>Email</dt><dd>{{ $booking->email }}</dd></div>
                <div><dt>Phone</dt><dd>{{ $booking->phone }}</dd></div>
                <div><dt>Registered user</dt><dd>{{ $booking->user?->name ?? 'Guest booking' }}</dd></div>
                <div><dt>Interested country</dt><dd>{{ $booking->interested_country }}</dd></div>
                <div><dt>Study level</dt><dd>{{ $booking->study_level }}</dd></div>
                <div><dt>Preferred field</dt><dd>{{ $booking->preferred_field }}</dd></div>
                <div><dt>Preferred date</dt><dd>{{ $booking->preferred_date?->format('Y-m-d') ?? $booking->preferred_date }}</dd></div>
                <div><dt>Preferred time</dt><dd>{{ $booking->preferred_time }}</dd></div>
                <div><dt>Consultation type</dt><dd>{{ $booking->consultation_type }}</dd></div>
            </dl>
            @if ($booking->message)
                <div style="margin-top:18px">
                    <dt>Student message</dt>
                    <dd>{{ $booking->message }}</dd>
                </div>
            @endif
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Update status</h2>
            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $booking->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Save status</button>
            </form>
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Internal notes</h2>
            <form method="POST" action="{{ route('admin.bookings.notes', $booking) }}">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="admin_notes">Notes (not shown to the student)</label>
                    <textarea id="admin_notes" name="admin_notes">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                    @error('admin_notes')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Save notes</button>
            </form>
        </section>

        <section class="card card-pad">
            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Delete this booking?">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Delete booking</button>
            </form>
        </section>
    </div>
@endsection
