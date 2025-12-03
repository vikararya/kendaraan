  @extends('layouts.app')


@section('content')
  <x-slot name="header">Edit Kendaraan</x-slot>

    <div class="p-4">
        <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label>Nama</label>
                <input type="text" name="name" class="border p-2 w-full" value="{{ $vehicle->name }}">
            </div>

            <div class="mt-2">
                <label>Tipe</label>
                <select name="type" class="border p-2 w-full">
                    <option {{ $vehicle->type=='Angkut Orang'?'selected':'' }}>Angkut Orang</option>
                    <option {{ $vehicle->type=='Angkut Barang'?'selected':'' }}>Angkut Barang</option>
                </select>
            </div>

            <div class="mt-2">
                <label>Plat Nomor</label>
                <input type="text" name="plate_number" class="border p-2 w-full" value="{{ $vehicle->plate_number }}">
            </div>

            <div class="mt-2">
                <label>Region</label>
                <input type="text" name="region" class="border p-2 w-full" value="{{ $vehicle->region }}">
            </div>

            <div class="mt-2">
                <label>Kepemilikan</label>
                <select name="ownership" class="border p-2 w-full">
                    <option {{ $vehicle->ownership=='Company'?'selected':'' }}>Perusahaan</option>
                    <option {{ $vehicle->ownership=='Rental'?'selected':'' }}>Sewa</option>
                </select>
            </div>

            <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
@endsection