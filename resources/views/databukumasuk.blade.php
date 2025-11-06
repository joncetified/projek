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
                <h2 class="mb-3">Data Buku Masuk</h2>
                <a href="/datamasuk/form" class="btn btn-primary mb-3">Tambah Data Masuk</a>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Jumlah</th>
                                <th>Tanggal Masuk</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @php $no = 1; @endphp
                        @foreach($data as $d)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $d->judul }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td>{{ $d->tanggal_masuk }}</td>
                                <td>
                                    <a href="/datamasuk/form/{{ $d->id }}" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="/datamasuk/hapus/{{ $d->id }}"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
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
