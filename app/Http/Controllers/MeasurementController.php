<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MeasurementProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeasurementController extends Controller
{
    public function MeasurementProfile()
    {

        $MeasurementProfile = MeasurementProfile::all();
        $appointment = Appointment::where('customer_id', Auth::id())->get();
        return view('pages\Measurements\Measurement', compact('appointment','MeasurementProfile'));

    }

    public function store(Request $request, $id)
{
    $validated = $request->validate([
        'measurement_names' => ['required', 'array'],
        'measurement_names.*' => ['required', 'string'],
        'measurement_notes' => ['nullable', 'array'],
        'measurement_notes.*' => ['nullable', 'string'],
        'measurement_files' => ['required', 'array'],
        'measurement_files.*' => ['nullable', 'file', 'mimes:jpg,png,pdf'],
    ]);

    $measurements = [];
    if ($request->hasFile('measurement_files')) {
        foreach ($request->file('measurement_files') as $index => $file) {
            $fileName = time() . "_{$index}." . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/measurements'), $fileName);

            $measurements[] = [
                'appointment_id' => $id,
                'measurementName' => $validated['measurement_names'][$index],
                'measurementNote' => $validated['measurement_notes'][$index] ?? null,
                'file' => 'uploads/measurements/' . $fileName,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }


    MeasurementProfile::insert($measurements);

    return redirect()->back()->with('success', 'Measurements added successfully.');
}

    public function updateIndex($id)
    {
        $measurementProfile = MeasurementProfile::where('appointment_id', $id)->get();
        return view('pages.Appointment.CustomerAddMeasurement', compact('measurementProfile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'values' => 'required|array',
            'units' => 'required|array',
        ]);

        foreach ($validated['values'] as $id => $value) {
            $unit = $validated['units'][$id];


            MeasurementProfile::where('id', $id)->update([
                'value' => $value,
                'unit' => $unit,
            ]);
        }
        $MeasurementProfile = MeasurementProfile::all();
        $appointment = Appointment::where('customer_id', Auth::id())->get();
        return view('pages\Appointment\CustomerAppointment', compact('appointment','MeasurementProfile'));
    }

}
