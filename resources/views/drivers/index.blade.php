@extends('layouts.app')

@section('title', 'Daftar Driver')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Driver</h2>
        <a href="{{ route('drivers.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">Tambah Driver</a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">ID</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">Nama</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">Telepon</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($drivers as $d)
                <tr>
                    <td class="px-4 py-2">{{ $d->id }}</td>
                    <td class="px-4 py-2">{{ $d->name }}</td>
                    <td class="px-4 py-2">{{ $d->phone }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('drivers.edit', $d->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</a>
                        <form action="{{ route('drivers.destroy', $d->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus driver ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($drivers->isEmpty())
                <tr>
                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada driver</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

</div>
@endsection
