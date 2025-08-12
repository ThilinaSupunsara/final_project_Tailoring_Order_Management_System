<?php

namespace App\Http\Controllers;

use App\Models\FAQs;
use Illuminate\Http\Request;

class ManageFAQsController extends Controller
{
    public function ManageFAQs()
    {

        $FAQs = FAQs::all();
        return view('pages\Support_and_Help_Center\ManageFAQs', compact('FAQs'));

    }
    public function FAQs()
    {


        $faqs = FAQs::all(); 
        return view('pages\Support_and_Help_Center\FAQs', compact('faqs'));
    }


    public function store(Request $request)
    {

        FAQs::create([

            'question' => $request->question,
            'answer' => $request->answer,

    ]);


    return redirect()->back();
    }
    public function update(Request $request, $id)
    {


        $FAQs = FAQs::findOrFail($id);

        $FAQs->update([
            'question' => $request->input('question'),
            'answer' => $request->input('answer'),
        ]);

        return redirect()->back()->with('success', 'FAQ updated successfully!');
    }

    public function destroy($id)
    {

        $FAQs = FAQs::findOrFail($id);
        $FAQs->delete();


        return redirect()->back()->with('success', 'User deleted successfully');
    }

}
