<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortfolioController extends Controller
{
    public function AddPortfolio()
    {
        $Portfolio = Portfolio::where('user_id', Auth::id())->get();
        return view('pages\Portfolio\AddPortfolio', compact('Portfolio'));

    }

    public function store(Request $request)
    {

    $validated = $request->validate([
        'Title' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'PortfolioPhoto' => ['required', 'image', 'mimes:jpg,jpeg,png,bmp',],
    ]);


    if ($request->hasFile('PortfolioPhoto')) {
        $PortfolioPhoto = $request->file('PortfolioPhoto');
        $fileName = time() . '.' . $PortfolioPhoto->getClientOriginalExtension();
        $PortfolioPhoto->move(public_path('uploads/Portfolio'), $fileName);

        $validated['photo_path'] = 'uploads/Portfolio/' . $fileName;
    }


    Portfolio::create([
        'Title' => $validated['Title'],
        'description' => $validated['description'],
        'PortfolioPhoto' => $validated['photo_path'] ?? null,
        'user_id' => Auth::id(),
    ]);


    return redirect()->back();
 }

    public function destroy($id)
        {

            $Portfolio = Portfolio::findOrFail($id);
            $Portfolio->delete();

            return redirect()->back()->with('success', 'Portfolio deleted successfully');
        }
}
