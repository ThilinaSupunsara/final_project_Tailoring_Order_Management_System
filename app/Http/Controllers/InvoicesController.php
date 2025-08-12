<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MeasurementProfile;
use App\Models\Order;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;


class InvoicesController extends Controller
{
    public function Index($id = null)
    {

        $appointment = Appointment::where('id', $id)->first();
        $Appointment = Appointment::where('id', $id)->get();
        $MeasurementProfile = MeasurementProfile::where('appointment_id', $id)->get();
        $invoice = Invoice::where('appointment_id', $id)->get();
        return view('pages\invoices\TailorInvoices', compact('appointment', 'Appointment','MeasurementProfile','invoice'));
    }


    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'item_name' => ['required', 'array'],
            'item_name.*' => ['required', 'string', 'max:255'],
            'item_quantity' => ['required', 'array'],
            'item_quantity.*' => ['required', 'integer', 'min:1'],
            'item_price' => ['required', 'array'],
            'item_price.*' => ['required', 'numeric', 'min:0.01'],
            'item_total' => ['required', 'array'],
            'item_total.*' => ['required', 'numeric', 'min:0.01'],
            'taxAmount' => ['nullable', 'numeric', 'min:0'],
            'discountAmount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $invoice = Invoice::create([
            'appointment_id' => $id,
            'tax' => $validated['taxAmount'] ?? 0,
            'discount' => $validated['discountAmount'] ?? 0,
            'total_amount' => $validated['total_amount'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        $items = [];
        foreach ($validated['item_name'] as $index => $itemName) {
            $items[] = [
                'invoice_id' => $invoice->id,
                'item_name' => $itemName,
                'item_quantity' => $validated['item_quantity'][$index],
                'item_price' => $validated['item_price'][$index],
                'item_total' => $validated['item_total'][$index],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        InvoiceItem::insert($items);
        return redirect()->back()->with('success', 'Invoice created successfully.');
    }
    public function CustomerIndex($id = null)
    {
        $appointment = Appointment::findOrFail($id);
        $customer = User::where('id', $appointment->customer_id)->first();
        $tailor = User::where('id', $appointment->tailor_id)->first();
        $invoice = Invoice::where('appointment_id', $id)->first();
        $order = Order::where('appointment_id', $id)->get();
        $invoiceItems = InvoiceItem::where('invoice_id', $invoice->id)->get();
        return view('pages.invoices.CustomerInvoices', compact('customer', 'tailor', 'invoice', 'invoiceItems','order'));
    }

    public function downloadInvoice($id = null)
    {
        $appointment = Appointment::findOrFail($id);
        $customer = User::where('id', $appointment->customer_id)->first();
        $tailor = User::where('id', $appointment->tailor_id)->first();
        $invoice = Invoice::where('appointment_id', $id)->first();
        $invoiceItems = InvoiceItem::where('invoice_id', $invoice->id)->get();

        $pdf = Pdf::loadView('pages.invoices.invoice', compact('customer', 'tailor', 'invoice', 'invoiceItems'));
        return $pdf->download('invoice_' . $invoice->id . '.pdf');
    }
}
