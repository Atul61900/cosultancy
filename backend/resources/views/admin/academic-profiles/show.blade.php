@extends('admin.layout')

@section('title', 'Academic Profile | EDUCITY Admin')
@section('heading', 'Academic profile')

@section('content')
    @php($show = fn ($value) => $value !== null && $value !== '' ? $value : '—')
    @php($statusBadge = ['pending_review' => 'pending', 'under_review' => 'read', 'reviewed' => 'active'][$profile->status] ?? '')

    <div class="page-head">
        <div>
            <h2>{{ $profile->user?->name ?? 'Unknown student' }}</h2>
            <p>
                {{ $profile->user?->email }} ·
                <span class="badge {{ $statusBadge }}">{{ $statuses[$profile->status] ?? $profile->status }}</span> ·
                Last updated {{ $profile->updated_at?->format('Y-m-d H:i') }}
            </p>
        </div>
        <div style="display:flex;gap:10px">
            <a class="btn" href="{{ route('admin.content.index', 'users') }}">Manage users</a>
            <a class="btn" href="{{ route('admin.academic-profiles.index') }}">Back to profiles</a>
        </div>
    </div>

    <div class="stack">
        <section class="card card-pad">
            <h2 style="font-size:18px">Student account</h2>
            <dl class="detail-grid">
                <div><dt>Name</dt><dd>{{ $profile->user?->name ?? '—' }}</dd></div>
                <div><dt>Email</dt><dd>{{ $profile->user?->email ?? '—' }}</dd></div>
                <div><dt>Phone</dt><dd>{{ $show($profile->user?->phone) }}</dd></div>
                <div><dt>Country of interest</dt><dd>{{ $show($profile->user?->interested_country) }}</dd></div>
                <div><dt>Profile created</dt><dd>{{ $profile->created_at?->format('Y-m-d H:i') ?? '—' }}</dd></div>
                <div><dt>Profile completion</dt><dd>{{ $completion['percentage'] }}%</dd></div>
            </dl>
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Academic background</h2>
            <dl class="detail-grid">
                <div><dt>Highest education level</dt><dd>{{ $show($profile->education_level) }}</dd></div>
                <div><dt>School / college / university</dt><dd>{{ $show($profile->institution_name) }}</dd></div>
                <div><dt>Course / major</dt><dd>{{ $show($profile->course_major) }}</dd></div>
                @foreach ($gpaFields as $field => $label)
                    <div>
                        <dt>{{ $label }}@if ($requiredGpaField === $field) (highest)@endif</dt>
                        <dd>{{ $profile->{$field} !== null ? (float) $profile->{$field} : '—' }}</dd>
                    </div>
                @endforeach
                <div><dt>Graduation year</dt><dd>{{ $show($profile->graduation_year) }}</dd></div>
                <div><dt>Academic backlogs</dt><dd>{{ $profile->academic_backlogs ?? '—' }}</dd></div>
                <div><dt>Study gap</dt><dd>{{ $profile->study_gap_years !== null ? $profile->study_gap_years.' year(s)' : '—' }}</dd></div>
            </dl>
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">English language proficiency</h2>
            <dl class="detail-grid">
                <div><dt>Test status</dt><dd>{{ $englishTestStatuses[$profile->english_test_status] ?? '—' }}</dd></div>
                <div><dt>Selected test</dt><dd>{{ $englishTests[$profile->english_test] ?? '—' }}</dd></div>
                <div><dt>Test date</dt><dd>{{ $profile->english_test_date?->format('Y-m-d') ?? '—' }}</dd></div>
                @if ($profile->english_test === 'ielts')
                    <div><dt>IELTS overall band</dt><dd>{{ $profile->ielts_overall !== null ? (float) $profile->ielts_overall : '—' }}</dd></div>
                    <div>
                        <dt>Listening / Reading / Writing / Speaking</dt>
                        <dd>{{ implode(' / ', array_map(fn ($value) => $value !== null ? (string) (float) $value : '—', [$profile->ielts_listening, $profile->ielts_reading, $profile->ielts_writing, $profile->ielts_speaking])) }}</dd>
                    </div>
                @elseif ($profile->english_test === 'pte')
                    <div><dt>PTE score</dt><dd>{{ $profile->pte_score ?? '—' }}</dd></div>
                @elseif ($profile->english_test === 'toefl')
                    <div><dt>TOEFL score</dt><dd>{{ $profile->toefl_score ?? '—' }}</dd></div>
                @elseif ($profile->english_test === 'duolingo')
                    <div><dt>Duolingo score</dt><dd>{{ $profile->duolingo_score ?? '—' }}</dd></div>
                @endif
            </dl>
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Study preferences</h2>
            <dl class="detail-grid">
                <div><dt>Preferred destination country</dt><dd>{{ $show($profile->preferred_country) }}</dd></div>
                <div><dt>Preferred university</dt><dd>{{ $show($profile->preferred_university) }}</dd></div>
                <div><dt>Preferred course</dt><dd>{{ $show($profile->preferred_course) }}</dd></div>
                <div><dt>Desired degree level</dt><dd>{{ $show($profile->desired_degree_level) }}</dd></div>
                <div><dt>Preferred intake</dt><dd>{{ $show($profile->preferred_intake) }}</dd></div>
                <div><dt>Preferred city</dt><dd>{{ $show($profile->preferred_city) }}</dd></div>
                <div><dt>Estimated annual tuition budget</dt><dd>{{ $show($profile->tuition_budget) }}</dd></div>
            </dl>
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Missing information</h2>
            @if (empty($completion['missing']))
                <p class="muted">The student has filled in every tracked field.</p>
            @else
                <ul style="margin:0;padding-left:20px">
                    @foreach ($completion['missing'] as $item)
                        <li>
                            {{ $item['label'] }}
                            @if ($item['required'])
                                <span class="badge draft">Required</span>
                            @else
                                <span class="badge">Optional</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Review status</h2>
            <form method="POST" action="{{ route('admin.academic-profiles.status', $profile) }}">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $profile->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Save review status</button>
                @if ($profile->reviewed_at)
                    <p class="field-help">
                        Last reviewed {{ $profile->reviewed_at->format('Y-m-d H:i') }}@if ($profile->reviewer) by {{ $profile->reviewer->name }}@endif.
                    </p>
                @endif
            </form>
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Internal notes</h2>
            <p class="field-help">Only administrators can see these notes. They are never shown to students.</p>
            <form method="POST" action="{{ route('admin.academic-profiles.notes', $profile) }}">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="internal_notes">Notes</label>
                    <textarea id="internal_notes" name="internal_notes" rows="5">{{ old('internal_notes', $profile->internal_notes) }}</textarea>
                    @error('internal_notes')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Save internal notes</button>
            </form>
        </section>
    </div>
@endsection
