@extends('admin.layout')

@section('title', $title.' | EDUCITY Admin')
@section('heading', $title)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $title }}</h2>
            <p>Add, edit or remove {{ strtolower($title) }} shown on the public site.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.content.create', $resource) }}">Add new</a>
    </div>

    <div class="card">
        @if ($records->isEmpty())
            <div class="card-pad muted">No records yet.</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            @foreach ($columns as $label)
                                <th>{{ $label }}</th>
                            @endforeach
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($records as $record)
                            <tr>
                                @foreach ($columns as $key => $label)
                                    @php($value = data_get($record, $key))
                                    <td>
                                        @if ($key === 'status')
                                            <span class="badge {{ $value }}">{{ $value }}</span>
                                        @else
                                            {{ is_array($value) ? implode(', ', $value) : $value }}
                                        @endif
                                    </td>
                                @endforeach
                                <td>
                                    <a class="btn btn-sm" href="{{ route('admin.content.edit', [$resource, $record->getKey()]) }}">Edit</a>
                                    <form class="inline-form" method="POST" action="{{ route('admin.content.destroy', [$resource, $record->getKey()]) }}" data-confirm="Delete this record?">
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
