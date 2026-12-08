<?php

namespace App\Http\Controllers;

use App\Models\HotelBooking;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'total' => HotelBooking::count(),
            'confirmed' => HotelBooking::where('status', HotelBooking::CONFIRMED)->count(),
            'attention' => HotelBooking::whereIn('status', [HotelBooking::UNKNOWN, HotelBooking::PROCESSING])->count(),
            'value' => HotelBooking::where('status', HotelBooking::CONFIRMED)->sum('price'),
            'users' => User::where('is_admin', 0)->count(),
            'bookings' => HotelBooking::latest('id')->paginate(20),
        ]);
    }
}
