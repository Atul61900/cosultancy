@extends('admin.layout')

@section('title', 'Dashboard | EDUCITY Admin')
@section('heading', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h2>Welcome back</h2>
            <p>A quick view of enquiries, bookings and published content.</p>
        </div>
    </div>

    <div class="grid-stats">
        <div class="card stat"><span>Pending bookings</span><strong>{{ $stats['bookings']['pending'] }}</strong></div>
        <div class="card stat"><span>New enquiries</span><strong>{{ $stats['enquiries']['new'] }}</strong></div>
        <div class="card stat"><span>Total bookings</span><strong>{{ $stats['bookings']['total'] }}</strong></div>
        <div class="card stat"><span>Registered users</span><strong>{{ $stats['users'] }}</strong></div>
    </div>

    <div class="stack">
        <section class="card card-pad">
            <div class="page-head">
                <div>
                    <h2 style="font-size:18px">Latest bookings</h2>
                    <p>Most recent consultation requests.</p>
                </div>
                <a class="btn btn-sm" href="{{ route('admin.bookings.index') }}">View all</a>
            </div>
            @if ($recentBookings->isEmpty())
                <p class="muted">No bookings have been submitted yet.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Student</th><th>Preferred date</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($recentBookings as $booking)
                                <tr>
                                    <td>{{ $booking->full_name }}<br><span class="muted">{{ $booking->email }}</span></td>
                                    <td>{{ $booking->preferred_date?->format('Y-m-d') ?? $booking->preferred_date }}</td>
                                    <td><span class="badge {{ $booking->status }}">{{ $booking->status }}</span></td>
                                    <td><a class="btn btn-sm" href="{{ route('admin.bookings.show', $booking) }}">Open</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="card card-pad">
            <div class="page-head">
                <div>
                    <h2 style="font-size:18px">Latest enquiries</h2>
                    <p>Most recent contact form submissions.</p>
                </div>
                <a class="btn btn-sm" href="{{ route('admin.enquiries.index') }}">View all</a>
            </div>
            @if ($recentEnquiries->isEmpty())
                <p class="muted">No enquiries have been submitted yet.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Name</th><th>Subject</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($recentEnquiries as $enquiry)
                                <tr>
                                    <td>{{ $enquiry->name }}<br><span class="muted">{{ $enquiry->email }}</span></td>
                                    <td>{{ $enquiry->subject }}</td>
                                    <td><span class="badge {{ $enquiry->status }}">{{ $enquiry->status }}</span></td>
                                    <td><a class="btn btn-sm" href="{{ route('admin.enquiries.show', $enquiry) }}">Open</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Content totals</h2>
            <dl class="detail-grid">
                @foreach ($stats['content'] as $label => $count)
                    <div><dt>{{ ucfirst($label) }}</dt><dd>{{ $count }}</dd></div>
                @endforeach
            </dl>
        </section>
    </div>
@endsection
