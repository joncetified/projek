<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Peminjaman Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            @page { margin: 20mm; }
            body { font-size: 12pt; }
            .no-print { display: none; }
            .btn, a { display: none !important; }
        }
        body {
            font-family: "Times New Roman", serif;
            background: #fff;
            color: #000;
        }
        h3 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body onload="window.print()">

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

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
