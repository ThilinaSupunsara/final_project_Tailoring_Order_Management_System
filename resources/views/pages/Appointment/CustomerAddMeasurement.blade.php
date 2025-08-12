@extends('layouts.dashboard')
@section('content')

<style>
    .col-lg-4 {
      max-width: 400px;
      margin: 50px auto;
      padding: 20px;
      background-color: white;
      box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
    }
</style>

<div class="container">
    <h2 class="text-center mb-4">Update Measurements</h2>

    <form method="POST" action="{{ route('Measurement.update') }}">
        @csrf
        <div class="table-container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Measurement Name</th>
                        <th scope="col">Measurement Note</th>
                        <th scope="col">Value</th>
                        <th scope="col">Unit</th>
                        <th scope="col" style="text-align: right;">Example Photo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($measurementProfile as $request)
                        <tr>
                            <td>{{ $request->measurementName }}</td>
                            <td width="300">{{ $request->measurementNote }}</td>
                            <td width="120">
                                <input
                                    type="number"
                                    name="values[{{ $request->id }}]"
                                    class="form-control"
                                    value="{{ $request->value }}"
                                    step="0.01"
                                    required>
                            </td>
                            <td width="80">
                                <select
                                    name="units[{{ $request->id }}]"
                                    class="form-control"
                                    required>
                                    <option value="cm" {{ $request->unit == 'cm' ? 'selected' : '' }}>cm</option>
                                    <option value="mm" {{ $request->unit == 'mm' ? 'selected' : '' }}>mm</option>
                                    <option value="m" {{ $request->unit == 'm' ? 'selected' : '' }}>m</option>
                                    <option value="inches" {{ $request->unit == 'inches' ? 'selected' : '' }}>inches</option>
                                    <option value="Foot" {{ $request->unit == 'Foot' ? 'selected' : '' }}>Foot</option>
                                </select>
                            </td>
                            <td style="text-align: right;">
                                @if($request->file)
                                    <img src="{{ asset($request->file) }}" alt="Measurement Image" width="400" height="300">
                                @else
                                    <span>No file uploaded</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary">Update Measurements</button>
        </div>
    </form>


    <div class="col-lg-4 col-md-12">
        <h2 class="text-center mb-4">Unit Converter</h2>
        <div class="mb-3">
            <label for="fromUnit" class="form-label">From:</label>
            <select id="fromUnit" class="form-select">
                <option value="1">Inch</option>
                <option value="2.54">Centimeter</option>
                <option value="0.0254">Meter</option>

                <option value="25.4">Millimeter</option>
                <option value="0.083333">Foot</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="toUnit" class="form-label">To:</label>
            <select id="toUnit" class="form-select">
                <option value="1">Inch</option>
                <option value="2.54">Centimeter</option>
                <option value="0.0254">Meter</option>
                <option value="25.4">Millimeter</option>
                <option value="0.083333">Foot</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="inputValue" class="form-label">Value:</label>
            <input type="number" id="inputValue" class="form-control" value="0">
        </div>
        <p id="result" class="fw-bold text-center">Result: 0</p>
    </div>
</div>
</div>
</div>

<script>
      const conversions = {
      Inch: 1,
      Centimeter: 2.54,
      Meter: 0.0254,

      Millimeter: 25.4,
      Foot: 0.083333
    };

    document.getElementById('inputValue').addEventListener('input', convertUnits);
    document.getElementById('fromUnit').addEventListener('change', convertUnits);
    document.getElementById('toUnit').addEventListener('change', convertUnits);

    function convertUnits() {
      const inputValue = parseFloat(document.getElementById('inputValue').value) || 0;
      const fromUnit = parseFloat(document.getElementById('fromUnit').value);
      const toUnit = parseFloat(document.getElementById('toUnit').value);
      const result = (inputValue * toUnit) / fromUnit;
      document.getElementById('result').textContent = `Result: ${result.toFixed(4)}`;
    }
</script>

@endsection
