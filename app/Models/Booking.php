<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id','vehicle_id','driver_id','destination','date','status'
    ];

    public function approvals(){
        return $this->hasMany(Approval::class);
    }


public function vehicle() {
    return $this->belongsTo(Vehicle::class);
}

public function driver() {
    return $this->belongsTo(Driver::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

}