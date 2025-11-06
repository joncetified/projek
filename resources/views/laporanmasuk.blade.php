<style>
    /* Tambahkan styling background hanya untuk halaman laporan */
    body {
        background: linear-gradient(135deg, #f0f4ff, #dceeff);
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
    }

    .container.mt-4 {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        padding: 25px;
    }

    h3 {
        font-weight: bold;
        color: #333;
    }
</style>

<div class="container mt-4">
    <h3>Laporan Buku Masuk</h3>
    <div class="mb-3">
        <a href="{{ url('/laporanmasuk/print') }}" target="_blank" class="btn btn-outline-secondary">Print</a>
        <a href="{{ url('/laporanmasuk/pdf') }}" class="btn btn-outline-danger">PDF</a>
        <a href="{{ url('/laporanmasuk/excel') }}" class="btn btn-outline-success">Excel</a>
    </div>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Tanggal Masuk</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporan as $l)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $l->judul }}</td>
                <td>{{ $l->nama_penulis }}</td>
                <td>{{ $l->tanggal_masuk }}</td>
                <td>{{ $l->jumlah }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


