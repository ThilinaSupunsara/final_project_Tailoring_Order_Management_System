<?php

namespace App\Http\Controllers;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HelpCenterController extends Controller
{
    public function HelpCenter()
    {
        $supportRequests = SupportRequest::where('user_id', Auth::id())->get();
        return view('\pages\Support_and_Help_Center\HelpCenter', compact('supportRequests'));
    }
    public function adminHelpCenter()
    {
        $supportRequests = SupportRequest::all();
        return view('\pages\Support_and_Help_Center\AdminHelpCenter', compact('supportRequests'));
    }

    public function store(Request $request)
    {

    $validated = $request->validate([
        'subject' => ['required', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,bmp',],
    ]);


    if ($request->hasFile('photo')) {
        $photo = $request->file('photo');
        $fileName = time() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('uploads/SupportRequest'), $fileName);

        $validated['photo_path'] = 'uploads/SupportRequest/' . $fileName;
    }


    SupportRequest::create([
        'subject' => $validated['subject'],
        'description' => $validated['description'],
        'photo' => $validated['photo_path'] ?? null,
        'user_id' => Auth::id(),
    ]);


    return redirect()->back();
}


        public function update(Request $request, $id)
            {



                $supportRequests =SupportRequest::findOrFail($id);

                    $supportRequests->update([
                        'solution' => $request->solution,
                        'status' => $request->status,


                    ]);



                $supportRequests->save();

               
                return redirect()->back();
            }


}
