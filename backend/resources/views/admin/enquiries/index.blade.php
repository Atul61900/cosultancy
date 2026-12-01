@extends('admin.layout')

@section('title', 'Enquiries | EDUCITY Admin')
@section('heading', 'Enquiries')

@section('content')
    <div class="page-head">
        <div>
            <h2>Contact enquiries</h2>
            <p>Messages submitted through the public contact form.</p>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.enquiries.index') }}">
        <div class="field">
            <label for="search">Search</label>
            <input id="search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Name, email or subject">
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
        <a class="btn" href="{{ route('admin.enquiries.index') }}">Reset</a>
    </form>

    <div class="card">
        @if ($enquiries->isEmpty())
            <div class="card-pad muted">No enquiries match the current filters.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Received</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($enquiries as $enquiry)
                            <tr>
                                <td><strong>{{ $enquiry->name }}</strong><br><span class="muted">{{ $enquiry->email }}</span></td>
                                <td>{{ $enquiry->subject }}</td>
                                <td><span class="badge {{ $enquiry->status }}">{{ $enquiry->status }}</span></td>
                                <td>{{ $enquiry->created_at?->format('Y-m-d H:i') }}</td>
                                <td>
                                    <a class="btn btn-sm" href="{{ route('admin.enquiries.show', $enquiry) }}">Open</a>
                                    <form class="inline-form" method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" data-confirm="Delete this enquiry?">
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
