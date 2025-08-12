@extends('layouts.dashboard')
@section('content')

<div class="container">
    <h2 class="text-center mb-4">Add New Portfolio Item</h2>
    <form method="POST" id="supportForm" action="{{ route('Portfolio.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="Title" class="form-label">Title</label>
            <input type="text" class="form-control @error('Title') is-invalid @enderror" name="Title" id="Title" placeholder="Enter request Title" required>
            @error('Title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="Description" class="form-label">Description</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="issue" rows="4" name="description" placeholder="Enter your issue here"></textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="PortfolioPhoto" class="form-label">Upload a Photo</label>
            <input type="file" name="PortfolioPhoto" class="form-control @error('PortfolioPhoto') is-invalid @enderror" id="PortfolioPhoto" accept="image/*">
            @error('PortfolioPhoto')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Add Portfolio</button>
    </form>

    <hr class="my-5">

    <h3>Portfolio Item</h3>
<table class="table table-striped mt-3">
    <thead>
        <tr>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Photo</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($Portfolio as $request)
        <tr>
            <td>{{ $request->Title }}</td>
            <td>{{ $request->Description }}</td>
            <td><img src="{{asset($request->PortfolioPhoto) }}" width="80" height="67"
                alt="Cover Photo"></td>
            <td>
                <a href="{{ route('Portfolio.destroy',$request->id) }}" class="btn btn-danger btn-sm"
                    onclick="return confirm('Are you sure you want to delete this Portfolio?');">
                    <span class="glyphicon glyphicon-trash"></span>
                 </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4">You have no Portfolio.</td>
        </tr>
    @endforelse

    </tbody>
</table>
</div>

@endsection
