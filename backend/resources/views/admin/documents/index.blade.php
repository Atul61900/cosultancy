@extends('admin.layout')

@section('title', 'Document Reviews | EDUCITY Admin')
@section('heading', 'Document reviews')

@section('content')
    <div class="page-head">
        <div>
            <h2>Submitted documents</h2>
            <p>Documents uploaded by students for review.</p>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.documents.index') }}">
        <div class="field">
            <label for="search">Search</label>
            <input id="search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Document name or file name">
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
        <a class="btn" href="{{ route('admin.documents.index') }}">Reset</a>
    </form>

    <div class="card">
        @if ($documents->isEmpty())
            <div class="card-pad muted">No documents match the current filters.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Document</th>
                            <th>Country / level</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $document)
                            <tr>
                                <td>
                                    <strong>{{ $document->user?->name ?? 'Guest' }}</strong><br>
                                    <span class="muted">{{ $document->user?->email }}</span>
                                </td>
                                <td>{{ $document->document_name }}<br><span class="muted">{{ $document->original_name }}</span></td>
                                <td>{{ $document->country }} / {{ $document->study_level }}</td>
                                <td><span class="badge {{ $document->status }}">{{ ucfirst(str_replace('_', ' ', $document->status)) }}</span></td>
                                <td>{{ $document->created_at?->format('Y-m-d H:i') }}</td>
                                <td>
                                    <a class="btn btn-sm" href="{{ route('admin.documents.show', $document) }}">Review</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection