<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\appointment_availabilities;
use App\Models\customizations;
use App\Models\MeasurementProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index($Id = null)
    {
        $tailorId = $Id; 
        $availabilities = appointment_availabilities::where('tailor_id', $tailorId)->get();
        $Customizations = customizations::with(['item'])->where('user_id', Auth::id())->get()->unique('item.Item_Name');
        return view('pages\Appointment\Appointment', compact('availabilities','tailorId','Customizations'));

    }
    public function store(Request $request,$tailor_id)
    {
    $validated = $request->validate([
        'subject' => ['required', 'string', 'max:255'],
        'DesignPreference' => ['nullable', 'string'],
        'FabriTtype' => ['required', 'string', 'max:255'],
        'Age' => ['required', 'string', 'max:255'],
        'Quantity' => ['required', 'string', 'max:255'],
        'file' => ['nullable', 'file', 'mimes:jpg,png,pdf'],
    ]);

    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/DesignPreference'), $fileName);

        $validated['file_path'] = 'uploads/DesignPreference/' . $fileName;
    }
    Appointment::create([
        'customer_id' => Auth::id(),
        'tailor_id' => $tailor_id,
        'subject' => $validated['subject'],
        'Customization_Item_Id' => $request->Customization_Item_Id ?? 0,
        'DesignPreference' => $validated['DesignPreference'],
        'FabriTtype' => $validated['FabriTtype'],
        'Age' => $validated['Age'],
        'Quantity' => $validated['Quantity'],
        'file' => $validated['file_path'] ?? null,
    ]);

    return redirect()->back()->with('success', 'Appointment sent successfully');
}
    public function TailorIndex()
    {
        $MeasurementProfile = MeasurementProfile::all();
        $appointment = Appointment::where('tailor_id', Auth::id())->get();
        return view('pages\Appointment\TailorAppointment', compact('appointment','MeasurementProfile'));

    }
    public function update(Request $request, $id)
            {
                $appointment =Appointment::findOrFail($id);
                    $appointment->update([
                        'feedback' => $request->feedback,
                        'status' => $request->status,
                    ]);

                $appointment->save();
                return redirect()->back();
            }


    public function CustomerIndex()
    {

        $MeasurementProfile = MeasurementProfile::all();
        $appointment = Appointment::where('customer_id', Auth::id())->get();
        return view('pages\Appointment\CustomerAppointment', compact('appointment','MeasurementProfile'));

    }

}
