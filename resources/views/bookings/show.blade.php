
<div class="container">
    <h3>Detail Pemesanan #{{ $booking->id }}</h3>

    <p><strong>Pemohon:</strong> {{ $booking->user->name ?? '-' }}</p>
    <p><strong>Kendaraan:</strong> {{ $booking->vehicle->name ?? '-' }}</p>
    <p><strong>Driver:</strong> {{ $booking->driver->name ?? '-' }}</p>
    <p><strong>Keperluan / Tujuan:</strong> {{ $booking->destination }}</p>
    <p><strong>Tanggal:</strong> {{ $booking->date }}</p>
    <p><strong>Status booking:</strong> {{ ucfirst($booking->status) }}</p>

    <h4>History Persetujuan</h4>
    <ul>
        @foreach ($booking->approvals as $ap)
            <li>
                Level {{ $ap->level }} —
                {{ $ap->approver->name ?? 'Unknown' }} :
                <strong>{{ ucfirst($ap->status) }}</strong>
                @if($ap->comment)
                    — "{{ $ap->comment }}"
                @endif
            </li>
        @endforeach
    </ul>

    {{-- TOMBOL approve/reject hanya muncul bila user punya pendingApproval --}}
    @if($canApprove && $pendingApproval)
        <div class="mt-4">
            <form action="{{ route('bookings.approve', $booking->id) }}" method="POST" class="d-inline">
                @csrf
                {{-- kirim id approval supaya controller tahu record mana yang diupdate --}}
                <input type="hidden" name="approval_id" value="{{ $pendingApproval->id }}">
                <button type="submit" class="btn btn-success">Approve (Level {{ $pendingApproval->level }})</button>
            </form>

            <form action="{{ route('bookings.reject', $booking->id) }}" method="POST" class="d-inline ms-2">
                @csrf
                <input type="hidden" name="approval_id" value="{{ $pendingApproval->id }}">
                <button type="submit" class="btn btn-danger">Reject</button>
            </form>

            <div class="mt-2">
                <form action="#" method="POST">
                    @csrf
                    <label>Catatan (opsional):</label>
                    <textarea name="comment" class="form-control" form="commentForm"></textarea>
                </form>
            </div>
        </div>
    @endif

    <a href="{{ route('bookings.index') }}" class="btn btn-secondary mt-4">Kembali</a>
</div>

