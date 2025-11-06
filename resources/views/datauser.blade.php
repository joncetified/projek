<style>
    body {
        background: linear-gradient(135deg, #f0f7ff, #d9ebff);
        min-height: 100vh;
        font-family: 'Segoe UI', sans-serif;
    }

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
</style>

<div class="container mt-4">
    <h3>Data User</h3>
    <a href="/datauser/form" class="btn btn-primary mb-3">+ Tambah User</a>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->nama_level ?? '-' }}</td>
                <td>
                    <a href="/datauser/edit/{{ $u->id }}" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/datauser/delete/{{ $u->id }}" class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin mau hapus user ini?')">Hapus</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
