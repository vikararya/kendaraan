
<div class="container">

    <h3 class="mb-3">Tambah Pemesanan Kendaraan</h3>

    <form method="POST" action="{{ route('bookings.store') }}">
        @csrf

        <div class="mb-3">
            <label>Jenis Kendaraan</label>
            <select class="form-control" name="vehicle_id" required>
                <option value="">-- Pilih Kendaraan --</option>
                @foreach ($vehicles as $v)
                <option value="{{ $v->id }}">{{ $v->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Driver</label>
            <select class="form-control" name="driver_id" required>
                <option value="">-- Pilih Driver --</option>
                @foreach ($drivers as $d)
                <option value="{{ $d->id }}">{{ $d->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pemakaian</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Keperluan</label>
<textarea class="form-control" name="destination" required></textarea>
        </div>

        <div class="mb-3">
            <label>Pilih Pihak Penyetuju Level 1</label>
            <select class="form-control" name="approver_level1" required>
                <option value="">-- Pilih Approver --</option>
                @foreach ($approvers as $ap)
                <option value="{{ $ap->id }}">{{ $ap->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Pilih Pihak Penyetuju Level 2</label>
            <select class="form-control" name="approver_level2" required>
                <option value="">-- Pilih Approver --</option>
                @foreach ($approvers as $ap)
                <option value="{{ $ap->id }}">{{ $ap->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Simpan</button>

    </form>

</div>
