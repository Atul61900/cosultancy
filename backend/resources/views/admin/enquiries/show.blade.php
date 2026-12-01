@extends('admin.layout')

@section('title', 'Enquiry #'.$enquiry->id.' | EDUCITY Admin')
@section('heading', 'Enquiry #'.$enquiry->id)

@section('content')
    <div class="page-head">
        <div>
            <h2>{{ $enquiry->subject }}</h2>
            <p>From {{ $enquiry->name }} · {{ $enquiry->created_at?->format('Y-m-d H:i') }} · <span class="badge {{ $enquiry->status }}">{{ $enquiry->status }}</span></p>
        </div>
        <a class="btn" href="{{ route('admin.enquiries.index') }}">Back to enquiries</a>
    </div>

    <div class="stack">
        <section class="card card-pad">
            <h2 style="font-size:18px">Message</h2>
            <dl class="detail-grid">
                <div><dt>Email</dt><dd>{{ $enquiry->email }}</dd></div>
                <div><dt>Phone</dt><dd>{{ $enquiry->phone ?: 'Not provided' }}</dd></div>
            </dl>
            <div style="margin-top:18px">
                <dt>Message</dt>
                <dd style="white-space:pre-wrap">{{ $enquiry->message }}</dd>
            </div>
        </section>

        <section class="card card-pad">
            <h2 style="font-size:18px">Update status</h2>
            <form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}">
                @csrf
                @method('PATCH')
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $enquiry->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    @error('status')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Save status</button>
            </form>
        </section>

        <section class="card card-pad">
            <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" data-confirm="Delete this enquiry?">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Delete enquiry</button>
            </form>
        </section>
    </div>
@endsection
