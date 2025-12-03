<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// ➜ tambahkan ini
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\User;
use App\Models\Approval;
use Illuminate\Support\Facades\Auth; // di atas file controller jika belum ada


class BookingController extends Controller {

    public function index(){
        $bookings = Booking::with('vehicle','driver')->get();
        return view('bookings.index', compact('bookings'));
    }

    public function create(){
        return view('bookings.create', [
            'vehicles'=>Vehicle::all(),
            'drivers'=>Driver::all(),
            'approvers'=>User::role('approver')->get(),
        ]);
    }

    public function store(Request $r){
    $booking = Booking::create([
        'user_id'    => auth()->id(),
        'vehicle_id' => $r->vehicle_id,
        'driver_id'  => $r->driver_id,
        'destination'=> $r->destination,
        'date'       => $r->date,
    ]);

    // approval level 1
    Approval::create([
        'booking_id'  => $booking->id,
        'approver_id' => $r->approver_level1,
        'level'       => 1,
    ]);

    // approval level 2
    Approval::create([
        'booking_id'  => $booking->id,
        'approver_id' => $r->approver_level2,
        'level'       => 2,
    ]);

    return redirect()->route('bookings.index')
        ->with('success','Booking dibuat');
}

public function show(Booking $booking)
{
    // load relasi yang dibutuhkan
    $booking->load(['vehicle', 'driver', 'user', 'approvals.approver']);

    $user = Auth::user();

    // default: user tidak bisa approve
    $canApprove = false;
    $pendingApproval = null;

    if ($user) {
        // cari approval untuk booking ini yang ditugaskan ke user ini dan masih pending
        $pendingApproval = $booking->approvals()
            ->where('approver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingApproval) {
            $canApprove = true;
        }

        // Opsional: jika admin boleh mem-bypass dan approve (sesuaikan kebijakanmu)
        // if ($user->hasRole('admin')) {
        //     $canApprove = true;
        // }
    }

    return view('bookings.show', compact('booking', 'canApprove', 'pendingApproval'));
}



}
