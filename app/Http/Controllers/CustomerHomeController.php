<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class CustomerHomeController extends Controller
{
    /
    public function index()
    {
        $user = Auth::user();

        $upcomingBookings = Booking::with('service')
            ->where('user_id', $user->id)
            ->whereNotIn('status', ['canceled', 'completed'])
            ->whereDate('booking_date', '>=', now()->toDateString())
            ->orderBy('booking_date')
            ->orderBy('time_slot')
            ->take(5)
            ->get();

        $totalBookings = Booking::where('user_id', $user->id)->count();
      
        $featuredServices = Service::where('is_active', true)
            ->orderBy('price')
            ->take(3)
            ->get();

        return view('customer.home', compact('user', 'upcomingBookings', 'totalBookings', 'featuredServices'));
    }
}
