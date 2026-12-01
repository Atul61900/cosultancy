@extends('admin.layout')

@section('title', 'Application #'.$application->id.' | EDUCITY Admin')
@section('heading', 'Application #'.$application->id)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $application->course_slug ?? 'Application' }}</h2>
            <p>By {{ $application->user?->name ?? '—' }} · {{ $application->created_at?->format('Y-m-d H:i') }} · <span class="badge {{ $application->status }}">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span></p>
        </div>
        <a class="btn" href="{{ route('admin.applications.index') }}">Back to applications</a>
    </div>

    <div class="stack">
        <section class="card card-pad">
            <h2 style="font-size:18px">Details</h2>
            <dl class="detail-grid">
                <div><dt>Student</dt><dd>{{ $application->user?->name ?? '—' }} ({{ $application->user?->email }})</dd></div>
                <div><dt>Destination</dt><dd>{{ $application->destination_slug ?? '—' }}</dd></div>
                <div><dt>University</dt><dd>{{ $application->university_slug ?? '—' }}</dd></div>
                <div><dt>Course</dt><dd>{{ $application->course_slug ?? '—' }}</dd></div>
                <div><dt>Intake</dt><dd>{{ $application->intake ?? '—' }}</dd></div>
            </dl>
            @if ($application->statement)
                <div style="margin-top:18px">
                    <dt>Statement</dt>
                    <dd style="white-space:pre-wrap">{{ $application->statement }}</dd>
                </div>
            @endif
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Update status</h2>
            <form method="POST" action="{{ route('admin.applications.status', $application) }}">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $application->status) === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="admin_notes">Admin notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="4">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                    @error('admin_notes')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Save status</button>
            </form>
        </section>

        <section class="card card-pad">
            <form method="POST" action="{{ route('admin.applications.destroy', $application) }}" data-confirm="Delete this application?">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Delete application</button>
            </form>
        </section>
    </div>
@endsection