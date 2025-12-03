<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Driver;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $vehiclesCount = Vehicle::count();
        $driversCount = Driver::count();
        $bookingsCount = Booking::count();
        $approvedBookings = Booking::where('status','approved')->count();
        $pendingBookings = Booking::where('status','pending')->count();
        $rejectedBookings = Booking::where('status','rejected')->count();

        // Data untuk chart pemakaian per bulan (12 bulan terakhir)
        $months = [];
        $totals = [];
        for($i=11; $i>=0; $i--){
            $month = Carbon::now()->subMonths($i)->format('M Y');
            $count = Booking::whereMonth('date', Carbon::now()->subMonths($i)->month)
                        ->whereYear('date', Carbon::now()->subMonths($i)->year)
                        ->count();
            $months[] = $month;
            $totals[] = $count;
        }

        return view('dashboard', compact(
            'vehiclesCount',
            'driversCount',
            'bookingsCount',
            'approvedBookings',
            'pendingBookings',
            'rejectedBookings',
            'months',
            'totals'
        ));
    }
}
