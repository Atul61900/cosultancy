@extends('admin.layout')

@section('title', 'Document #'.$document->id.' | EDUCITY Admin')
@section('heading', 'Document #'.$document->id)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $document->document_name }}</h2>
            <p>{{ $document->original_name }} · {{ $document->created_at?->format('Y-m-d H:i') }} · <span class="badge {{ $document->status }}">{{ ucfirst(str_replace('_', ' ', $document->status)) }}</span></p>
        </div>
        <a class="btn" href="{{ route('admin.documents.index') }}">Back to documents</a>
    </div>

    <div class="stack">
        <section class="card card-pad">
            <h2 style="font-size:18px">File</h2>
            <dl class="detail-grid">
                <div><dt>Student</dt><dd>{{ $document->user?->name ?? 'Guest' }} ({{ $document->user?->email ?? '—' }})</dd></div>
                <div><dt>Country</dt><dd>{{ $document->country }}</dd></div>
                <div><dt>Study level</dt><dd>{{ $document->study_level }}</dd></div>
                <div><dt>File type</dt><dd>{{ $document->mime_type ?? 'Unknown' }}</dd></div>
                <div><dt>Size</dt><dd>{{ $document->size ? number_format($document->size / 1024, 1).' KB' : '—' }}</dd></div>
            </dl>
            <div style="margin-top:18px">
                <a class="btn btn-primary" href="{{ route('admin.documents.file', $document) }}" target="_blank" rel="noopener noreferrer">Open uploaded file</a>
            </div>
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Review</h2>
            <form method="POST" action="{{ route('admin.documents.status', $document) }}">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $document->status) === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="reviewer_notes">Reviewer notes</label>
                    <textarea id="reviewer_notes" name="reviewer_notes" rows="4">{{ old('reviewer_notes', $document->reviewer_notes) }}</textarea>
                    @error('reviewer_notes')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Save review</button>
            </form>
        </section>

        <section class="card card-pad">
            <form method="POST" action="{{ route('admin.documents.destroy', $document) }}" data-confirm="Delete this document?">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Delete document</button>
            </form>
        </section>
    </div>
@endsection