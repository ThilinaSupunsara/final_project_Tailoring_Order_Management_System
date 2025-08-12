@extends('layouts.dashboard')

@section('content')

<section class="jumbotron jumbotron-fluid text-center text-white">
    <img src="{{ asset('uploads/images/LOGO.png') }}" alt="Logo" width="250" height="150">
    <div class="container">
        <p>Click to hire a tailor and find your preferred tailor.</p>
        <a href="{{ route('customer.HireTailor') }}" class="btn btn-lg" style="background-color: #a3ed8b">Hire a Tailor</a>
    </div>
</section>

<div class="row">
    <div class="col-md-6">
        <div class="metric-card">
            <div class="metric-header">Appointment Status</div>
            @if($appointments->isEmpty())
                <p class="text-center">No appointments available.</p>
            @else
                <ul class="list-group">
                    @foreach($appointments as $appointment)
                        <li class="list-group-item">
                            <span class="badge
                            @if($appointment->status === 'in_progress') text-bg-primary
                            @elseif($appointment->status === 'Reject') text-bg-warning
                            @elseif($appointment->status === 'Accept') text-bg-success
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                        </span>
                        {{ $appointment->id }} -  {{ $appointment->subject }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="metric-card">
            <div class="metric-header">Orders Status</div>
            @if($orders->isEmpty())
                <p class="text-center">No orders available.</p>
            @else
                <ul class="list-group">
                    @foreach($orders as $order)
                        <li class="list-group-item">
                        <span class="badge
                            @if($order->status === 'Order Placed')  text-bg-primary
                            @elseif($order->status === 'Material Procured') text-bg-warning
                            @elseif($order->status === 'Pattern Cutting') text-bg-warning
                            @elseif($order->status === 'Stitching Started') text-bg-warning
                            @elseif($order->status === 'Ready for Delivery') text-bg-warning
                            @elseif($order->status === 'Out for Delivery') text-bg-info
                            @elseif($order->status === 'Delivered') text-bg-success
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                        </span>
                        {{ $order->id }} -  {{ $order->subject }}

                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>


<div class="row">
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-header">New Messages</div>
            <div class="metric-value">{{ $unreadMessagesCount }}</div>

        </div>
    </div>
</div>
<style>
    .jumbotron {
            background: linear-gradient(-45deg, #3b3a3a, #040404, #5d6163, #020202);
            background-size: 200% 200%;
            animation: gradient 15s ease infinite;
            height: 40vh;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        .navbar-nav > li > a:hover {
        background-color: #333333;
        }

        .metric-card {
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: white;
        padding: 20px;
        margin: 15px 0;
    }

    .metric-header {
        font-size: 1.5rem;
        font-weight: 600;
    }

    .metric-value {
        font-size: 2rem;
        font-weight: bold;
        color: #007bff;
    }
</style>
@endsection
