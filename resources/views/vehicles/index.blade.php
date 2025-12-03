    @extends('layouts.app')


@section('content')
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Daftar Kendaraan</h2>
    </x-slot>

    <div class="p-4">

        <a href="{{ route('vehicles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah Kendaraan
        </a>

        <table class="w-full mt-4 border">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border">Nama</th>
                    <th class="p-2 border">Tipe</th>
                    <th class="p-2 border">Plat</th>
                    <th class="p-2 border">Region</th>
                    <th class="p-2 border">Kepemilikan</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($vehicles as $v)
                    <tr>
                        <td class="border p-2">{{ $v->name }}</td>
                        <td class="border p-2">{{ $v->type }}</td>
                        <td class="border p-2">{{ $v->plate_number }}</td>
                        <td class="border p-2">{{ $v->region }}</td>
                        <td class="border p-2">{{ $v->ownership }}</td>

                        <td class="border p-2">
                            <a href="{{ route('vehicles.edit', $v) }}" class="text-blue-600">Edit</a>
                            |
                            <form action="{{ route('vehicles.destroy', $v) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus?')" class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection