<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::all();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $r)
    {
        Vehicle::create($r->validate([
            'name' => 'required',
            'type' => 'required',
            'plate_number' => 'required',
            'region' => 'required',
            'ownership' => 'required',
        ]));

        return redirect()->route('vehicles.index')->with('success', 'Vehicle created');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $r, Vehicle $vehicle)
    {
        $vehicle->update($r->validate([
            'name' => 'required',
            'type' => 'required',
            'plate_number' => 'required',
            'region' => 'required',
            'ownership' => 'required',
        ]));

        return redirect()->route('vehicles.index')->with('success', 'Updated!');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Deleted!');
    }
}
