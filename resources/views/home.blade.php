

<!-- Bagian kanan -->
<div class="col-md-9 col-lg-10 main-content d-flex align-items-center justify-content-center position-relative">
    <!-- Background buku HD blur -->
    <div class="bg-blur"></div>

    <!-- Kotak tengah -->
    <div class="welcome-box text-center p-5 shadow-lg rounded-4">
        @if(Session::has('id'))
            <h2 class="fw-bold mb-3">Selamat Datang di Aplikasi Perpustakaan</h2>
            <p class="mt-3 fs-5">
                Kamu login sebagai:
                @if(Session::get('level') == 1)
                    <span class="badge bg-danger">Admin</span>
                @elseif(Session::get('level') == 2)
                    <span class="badge bg-warning text-dark">Petugas</span>
                @elseif(Session::get('level') == 3)
                    <span class="badge bg-success">Anggota</span>
                @elseif(Session::get('level') == 4)
                    <span class="badge bg-info text-dark">Manager</span>
                @else
                    <span class="badge bg-secondary">Tamu</span>
                @endif
            </p>
        @else
            <h2 class="fw-bold mb-3">Selamat Datang di Aplikasi Perpustakaan</h2>
            <p class="mt-3 fs-5">Silakan login terlebih dahulu untuk melanjutkan.</p>
            <a href="/login" class="btn btn-primary px-4 py-2 mt-3">Login</a>
        @endif
    </div>
</div>

<style>
    /* Latar belakang penuh dengan gambar buku */
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      background: url("{{ asset('images/p.jpeg') }}") no-repeat center center fixed;
      background-size: cover;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    

    /* Kotak tengah (blur halus + transparan) */
    .welcome-box {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(4px);
      padding: 50px 70px;
      border-radius: 15px;
      box-shadow: 0 4px 25px rgba(0,0,0,0.3);
      max-width: 700px;
      width: 90%;
      text-align: center;
      color: #333;
      transition: transform 0.3s ease;
    }

    .welcome-box:hover {
      transform: scale(1.02);
    }

    h2 {
      font-weight: 700;
      margin-bottom: 15px;
    }

    p {
      font-size: 1.1rem;
    }

    .badge {
      font-size: 1rem;
      padding: 0.6em 1em;
      border-radius: 8px;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      margin-top: 10px;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }
  </style>