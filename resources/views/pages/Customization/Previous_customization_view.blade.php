@extends('layouts.dashboard')
@section('content')

<div class="container">
    <div class="col-12">
        <h2 class="text-center mb-4">CUSTOMIZED ITEM</h2>
        <br>
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
    @if ($customizations->isNotEmpty())

        <table class="table table-bordered mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Category ID</th>
                    <th>Part ID</th>
                    <th>Category Name</th>
                    <th>Part Name</th>
                    <th>Preview Photo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customizations as $customization)
                <tr>
                    <td>{{ $customization->category->id }}</td>
                    <td>{{ $customization->part->id }}</td>
                    <td>{{ $customization->category->Category_Name }}</td>
                    <td>{{ $customization->part->parts_Name }}</td>
                    <td><img src="{{ asset($customization->part->Preview_photo) }}" alt="{{ $customization->part->parts_Name }}" width="80" height="80"></td>
                    <td style="text-align: center">
                        <form action="{{ route('DELETEPreviousCustomization',$customization->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this Customization Part?');">
                                <span class="glyphicon glyphicon-trash"></span> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
    <p class="mt-3">No customizations set yet.</p>
    @endif
</div>
</div>

@endsection
