<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::all();
        return view('drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('drivers.create');
    }

    public function store(Request $r)
    {
        Driver::create([
            'name' => $r->name,
            'phone' => $r->phone,
        ]);

        return redirect()->route('drivers.index')->with('success', 'Driver berhasil ditambahkan');
    }

    public function edit(Driver $driver)
    {
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $r, Driver $driver)
    {
        $driver->update([
            'name' => $r->name,
            'phone' => $r->phone,
        ]);

        return redirect()->route('drivers.index')->with('success', 'Driver berhasil diupdate');
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return redirect()->route('drivers.index')->with('success', 'Driver berhasil dihapus');
    }
}
