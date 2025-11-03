<body>
    @include('layouts.header')
    <div class="container mt-5 mb-5">
       <h2>Data Aktivitas</h2>
       <table class="table table-bordered" border=1>
            <thead>
                <tr>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->status == '1' ? 'Selesai' : 'Belum Selesai' }}</td>
                </tr>
                @endforeach
            </tbody>
       </table>
    @include('layouts.footer')

</body>
