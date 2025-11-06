<style>
    body {
        background: linear-gradient(135deg, #f0f7ff, #d9ebff);
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
    }

    .card {
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        background: #ffffff;
    }

    h2 {
        font-weight: bold;
        color: #2b2b2b;
    }

    .table th, .table td {
        vertical-align: middle;
    }
</style>

<div class="content">
    <div class="container-xxl mt-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="mb-3">Daftar Buku</h2>
                <a href="/databuku/form" class="btn btn-primary mb-3">Tambah Buku</a>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($buku as $b)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $b->judul }}</td>
                                <td>{{ $b->nama_penulis }}</td>
                                <td>{{ $b->nama_penerbit }}</td>
                                <td>{{ $b->tahun }}</td>
                                <td>{{ $b->stok }}</td>
                                <td>{{ $b->nama_kategori }}</td>
                                <td>
                                    @if($b->foto)
                                        <img src="{{ asset('storage/'.$b->foto) }}" width="80" class="img-thumbnail" alt="Foto Buku">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="/databuku/form/{{ $b->id }}" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="/databuku/delete/{{ $b->id }}" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Yakin mau hapus buku ini?')">Hapus</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
