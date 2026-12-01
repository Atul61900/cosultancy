@extends('admin.layout')

@section('title', 'Applications | EDUCITY Admin')
@section('heading', 'Applications')

@section('content')
    <div class="page-head">
        <div>
            <h2>Student applications</h2>
            <p>Course and university applications submitted by students.</p>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.applications.index') }}">
        <div class="field">
            <label for="search">Search</label>
            <input id="search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Course, university or destination">
        </div>
        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Apply filters</button>
        <a class="btn" href="{{ route('admin.applications.index') }}">Reset</a>
    </form>

    <div class="card">
        @if ($applications->isEmpty())
            <div class="card-pad muted">No applications match the current filters.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course / University</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $application)
                            <tr>
                                <td><strong>{{ $application->user?->name ?? '—' }}</strong><br><span class="muted">{{ $application->user?->email }}</span></td>
                                <td>{{ $application->course_slug ?? '—' }}<br><span class="muted">{{ $application->university_slug }} · {{ $application->destination_slug }}</span></td>
                                <td><span class="badge {{ $application->status }}">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span></td>
                                <td>{{ $application->created_at?->format('Y-m-d H:i') }}</td>
                                <td><a class="btn btn-sm" href="{{ route('admin.applications.show', $application) }}">Review</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection