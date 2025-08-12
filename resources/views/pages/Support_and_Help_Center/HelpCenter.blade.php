@extends('layouts.dashboard')
@section('content')

<div class="container">
    <h2 class="text-center mb-4">Submit a Support Request</h2>
    <form method="POST" id="supportForm" action="{{ route('users.storeRequest') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" class="form-control @error('subject') is-invalid @enderror" name="subject" id="subject" placeholder="Enter request subject" required>
            @error('subject')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Describe your issue</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="issue" rows="4" name="description" placeholder="Enter your issue here"></textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">Upload a Photo (Optional)</label>
            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" id="photo" accept="image/*">
            @error('photo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit Request</button>
    </form>

    <hr class="my-5">

    <h3>Your Support Requests</h3>
<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th scope="col">Subject</th>
            <th scope="col">Issue</th>
            <th scope="col">Solution</th>
            <th scope="col">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($supportRequests as $request)
            <tr>
                <td>{{ $request->subject }}</td>
                <td>{{ $request->description }}</td>
                <td>{{ $request->solution ?? 'No solution yet' }}</td>
                <td>
                    <span class="badge
                    @if($request->status === 'open') text-bg-primary
                    @elseif($request->status === 'in_progress') text-bg-warning
                    @elseif($request->status === 'closed') text-bg-success
                    @endif">
                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                    </span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">You have no support requests.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>

@endsection
