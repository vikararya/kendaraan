
<div class="container">
    <h3>Tambah Driver</h3>

    <form action="{{ route('drivers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Driver</label>
            <input name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>No Telepon</label>
            <input name="phone" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
