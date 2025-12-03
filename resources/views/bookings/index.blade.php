@extends('layouts.app')

@section('title', 'Daftar Pemesanan Kendaraan')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Pemesanan Kendaraan</h2>
        <a href="{{ route('bookings.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow">+ Tambah Pemesanan</a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">ID</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">Pemohon</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">Kendaraan</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">Tanggal</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">Status</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($bookings as $booking)
                <tr>
                    <td class="px-4 py-2">{{ $booking->id }}</td>
                    <td class="px-4 py-2">{{ $booking->user->name ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $booking->vehicle->name ?? '-' }}</td>
                    <td class="px-4 py-2">{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                    <td class="px-4 py-2">
                        @php
                            $statusColor = $booking->status == 'approved' ? 'green' : ($booking->status == 'rejected' ? 'red' : 'gray');
                        @endphp
                        <span class="inline-block px-2 py-1 rounded text-white bg-{{ $statusColor }}-500 text-sm">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-2">
                        <a href="{{ route('bookings.show', $booking->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Detail</a>
                    </td>
                </tr>
                @endforeach

                @if($bookings->isEmpty())
                <tr>
                    <td colspan="6" class="px-4 py-4 text-center text-gray-500">Belum ada pemesanan</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

</div>
@endsection
