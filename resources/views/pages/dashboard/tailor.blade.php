@extends('layouts.dashboard')
@section('content')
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

    <section class="jumbotron jumbotron-fluid text-center text-white">
        <img src="{{ asset('uploads/images/LOGO.png') }}" alt="Logo" width="250" height="150">
        <div class="container">
            <p>Click to view and find your orders.</p>
            <a href="{{ route('TailorOrder.index', Auth::user()->id) }}" class="btn btn-lg" style="background-color: #a3ed8b">view</a>
        </div>
    </section>
    <div class="row">

        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-header">All Orders</div>
                <div class="metric-value">{{ $allOrdersCount ?? 0 }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-header">In Progress Orders</div>
                <div class="metric-value">{{ $inProgressOrdersCount ?? 0 }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-header">Completed Orders</div>
                <div class="metric-value">{{ $completedOrdersCount ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-md-3">
            <div class="metric-card">
                <div class="metric-header">New Messages</div>
                <div class="metric-value">{{ $unreadMessagesCount ?? 0 }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="metric-card">
                <div class="metric-header">New Appointments</div>
                <div class="metric-value">{{ $newAppointmentsCount ?? 0 }}</div>
            </div>
        </div>
    </div>
@endsection

