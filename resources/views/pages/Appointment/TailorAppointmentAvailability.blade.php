@extends('layouts.dashboard')
@section('content')

<div class="container">
    <h1>Set Appointment Availability</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('Tailor.AppointmentAvailability.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <h5>Select Available Days and Set Times</h5>


            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="{{ $day }}" name="available_days[]" value="{{ $day }}">
                    <label class="form-check-label" for="{{ $day }}">{{ $day }}</label>
                </div>


                <div id="{{ $day }}_times" class="day-times-section d-none mb-3">
                    <label>{{ $day }} Time Slot:</label>
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <input type="time" name="available_times[{{ $day }}][start]" class="form-control" placeholder="Start Time">
                        </div>
                        <div class="col-md-5">
                            <input type="time" name="available_times[{{ $day }}][end]" class="form-control" placeholder="End Time">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>


        <div class="form-group">
            <label for="response_time">Default Response Time (in minutes):</label>
            <input type="number" id="response_time" name="response_time" class="form-control" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>

<div class="container">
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
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($availabilities as $index => $availability)
                    <tr>

                        <td>{{ $availability->day }}</td>
                        <td>{{ $availability->start_time ? \Carbon\Carbon::parse($availability->start_time)->format('h:i A') : 'N/A' }}</td>
                        <td>{{ $availability->end_time ? \Carbon\Carbon::parse($availability->end_time)->format('h:i A') : 'N/A' }}</td>
                        <td>{{ $availability->response_time }}</td>
                        <td>

                            <form action="{{ route('appointments.destroy', $availability->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><span class="glyphicon glyphicon-trash"></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                const timesSection = document.getElementById(this.id + '_times');
                if (this.checked) {
                    timesSection.classList.remove('d-none');
                } else {
                    timesSection.classList.add('d-none');
                    
                    timesSection.querySelectorAll('input[type="time"]').forEach(input => input.value = '');
                }
            });
        });
    });
</script>

@endsection
