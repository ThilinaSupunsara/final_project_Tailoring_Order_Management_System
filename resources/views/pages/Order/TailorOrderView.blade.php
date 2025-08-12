@extends('layouts.dashboard')
@section('content')

<div class="container mt-5">
    <div style="text-align: right;">
        <button style="width: 11rem" class="btn btn-info btn-sm ml-5 mb-5" onclick="window.location.href='{{ route('Customer.invoices.Index', $appointment->id) }}'">
            <span class="glyphicon glyphicon-file"></span> Invoice
        </button>
    </div>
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

    <h4><b>Update Order</b> </h4>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div>
        <form method="POST" action="{{ route('Order.update', $order->id) }}">
            @csrf
            @method('PUT')

            @if(empty($order->DeliveryDate))
                <div class="mb-3">
                    <label for="DeliveryDate">Add Delivery Date</label>
                    <input type="date" class="form-control" id="DeliveryDate" name="DeliveryDate" value="{{ old('DeliveryDate') }}" >
                </div>

                <div class="mb-5">
                    <label for="status">Update Status</label>
                    <select class="form-select" id="status" name="status" >
                        @foreach(['Order Placed', 'Material Procured', 'Pattern Cutting', 'Stitching Started', 'Ready for Delivery', 'Out for Delivery', 'Delivered'] as $statusOption)
                            <option value="{{ $statusOption }}" {{ old('status', $order->status) === $statusOption ? 'selected' : 'Order Placed' }}>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                </div>

            @else
                <div class="mb-3">
                    <label for="Updates">Updates</label>
                    <textarea class="form-control" id="Updates" name="Updates" rows="3">{{ old('Updates', $order->Updates) }}</textarea>
                </div>

                <div class="mb-5">
                    <label for="status">Update Status</label>
                    <select class="form-select" id="status" name="status" >
                        @foreach(['Order Placed', 'Material Procured', 'Pattern Cutting', 'Stitching Started', 'Ready for Delivery', 'Out for Delivery'] as $statusOption)
                            <option value="{{ $statusOption }}" {{ old('status', $order->status) === $statusOption ? 'selected' : 'Order Placed' }}>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <button type="submit" class="btn btn-primary mb-5">Save Changes</button>
        </form>

    </div>

</div>






@endsection
