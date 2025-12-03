<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BookingsExport implements FromCollection, WithHeadings
{
    protected $from, $to, $vehicle_id, $status;

    public function __construct($from, $to, $vehicle_id, $status)
    {
        $this->from = $from;
        $this->to = $to;
        $this->vehicle_id = $vehicle_id;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Booking::with('vehicle','driver','user');

        if ($this->from && $this->to) {
            $query->whereBetween('date', [$this->from, $this->to]);
        }

        if ($this->vehicle_id) {
            $query->where('vehicle_id', $this->vehicle_id);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->get()->map(function($b){
            return [
                'ID' => $b->id,
                'Pemohon' => $b->user->name,
                'Kendaraan' => $b->vehicle->name,
                'Driver' => $b->driver->name,
                'Tujuan' => $b->destination,
                'Tanggal' => $b->date,
                'Status' => $b->status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Pemohon',
            'Kendaraan',
            'Driver',
            'Tujuan',
            'Tanggal',
            'Status'
        ];
    }
}
