<?php

namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;
use App\Http\Requests\ProfileUpdateRequest;
class UserAccountManagementController extends Controller
{
    public function UserAccountManagement()
    {
        $users = User::all();
        return view('pages\User_Account_Management\UserAccountManagement', compact('users'));
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully');
    }
    public function store(Request $request){
        $request->validate([
            'FirstName' => ['required', 'string', 'max:255'],
            'LastName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        $user = User::create([
            'FirstName' => $request->FirstName,
            'LastName' => $request->LastName,
            'Phone_number' => $request->Phone_number,
            'Street' => $request->Street,
            'City' => $request->City,
            'State' => $request->State,
            'Postal_Code' => $request->Postal_Code,
            'ProfileType' => $request->ProfileType,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect()->back();
    }
    public function update(Request $request, $id)
    {
    $request->validate([
        'FirstName' => ['required', 'string', 'max:255'],
         'LastName' => ['required', 'string', 'max:255'],
         'Phone_number' => ['required', 'string', 'max:10','min:9'],
         'About_Me' => ['nullable', 'string'],
    ]);
    $user = User::findOrFail($id);
    $user->update([
        'FirstName' => $request->FirstName,
        'LastName' => $request->LastName,
        'Phone_number' => $request->Phone_number,
        'Street' => $request->Street,
        'City' => $request->City,
        'State' => $request->State,
        'Postal_Code' => $request->Postal_Code,
        'ProfileType' => $request->editProfileType,
    ]);
    return redirect()->back()->with('success', 'User updated successfully.');
}

}

