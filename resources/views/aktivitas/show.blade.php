@include('layouts.header')

<div class="container mt-5 mb-5">
    <h2>Detail Aktivitas</h2>
    <div class="card p-3">
        <p><strong>Nama Aktivitas:</strong> {{ $aktivitas->nama_aktivitas }}</p>
        <p><strong>Deskripsi:</strong> {{ $aktivitas->deskripsi }}</p>
        <p><strong>Tanggal:</strong> {{ date('d-m-Y', strtotime($aktivitas->tanggal)) }}</p>
        <p><strong>Status:</strong> {{ $aktivitas->status == '1' ? 'Selesai' : 'Belum Selesai' }}</p>
    </div>
    <a href="{{ route('aktivitas') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@include('layouts.footer')
