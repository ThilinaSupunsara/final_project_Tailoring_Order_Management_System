<?php

namespace App\Http\Controllers;

use App\Models\appointment_availabilities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentAvailabilityController extends Controller
{
    public function AppointmentAvailability()
    {
        $tailorId = Auth::id();
        $availabilities = appointment_availabilities::where('tailor_id', $tailorId)->get();
        return view('pages\Appointment\TailorAppointmentAvailability', compact('availabilities'));
    }


    public function store(Request $request)
    {
        $tailorId = Auth::id();

        $request->validate([
            'available_days' => 'required|array',
            'response_time' => 'required|numeric|min:1',
        ]);


        foreach ($request->available_days as $day) {
            appointment_availabilities::updateOrCreate(
                ['tailor_id' => $tailorId, 'day' => $day],
                [
                    'start_time' => $request->input("available_times.$day.start"),
                    'end_time' => $request->input("available_times.$day.end"),
                    'response_time' => $request->response_time,
                ]
            );
        }

        return redirect()->back()->with('success', 'Availability updated successfully.');
    }

    public function destroy($id)
        {

            $availabilities = appointment_availabilities::findOrFail($id);
            $availabilities->delete();

            return redirect()->back()->with('success', 'appointment_availabilities deleted successfully');
        }
}
