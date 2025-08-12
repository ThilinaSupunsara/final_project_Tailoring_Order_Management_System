<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MeasurementProfile;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function MakeOrder($id = null){

        $appointment = Appointment::where('id', $id)->first();
        $Appointment = Appointment::where('id', $id)->get();
        $MeasurementProfile = MeasurementProfile::where('appointment_id', $id)->get();
        $appointmentAll = Appointment::findOrFail($id);
        $customer = User::where('id', $appointmentAll->customer_id)->first();
        $tailor = User::where('id', $appointmentAll->tailor_id)->first();
        $invoice = Invoice::where('appointment_id', $id)->first();
        $invoiceItems = InvoiceItem::where('invoice_id', $invoice->id)->get();
        return view('pages\Order\MakeOrder', compact('appointment', 'Appointment','MeasurementProfile','customer', 'tailor', 'invoice', 'invoiceItems'));

    }
    public function index()
    {
        $orders = Order::where('customer_id', Auth::id())->get();
        return view('pages.Order.CustomerOrder', compact('orders'));
    }
    public function store($id)
    {
        $appointmentdb = Appointment::find($id);

        Order::create([
            'appointment_id' => $appointmentdb->id,
            'customer_id' => $appointmentdb->customer_id,
            'tailor_id' => $appointmentdb->tailor_id,
            'subject'=> $appointmentdb->subject,
            'Payment_Method'=>"Cash on Delivery",
        ]);

        $MeasurementProfile = MeasurementProfile::all();
        $appointment = Appointment::where('customer_id', Auth::id())->get();
        return view('pages\Appointment\CustomerAppointment', compact('appointment','MeasurementProfile'));
    }

    public function ViewOrder($id = null){
        $ID = $id;
        $appointment = Appointment::where('id', $id)->first();
        $Appointment = Appointment::where('id', $id)->get();
        $MeasurementProfile = MeasurementProfile::where('appointment_id', $id)->get();
        $appointmentAll = Appointment::findOrFail($id);
        $customer = User::where('id', $appointmentAll->customer_id)->first();
        $tailor = User::where('id', $appointmentAll->tailor_id)->first();
        $invoice = Invoice::where('appointment_id', $id)->first();
        $invoiceItems = InvoiceItem::where('invoice_id', $invoice->id)->get();
        return view('pages\Order\ViewOrder', compact('appointment', 'Appointment','MeasurementProfile','customer', 'tailor', 'invoice', 'invoiceItems','ID'));

    }
    public function TailorOrderIndex()
    {
        $orders = Order::where('tailor_id', Auth::id())->get();
        return view('pages.Order.TailorOrder', compact('orders'));
    }
    public function TailorOrderView($id = null)
    {
        $appointment = Appointment::where('id', $id)->first();
        $Appointment = Appointment::where('id', $id)->get();
        $MeasurementProfile = MeasurementProfile::where('appointment_id', $id)->get();
        $invoice = Invoice::where('appointment_id', $id)->get();
        $order = Order::where('appointment_id', $id)->first();
        return view('pages\order\TailorOrderView', compact('appointment', 'Appointment','MeasurementProfile','invoice','order'));
    }

    public function update(Request $request, $id)
    {
         $order = Order::findOrFail($id);
                    $order->update([
                        'DeliveryDate' => $request->DeliveryDate ?: $order->DeliveryDate,
                        'Updates' => $request->Updates,
                        'status' => $request->status,
                    ]);

                $order->save();
                return redirect()->back()->with('success', 'order update successfully.');
    }

    public function Order_Delivered($id)
    {
        $ID =$id;
        $Order = Order::where('appointment_id', $id)->first();
         $order = Order::findOrFail($Order->id);
                    $order->update([
                        'status' => 'Delivered',
                    ]);

                $order->save();
                return view('pages\Feedback_and_Ratings\Feedback_and_Rating',compact('order'));
    }
}
