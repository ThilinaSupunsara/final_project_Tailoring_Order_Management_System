<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Order;
use App\Models\SupportRequest;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    public function index()
    {
        $user = Auth::user();


        if ($user->ProfileType == 'Admin') {
            return $this->admindash();
        } elseif ($user->ProfileType == 'Customer') {
            return $this->customerdash();
        } elseif ($user->ProfileType == 'Tailor') {
            return $this->tailordash();
        }

        
        return redirect('/login')->withErrors('Invalid user type.');
    }
    public function admindash()
    {

        $allUsers = User::count();
        $tailors = User::where('ProfileType', 'Tailor')->count();
        $customers = User::where('ProfileType', 'Customer')->count();

        $allOrders = Order::count();
        $inProgressOrders = Order::where('status', ['Material Procured', 'Pattern Cutting','Stitching Started', 'Ready for Delivery'])->count();
        $completedOrders = Order::where('status', 'Delivered')->count();

        $pendingTickets = SupportRequest::where('status', ['open', 'in_progress'])->count();
        $tailorTickets = SupportRequest::where('status', ['open', 'in_progress'])->whereHas('user', function ($query) {
            $query->where('ProfileType', 'Tailor');
        })->count();

        $customerTickets = SupportRequest::where('status', ['open', 'in_progress'])->whereHas('user', function ($query) {
            $query->where('ProfileType', 'Customer');
        })->count();

        return view('pages.dashboard.admin', compact(
            'allUsers',
            'tailors',
            'customers',
            'allOrders',
            'inProgressOrders',
            'completedOrders',
            'pendingTickets',
            'tailorTickets',
            'customerTickets'
        ));
    }



    public function customerdash()
    {
        $userId = Auth::id();
        $appointments = Appointment::where('customer_id',$userId)->get();
        $orders = Order::where('customer_id',$userId)->get();

    $unreadMessagesCount = Message::where('receiver_id', $userId)
                                  ->where('is_read', false)
                                  ->count();

    return view('pages.dashboard.customer',compact('unreadMessagesCount','orders','appointments'));
    }

    public function tailordash()
    {
        $userId = Auth::id();

        $unreadMessagesCount = Message::where('receiver_id', $userId)
                                    ->where('is_read', false)
                                    ->count();

        $allOrdersCount = Order::where('tailor_id', $userId)->count();

        $inProgressOrdersCount = Order::where('tailor_id', $userId)
                                    ->where('status', ['Material Procured', 'Pattern Cutting','Stitching Started', 'Ready for Delivery'])
                                    ->count();

        $completedOrdersCount = Order::where('tailor_id', $userId)
                                    ->where('status', 'Delivered')
                                    ->count();

        $newAppointmentsCount = Appointment::where('tailor_id', $userId)
                                            ->where('status', 'in_progress')
                                            ->count();

        return view("pages.dashboard.tailor", [
            'unreadMessagesCount' => $unreadMessagesCount,
            'allOrdersCount' => $allOrdersCount,
            'inProgressOrdersCount' => $inProgressOrdersCount,
            'completedOrdersCount' => $completedOrdersCount,
            'newAppointmentsCount' => $newAppointmentsCount,
        ]);
    }

    public function HireTailor(Request $request)
    {
        $sort = $request->input('sort');

        $users = User::where('ProfileType', 'Tailor')
            ->with('feedbacks')
            ->get()
            ->map(function ($user) {
                $user->review_count = $user->feedbacks->count();
                $user->average_rating = $user->feedbacks->avg('rating') ?? 0;
                return $user;
            });

        switch ($sort) {
            case 'highest_rating':
                $users = $users->sortByDesc('average_rating');
                break;
            case 'lowest_rating':
                $users = $users->sortBy('average_rating');
                break;
            case 'most_review':
                $users = $users->sortByDesc('review_count');
                break;
            case 'least_review':
                $users = $users->sortBy('review_count');
                break;
            default:
                $users = $users->sortBy('FirstName');
                break;
        }

        return view('pages.HireTailor.HireTailor', compact('users'));
    }
}
