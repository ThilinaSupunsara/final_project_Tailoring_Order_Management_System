@extends('layouts.dashboard')
@section('content')
<style>
    .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
</style>
<div class="container">
    <h2 class="text-center mb-4">Measurement Details</h2>


    <div class="table-container">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Design Preference</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @if($appointment->isEmpty())
                    <tr>
                        <td colspan="6">No Measurement yet.</td>
                    </tr>
                @else
                    @foreach($appointment as $key => $request)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $request->subject }}</td>
                            <td>{{ $request->DesignPreference }}</td>
                            <td>
                                <button class="btn btn-success btn-sm"
                                        onclick="window.location.href='{{ route('Measurement.update.Index', $request->id) }}'">
                                    <span class="glyphicon glyphicon-list-alt"></span> Measurement
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

    </div>
</div>
@endsection
