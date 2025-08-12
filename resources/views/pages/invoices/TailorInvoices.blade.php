@extends('layouts.dashboard')
@section('content')

<div class="container mt-5">
    <h2 class="text-center mb-4">Order Details</h2>
    <div class="row">
        <div class="col-md-6">
            <h4>Appointment Details</h4>
            <table class="table table-striped">
                <tbody>
                    @forelse ($Appointment as $key => $details)
                        <tr>
                            <th scope="row">Customer ID</th>
                            <td>{{ $details->customer_id }}</td>
                        </tr>
                        <tr>
                            <th scope="row">subject</th>
                            <td>{{ $details->subject }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Design Preference</th>
                            <td>{{ $details->DesignPreference }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Customized Item</th>
                            <td><a href="{{ route('Customized.View',$details->Customization_Item_Id) }}">
                                View
                             </a></td>
                        </tr>
                        <tr>
                            <th scope="row">Fabric Type</th>
                            <td>{{ $details->FabriTtype }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Age</th>
                            <td>{{ $details->Age }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Quantity</th>
                            <td>{{ $details->Quantity }}</td>
                        </tr>
                        <tr>
                            <th scope="row">DesignPreference</th>
                            <td>
                                @if($details->file)
                                <img src="{{ asset($details->file) }}" style="max-width: 60rem; max-height: 25rem;">
                                @else
                                    <span>No file uploaded</span>
                                @endif
                        </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">No Appointment Details Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

      
        <div class="col-md-6">
            <h4>Measurement Details</h4>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">measurement Name</th>
                        <th scope="col">measurement Note</th>
                        <th scope="col">value</th>
                        <th scope="col">unit</th>

                    </tr>
                </thead>
                <tbody>
                    @if($Appointment->isEmpty())
                        <tr>
                            <td colspan="6">No Measurement yet.</td>
                        </tr>
                    @else
                        @foreach($MeasurementProfile as $request)
                            <tr>
                                <td>{{ $request->measurementName }}</td>
                                <td>{{ $request->measurementNote }}</td>
                                <td>{{ $request->value }}</td>
                                <td>{{ $request->unit }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@if ($invoice->isEmpty())
    <div class="container mt-5">
        <h2 class="text-center">Add Invoice</h2>
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form action="{{ route('invoices.store', ['id' => $appointment->id]) }}" method="POST" class="mt-4">
            @csrf


            <h5 class="mt-4">Item Details</h5>
            <div id="items">
                <div class="row g-3 mb-3 item-row">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="item_name[]" placeholder="Item Name" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control item-quantity" name="item_quantity[]" placeholder="Quantity" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control item-price" name="item_price[]" placeholder="Price" min="0.01" step="0.01" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control item-total" name="item_total[]" placeholder="Total" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-item"><span class="glyphicon glyphicon-trash"></span></button>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-secondary" id="addItem">Add Item</button>


            <div class="mt-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="taxAmount" class="form-label">Tax (%)</label>
                        <input type="number" class="form-control" id="taxAmount" name="taxAmount" placeholder="Enter Tax Percentage" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label for="discountAmount" class="form-label">Discount (%)</label>
                        <input type="number" class="form-control" id="discountAmount" name="discountAmount" placeholder="Enter Discount Percentage" min="0" step="0.01">
                    </div>
                </div>
            </div>


            <div class="mt-4">
                <label for="TotalAmount" class="form-label">Total Amount</label>
                <input type="text" class="form-control" id="total_amount" name="total_amount" readonly placeholder="Calculated Automatically">
            </div>

            <div class="mt-4 text-center">
                <button type="submit" class="btn btn-primary mb-5">Save Invoice</button>
            </div>
        </form>
    </div>

 @else
 <button style="width: 11rem" class="btn btn-info btn-sm ml-5 mb-5" onclick="window.location.href='{{ route('Customer.invoices.Index', $appointment->id) }}'">
    <span class="glyphicon glyphicon-file"></span> Invoice
</button>
 @endif

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const addItemButton = document.getElementById("addItem");
        const itemsContainer = document.getElementById("items");
        const totalAmountField = document.getElementById("total_amount");
        const taxField = document.getElementById("taxAmount");
        const discountField = document.getElementById("discountAmount");


        function calculateRowTotal(row) {
            const quantity = parseFloat(row.querySelector(".item-quantity").value) || 0;
            const price = parseFloat(row.querySelector(".item-price").value) || 0;
            const totalField = row.querySelector(".item-total");
            const total = quantity * price;
            totalField.value = total.toFixed(2);
        }


        function calculateOverallTotal() {
            let subtotal = 0;
            document.querySelectorAll(".item-row").forEach((row) => {
                const totalField = parseFloat(row.querySelector(".item-total").value) || 0;
                subtotal += totalField;
            });


            const tax = parseFloat(taxField.value) || 0;
            const discount = parseFloat(discountField.value) || 0;

            let total = subtotal + (subtotal * tax / 100) - (subtotal * discount / 100);
            totalAmountField.value = total.toFixed(2); // Display total with two decimal points
        }


        addItemButton.addEventListener("click", () => {
            const itemRow = `
                <div class="row g-3 mb-3 item-row">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="item_name[]" placeholder="Item Name" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control item-quantity" name="item_quantity[]" placeholder="Quantity" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control item-price" name="item_price[]" placeholder="Price" min="0.01" step="0.01" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control item-total" name="item_total[]" placeholder="Total" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-item"><span class="glyphicon glyphicon-trash"></span></button>
                    </div>
                </div>
            `;
            itemsContainer.insertAdjacentHTML("beforeend", itemRow);
        });


        itemsContainer.addEventListener("click", (event) => {
            if (event.target.classList.contains("remove-item")) {
                event.target.closest(".item-row").remove();
                calculateOverallTotal();
            }
        });


        itemsContainer.addEventListener("input", (event) => {
            if (event.target.classList.contains("item-quantity") || event.target.classList.contains("item-price")) {
                const row = event.target.closest(".item-row");
                calculateRowTotal(row);
                calculateOverallTotal();
            }
        });


        taxField.addEventListener("input", calculateOverallTotal);
        discountField.addEventListener("input", calculateOverallTotal);
    });
</script>


@endsection
