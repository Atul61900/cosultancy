@extends('admin.layout')

@section('title', 'Academic Profiles | EDUCITY Admin')
@section('heading', 'Academic profiles')

@section('content')
    <div class="page-head">
        <div>
            <h2>Student academic requirements</h2>
            <p>Academic background, English test results and study preferences submitted by students.</p>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.academic-profiles.index') }}">
        <div class="field">
            <label for="search">Search</label>
            <input id="search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Student name or email">
        </div>
        <div class="field">
            <label for="preferred_country">Preferred country</label>
            <select id="preferred_country" name="preferred_country">
                <option value="">All countries</option>
                @foreach ($countries as $country)
                    <option value="{{ $country }}" @selected($filters['preferred_country'] === $country)>{{ $country }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="education_level">Education level</label>
            <select id="education_level" name="education_level">
                <option value="">All levels</option>
                @foreach ($educationLevels as $level)
                    <option value="{{ $level }}" @selected($filters['education_level'] === $level)>{{ $level }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="english_test_status">English test</label>
            <select id="english_test_status" name="english_test_status">
                <option value="">All test statuses</option>
                @foreach ($englishTestStatuses as $value => $label)
                    <option value="{{ $value }}" @selected($filters['english_test_status'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="gpa_min">Minimum GPA</label>
            <input id="gpa_min" type="number" name="gpa_min" min="0" max="100" step="0.01" value="{{ $filters['gpa_min'] }}" placeholder="e.g. 3.0">
        </div>
        <div class="field">
            <label for="status">Review status</label>
            <select id="status" name="status">
                <option value="">All statuses</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Apply filters</button>
        <a class="btn" href="{{ route('admin.academic-profiles.index') }}">Reset</a>
    </form>

    <div class="card">
        @if ($profiles->isEmpty())
            <div class="card-pad muted">No academic profiles match the current filters.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Education</th>
                            <th>Preferred country</th>
                            <th>GPA</th>
                            <th>English test</th>
                            <th>Completion</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($profiles as $profile)
                            @php($percentage = $profile->completionReport()['percentage'])
                            @php($badge = ['pending_review' => 'pending', 'under_review' => 'read', 'reviewed' => 'active'][$profile->status] ?? '')
                            <tr>
                                <td>
                                    <strong>{{ $profile->user?->name ?? 'Unknown student' }}</strong><br>
                                    <span class="muted">{{ $profile->user?->email }}</span>
                                </td>
                                <td>{{ $profile->education_level ?? '—' }}</td>
                                <td>{{ $profile->preferred_country ?? '—' }}</td>
                                <td>{{ $profile->gpaSummary() ?? '—' }}</td>
                                <td>{{ $profile->englishSummary() ?? '—' }}</td>
                                <td>{{ $percentage }}%</td>
                                <td><span class="badge {{ $badge }}">{{ $statuses[$profile->status] ?? $profile->status }}</span></td>
                                <td>{{ $profile->updated_at?->format('Y-m-d H:i') }}</td>
                                <td><a class="btn btn-sm" href="{{ route('admin.academic-profiles.show', $profile) }}">Open</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
