<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Feedback;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{

    public function profile()
    {
        $users = User::all();
        $Portfolio = Portfolio::where('user_id', Auth::id())->get();

        $feedbacks = Feedback::with('customer')->where('tailor_id', Auth::id())->get();
        return view('profile\profile', compact('users','Portfolio','feedbacks'));

    }
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function ShowProfile($id)
    {

        $users = User::findOrFail($id);

        $Portfolio = Portfolio::where('user_id', $users->id)->get();

        $feedbacks = Feedback::with('customer')->where('tailor_id', $id)->get();
        return view('profile\ShowProfile', compact('users','Portfolio','feedbacks'));
    }


    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }


    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }






    public function updatePhoto(Request $request)
    {
        $user = Auth::user();


        $request->validate([
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,bmp',],
            'cover_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,bmp',],
        ]);

        if ($request->hasFile('profile_picture')) {
            $photo = $request->file('profile_picture');
            $fileName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/profile_pictures'), $fileName);
            $request->user()->profile_picture = 'uploads/profile_pictures/' . $fileName;
        }

        if ($request->hasFile('cover_photo')) {
            $photo = $request->file('cover_photo');
            $fileName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/cover_photos'), $fileName);
            $request->user()->cover_photo = 'uploads/cover_photos/' . $fileName;
        }


        $request->user()->save();

        return redirect()->back()->with('success', 'Profile photo and cover photo updated successfully!');
    }

}
