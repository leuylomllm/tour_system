<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
         $stats = [
            'total_tours'    => Tour::count(),
            'total_bookings' => Booking::count(),
            'total_income'   => Booking::sum('total_price'),
        ];

        // == Booking chart data: per month ==
       // Prepare chart data: bookings per month
        $bookingsPerMonth = Booking::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');
        return view('dashboard.index', compact('stats', 'bookingsPerMonth'));
    }
}
