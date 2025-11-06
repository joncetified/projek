<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Aplikasi Perpustakaan</title>
  <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

  <style>
    /* Bungkus semua konten agar efek blur tidak kena form */
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
      position: relative;
      overflow: hidden;
    }

    /* Layer background dengan blur */
    .bg-blur {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("{{ asset('images/OIP (3).jpeg') }}") no-repeat center center fixed;
      background-size: cover;
      filter: blur(10px) brightness(0.7);
      transform: scale(1.05); /* biar tidak muncul garis tepi blur */
      z-index: 0;
    }

    /* Konten utama */
    .content {
      position: relative;
      z-index: 1;
    }

    .card {
      background: rgba(255, 255, 255, 0.92);
      border: none;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      backdrop-filter: blur(5px);
    }

    .card-body h4 {
      font-weight: 600;
      color: #333;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
      border-radius: 8px;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }

    .alert {
      border-radius: 8px;
    }

    a {
      color: #007bff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <!-- Layer background blur -->
  <div class="bg-blur"></div>

  <!-- Form login -->
  <div class="content col-md-4">
    <div class="card shadow">
      <div class="card-body">
        <h4 class="text-center mb-4">Login</h4>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan email" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
          </div>

          <div class="d-grid mb-3">
            <button type="submit" class="btn btn-primary">Login</button>
          </div>

          <p class="text-center mb-0">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar di sini</a>
          </p>
        </form>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
