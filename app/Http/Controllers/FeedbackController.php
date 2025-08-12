<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function submitFeedback(Request $request ,$ID)
    {
        $order = Order::findOrFail($ID);


        $validated = $request->validate([
            'feedback' => 'required|string|max:1000',
            'rating' => 'nullable|integer|min:0|max:5',
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,bmp',],
        ]);

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $fileName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/Feedback'), $fileName);

            $validated['photo_path'] = 'uploads/Feedback/' . $fileName;
        }


        Feedback::create([
            'feedback' => $validated['feedback'],
            'rating' => $validated['rating'],
            'photo' => $validated['photo_path'] ?? null,
            'tailor_id' => $order->tailor_id,
            'customer_id' => $order->customer_id,
            'order_id' => $order->id,
        ]);

        $orders = Order::where('customer_id', Auth::id())->get();
        return view('pages.Order.CustomerOrder', compact('orders'));
    }
}
