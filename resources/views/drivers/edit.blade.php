
<div class="container">
    <h3>Edit Driver</h3>

    <form action="{{ route('drivers.update', $driver->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Nama Driver</label>
            <input name="name" class="form-control" value="{{ $driver->name }}" required>
        </div>

        <div class="mb-3">
            <label>No Telepon</label>
            <input name="phone" class="form-control" value="{{ $driver->phone }}" required>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
