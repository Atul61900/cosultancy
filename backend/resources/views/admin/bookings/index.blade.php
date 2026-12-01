@extends('admin.layout')

@section('title', 'Bookings | EDUCITY Admin')
@section('heading', 'Bookings')

@section('content')
    <div class="page-head">
        <div>
            <h2>Consultation bookings</h2>
            <p>Review requests, update their status and add internal notes.</p>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.bookings.index') }}">
        <div class="field">
            <label for="search">Search</label>
            <input id="search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Name, email or field">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Apply filters</button>
        <a class="btn" href="{{ route('admin.bookings.index') }}">Reset</a>
    </form>

    <div class="card">
        @if ($bookings->isEmpty())
            <div class="card-pad muted">No bookings match the current filters.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Interested in</th>
                            <th>Preferred slot</th>
                            <th>Status</th>
                            <th>Received</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->full_name }}</strong><br>
                                    <span class="muted">{{ $booking->email }}</span>
                                </td>
                                <td>{{ $booking->interested_country }}<br><span class="muted">{{ $booking->study_level }} · {{ $booking->preferred_field }}</span></td>
                                <td>{{ $booking->preferred_date?->format('Y-m-d') ?? $booking->preferred_date }}<br><span class="muted">{{ $booking->preferred_time }}</span></td>
                                <td><span class="badge {{ $booking->status }}">{{ $booking->status }}</span></td>
                                <td>{{ $booking->created_at?->format('Y-m-d H:i') }}</td>
                                <td>
                                    <a class="btn btn-sm" href="{{ route('admin.bookings.show', $booking) }}">Open</a>
                                    <form class="inline-form" method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Delete this booking?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
