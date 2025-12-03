@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h2 class="text-2xl font-bold mb-6">Dashboard Admin</h2>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white shadow rounded-lg p-4">
            <h3 class="text-gray-500 text-sm">Total Kendaraan</h3>
            <p class="text-xl font-bold">{{ $vehiclesCount }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <h3 class="text-gray-500 text-sm">Total Driver</h3>
            <p class="text-xl font-bold">{{ $driversCount }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <h3 class="text-gray-500 text-sm">Total Booking</h3>
            <p class="text-xl font-bold">{{ $bookingsCount }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <h3 class="text-gray-500 text-sm">Booking Menunggu Approval</h3>
            <p class="text-xl font-bold">{{ $pendingBookings }}</p>
        </div>
    </div>

    <!-- Ringkasan Persetujuan Booking -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white shadow rounded-lg p-4">
            <h3 class="text-gray-500 text-sm">Disetujui</h3>
            <p class="text-xl font-bold text-green-600">{{ $approvedBookings }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <h3 class="text-gray-500 text-sm">Ditolak</h3>
            <p class="text-xl font-bold text-red-600">{{ $rejectedBookings }}</p>
        </div>
    </div>

    <!-- Grafik Pemakaian Kendaraan -->
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h3 class="text-lg font-semibold mb-4">Grafik Pemakaian Kendaraan (12 Bulan Terakhir)</h3>
        <canvas id="usageChart" height="120"></canvas>
    </div>

    <!-- Tabel Booking Terbaru -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4">Booking Terbaru</h3>
        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Pengguna</th>
                    <th class="border px-4 py-2">Kendaraan</th>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBookings ?? [] as $booking)
                <tr>
                    <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="border px-4 py-2">{{ $booking->user->name ?? 'N/A' }}</td>
                    <td class="border px-4 py-2">{{ $booking->vehicle->name ?? 'N/A' }}</td>
                    <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                    <td class="border px-4 py-2">
                        @if($booking->status == 'pending')
                            <span class="text-yellow-500 font-semibold">Menunggu</span>
                        @elseif($booking->status == 'approved')
                            <span class="text-green-500 font-semibold">Disetujui</span>
                        @else
                            <span class="text-red-500 font-semibold">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<!-- Chart.js Script -->
<script>
    const ctx = document.getElementById('usageChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: "Jumlah Pemakaian",
                data: {!! json_encode($totals) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1
                }
            }
        }
    });
</script>
@endsection
