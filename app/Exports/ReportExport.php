<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExport implements FromCollection, WithHeadings
{
    protected $from, $to, $vehicle, $status;

    public function __construct($from, $to, $vehicle, $status)
    {
        $this->from    = $from;
        $this->to      = $to;
        $this->vehicle = $vehicle;
        $this->status  = $status;
    }

    public function collection()
    {
        $q = Booking::with(['vehicle','user']);

        if ($this->from) $q->whereDate('date', '>=', $this->from);
        if ($this->to)   $q->whereDate('date', '<=', $this->to);
        if ($this->vehicle) $q->where('vehicle_id', $this->vehicle);
        if ($this->status)  $q->where('status', $this->status);

        return $q->get()->map(function ($b) {
            return [
                'ID'         => $b->id,
                'Pemohon'    => $b->user->name,
                'Kendaraan'  => $b->vehicle->name,
                'Tanggal'    => $b->date,
                'Status'     => $b->status,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID','Pemohon','Kendaraan','Tanggal','Status'];
    }
}
