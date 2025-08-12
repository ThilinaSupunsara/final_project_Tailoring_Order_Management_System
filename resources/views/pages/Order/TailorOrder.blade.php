@extends('layouts.dashboard')
@section('content')
<div class="container">
    <h2 class="text-center mb-4">Orders</h2>


    <div class="table-container">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">appointment id</th>
                    <th scope="col">Tailor Id</th>
                    <th scope="col">subject</th>
                    <th scope="col">Payment Method</th>
                    <th scope="col">Delivery Date</th>
                    <th scope="col">Updates</th>
                    <th scope="col">status</th>
                    <th scope="col" style="text-align: right">Action</th>
                </tr>
            </thead>
            <tbody>
                @if($orders->isEmpty())
                        <tr>
                            <td colspan="6">No orders yet.</td>
                        </tr>
                    @else
                    @foreach($orders as $request)
                        <tr>
                            <td>{{ $request->id }}</td>
                            <td>{{ $request->appointment_id }}</td>
                            <td>{{ $request->tailor_id }}</td>
                            <td>{{ $request->subject }}</td>
                            <td>{{ $request->Payment_Method }}</td>
                            <td>{{ $request->DeliveryDate ?? 'No Delivery Date yet'}}</td>
                            <td>{{ $request->Updates ?? 'No Updates yet'}}</td>
                            <td>
                                <span class="badge
                                    @if($request->status === 'Order Placed')  text-bg-primary
                                    @elseif($request->status === 'Material Procured') text-bg-warning
                                    @elseif($request->status === 'Pattern Cutting') text-bg-warning
                                    @elseif($request->status === 'Stitching Started') text-bg-warning
                                    @elseif($request->status === 'Ready for Delivery') text-bg-warning
                                    @elseif($request->status === 'Out for Delivery') text-bg-info
                                    @elseif($request->status === 'Delivered') text-bg-success
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                    </span>

                            </td>
                            <td style="text-align: right">
                                <button style="width: 11rem" class="btn btn-info btn-sm" onclick="window.location.href='{{ route('TailorOrderView',$request->appointment_id) }}'">
                                    <span class="glyphicon glyphicon-search"></span> view
                                </button>
                                <button class="btn btn-secondary btn-sm" style="border-radius: 50%;" onclick="window.location.href='{{ route('chat.index', $request->customer_id) }}'">
                                    <span class="glyphicon glyphicon-envelope"></span>
                                </button>
                                <button class="btn btn-secondary btn-sm" style="border-radius: 50%;" onclick="window.location.href='{{ route('users.ShowProfile',$request->customer_id) }}'">
                                    <span class="glyphicon glyphicon-eye-open"></span>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
