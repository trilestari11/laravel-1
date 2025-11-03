<body>
    @include('layouts.header')
    <div class="container mt-5 mb-5">
        <h2>Edit Aktivitas</h2>
        <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_aktivitas" class="form-label">Nama Aktivitas</label>
                <input type="text" class="form-control" id="nama_aktivitas" name="nama_aktivitas" value="{{ $aktivitas->nama_aktivitas }}" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required>{{ $aktivitas->deskripsi }}</textarea>
            </div>
            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $aktivitas->tanggal }}" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="1" {{ $aktivitas->status == '1' ? 'selected' : '' }}>Selesai</option>
                    <option value="0" {{ $aktivitas->status == '0' ? 'selected' : '' }}>Belum Selesai</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Aktivitas</button>
        </form>
    </div>
    @include('layouts.footer')

</body>
