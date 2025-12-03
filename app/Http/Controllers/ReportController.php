<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        return view('report.index', [
            'vehicles' => \App\Models\Vehicle::all(),
            'statuses' => ['pending','approved','rejected'],
        ]);
    }

    // Method ini harus ada
    public function export(Request $request)
    {
        return Excel::download(
            new ReportExport(
                $request->from,
                $request->to,
                $request->vehicle_id,
                $request->status
            ),
            'laporan_pemesanan.xlsx'
        );
    }
}
