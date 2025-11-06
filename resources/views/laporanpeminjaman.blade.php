<style>
    /* Background halaman laporan */
    body {
        background: linear-gradient(135deg, #f0f6ff, #d8ecff);
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
    }

    /* Kotak laporan utama */
    .container.mt-4 {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 25px 30px;
    }

    h3 {
        font-weight: bold;
        color: #2b2b2b;
    }

    table th, table td {
        vertical-align: middle;
    }
</style>

<div class="container mt-4">
    <h3 class="mb-3">Laporan Peminjaman Buku</h3>
    <div class="mb-3">
        <a href="{{ url('/laporanpeminjaman/print') }}" target="_blank" class="btn btn-outline-secondary">Print</a>
        <a href="{{ url('/laporanpeminjaman/pdf') }}" class="btn btn-outline-danger">PDF</a>
        <a href="{{ url('/laporanpeminjaman/excel') }}" class="btn btn-outline-success">Excel</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Kategori</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $l)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $l->nama_peminjam }}</td>
                        <td>{{ $l->judul_buku }}</td>
                        <td>{{ $l->kategori ?? '-' }}</td>
                        <td>{{ $l->tanggal_pinjam }}</td>
                        <td>{{ $l->tanggal_kembali ?? '-' }}</td>
                        <td>
                            @if($l->status == 'Dipinjam')
                                <span class="badge bg-warning text-dark">{{ $l->status }}</span>
                            @elseif($l->status == 'Dikembalikan')
                                <span class="badge bg-success">{{ $l->status }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $l->status }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Tidak ada data peminjaman ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
