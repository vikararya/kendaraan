<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// ===== WAJIB IMPORT INI =====
use App\Models\Booking;
use App\Models\Approval;

class BookingApprovalController extends Controller
{
    public function approve(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $approval = Approval::where('id', $request->approval_id)
            ->where('approver_id', auth()->id())
            ->firstOrFail();

        $approval->update([
            'status' => 'approved',
            'acted_at' => now(),
            'comment' => $request->comment,
        ]);

        // Jika tidak ada pending approval → booking approved
        if ($booking->approvals()->where('status', 'pending')->count() === 0) {
            $booking->update(['status' => 'approved']);
        }

        return back()->with('success', 'Approved.');
    }

    public function reject(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $approval = Approval::where('id', $request->approval_id)
            ->where('approver_id', auth()->id())
            ->firstOrFail();

        $approval->update([
            'status' => 'rejected',
            'acted_at' => now(),
            'comment' => $request->comment,
        ]);

        // Jika ada yang reject → booking otomatis reject
        $booking->update(['status' => 'rejected']);

        return back()->with('error', 'Rejected.');
    }
}
