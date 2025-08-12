@extends('layouts.dashboard')
@section('content')
<div class="container">
    <div class="col-12">
        <h2 class="text-center mb-4">CUSTOMIZED ITEM</h2>

    @if ($customizations->isNotEmpty())

        <table class="table table-bordered mt-4">
            <thead class="thead-dark">
                <tr>
                    <th>Category ID</th>
                    <th>Part ID</th>
                    <th>Category Name</th>
                    <th>Part Name</th>
                    <th>Preview Photo</th>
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

                </tr>
            @endforeach
            </tbody>
        </table>
    @else
    <p class="mt-3">No customizations</p>
    @endif
</div>
</div>

@endsection
