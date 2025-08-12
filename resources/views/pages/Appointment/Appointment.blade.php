@extends('layouts.dashboard')
@section('content')

<div class="container">
    <div class="col-8">
    <h1>Appointment Availability</h1>



    @if ($availabilities->isEmpty())
        <p class="mt-3">No availability set yet. Please add your availability.</p>
    @else
        <table class="table table-bordered mt-4">
            <thead class="thead-dark">
                <tr>

                    <th>Day</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Response Time (minutes)</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($availabilities as $index => $availability)
                    <tr>

                        <td>{{ $availability->day }}</td>
                        <td>{{ $availability->start_time ? \Carbon\Carbon::parse($availability->start_time)->format('h:i A') : 'N/A' }}</td>
                        <td>{{ $availability->end_time ? \Carbon\Carbon::parse($availability->end_time)->format('h:i A') : 'N/A' }}</td>
                        <td>{{ $availability->response_time }}</td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
</div>

<div class="container">
    <h2 class="text-center mb-4">Submit Appointment</h2>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form method="POST" id="supportForm" action="{{ route('Appointment.store', $tailorId) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" class="form-control @error('subject') is-invalid @enderror" name="subject" id="subject" placeholder="Enter request subject" required>
            @error('subject')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="Customization_Item_Id" class="form-label">Customization Item</label>
            <select class="form-control" id="Customization_Item_Id" name="Customization_Item_Id" >
                <option value="" disabled selected>Select a Customization Item</option>
                @foreach($Customizations as $customizations)
                    <option value="{{ $customizations->item->id }}">{{ $customizations->item->Item_Name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="DesignPreference" class="form-label">Design preference </label>
            <textarea class="form-control @error('DesignPreference') is-invalid @enderror" id="DesignPreference" rows="4" name="DesignPreference" placeholder="Enter your Design preference"></textarea>
            @error('DesignPreference')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="FabriTtype" class="form-label">Fabric type</label>
            <input type="text" class="form-control @error('FabriTtype') is-invalid @enderror" name="FabriTtype" id="FabriTtype" placeholder="Enter request Fabric type" required>
            @error('FabriTtype')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="Age" class="form-label">Age</label>
            <input type="Number" class="form-control @error('Age') is-invalid @enderror" name="Age" id="Age" placeholder="Enter your Age" required>
            @error('Age')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="Quantity" class="form-label">Quantity</label>
            <input type="Number" class="form-control @error('Quantity') is-invalid @enderror" name="Quantity" id="Quantity" placeholder="Quantity" required>
            @error('Quantity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="file" class="form-label">Upload a Design </label>
            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" id="file" accept="image/*">
            @error('file')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary mb-5"> <span class="glyphicon glyphicon-share"></span> Submit Appointment</button>


    </form>
    </div>

@endsection
