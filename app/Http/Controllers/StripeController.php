<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MeasurementProfile;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StripeController extends Controller
{

public function checkout()
{
    return "cancel";
}
public function session($id)
{
    \Stripe\Stripe::setApiKey(config('stripe.sk'));

    $appointment = Appointment::where('id', $id)->first();
    $invoice = Invoice::where('appointment_id', $id)->first();
    if (!$invoice) {
        return back()->with('error', 'Invoice not found.');
    }

    $invoiceItems = InvoiceItem::where('invoice_id', $invoice->id)->first();
    if (!$invoiceItems) {
        return back()->with('error', 'Invoice items not found.');
    }
    $productname = $appointment->subject;
    $totalprice = $invoice->total_amount;

    $total = $totalprice * 100;

    $session = \Stripe\Checkout\Session::create([
        'line_items'  => [
            [
                'price_data' => [
                    'currency'     => 'LKR',
                    'product_data' => [
                        "name" => $productname,
                    ],
                    'unit_amount'  => $total,
                ],
                'quantity'   => 1,
            ],
        ],
        'mode'        => 'payment',
        'success_url' => route('success',$id),
        'cancel_url'  => route('checkout'),
    ]);

    return redirect()->away($session->url);
}
public function success($id)
{
    $appointmentdb = Appointment::find($id);

        Order::create([
            'appointment_id' => $appointmentdb->id,
            'customer_id' => $appointmentdb->customer_id,
            'tailor_id' => $appointmentdb->tailor_id,
            'subject'=> $appointmentdb->subject,
            'Payment_Method'=>"Online Payment",
        ]);

        $MeasurementProfile = MeasurementProfile::all();
        $appointment = Appointment::where('customer_id', Auth::id())->get();
        return view('pages\Appointment\CustomerAppointment', compact('appointment','MeasurementProfile'));
}

}
