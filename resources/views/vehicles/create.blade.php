  @extends('layouts.app')


@section('content')
  <x-slot name="header">Tambah Kendaraan</x-slot>

    <div class="p-4">
        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf

            <div>
                <label>Nama</label>
                <input type="text" name="name" class="border p-2 w-full">
            </div>

            <div class="mt-2">
                <label>Tipe</label>
                <select name="type" class="border p-2 w-full">
                    <option>Angkut Orang</option>
                    <option>Angkut Barang</option>
                </select>
            </div>

            <div class="mt-2">
                <label>Plat Nomor</label>
                <input type="text" name="plate_number" class="border p-2 w-full">
            </div>

            <div class="mt-2">
                <label>Region</label>
                <input type="text" name="region" class="border p-2 w-full">
            </div>

            <div class="mt-2">
                <label>Kepemilikan</label>
<select name="ownership" class="form-control">
    <option value="company">Perusahaan</option>
    <option value="rental">Sewa</option>
</select>

            </div>

            <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        </form>
    </div>
@endsection