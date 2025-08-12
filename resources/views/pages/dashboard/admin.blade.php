
@extends('layouts.dashboard')
@section('content')

<style>
    .jumbotron {
            background: linear-gradient(-45deg, #3b3a3a, #040404, #5d6163, #020202);
            background-size: 200% 200%;
            animation: gradient 15s ease infinite;
            height: 33vh;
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
        font-size: 1.2rem;
        font-weight: 600;
    }

    .metric-value {
        font-size: 2rem;
        font-weight: bold;
        color: #007bff;
    }

</style>
<section class="jumbotron jumbotron-fluid text-center text-white">
    <img src="{{ asset('uploads/images/LOGO.png') }}" alt="Logo" width="250" height="150">
    <div class="container">
        <p>Welcome to EASYLIFE SOLUTION</p>
    </div>
</section>

<div class="row">
    <div class="col-md-6">
        <div class="metric-card">
            <div class="metric-header">All Users</div>
            <div class="metric-value">{{ $allUsers }}</div>
            <p>Tailors: {{ $tailors }} | Customers: {{ $customers }}</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-header">All Orders</div>
            <div class="metric-value">{{ $allOrders }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-header">In Progress Orders</div>
            <div class="metric-value">{{ $inProgressOrders }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-header">Completed Orders</div>
            <div class="metric-value">{{ $completedOrders }}</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-header">Pending Support Tickets</div>
            <div class="metric-value">{{ $pendingTickets }}</div>
            <p>Tailors: {{ $tailorTickets }} | Customers: {{ $customerTickets }}</p>
        </div>
    </div>
</div>

@endsection
