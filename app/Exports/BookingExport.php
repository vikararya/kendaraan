<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;

class BookingExport implements FromCollection {
    public function __construct($from, $to){
        $this->from=$from;
        $this->to=$to;
    }

    public function collection(){
        return Booking::whereBetween('date', [$this->from, $this->to])->get();
    }
}

