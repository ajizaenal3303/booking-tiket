<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Sistem Pemesanan Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">TiketKu</a>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Login</a></li>
                    <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Register</a></li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="py-5 text-center bg-primary text-white">
        <div class="container">
            <h1 class="display-5 fw-bold">Selamat Datang di Sistem Pemesanan Tiket</h1>
            <p class="lead">Pesan tiket perjalanan dengan mudah, cepat, dan aman.</p>
            <a href="{{ route('login') }}" class="btn btn-light btn-lg mt-3">Mulai Pesan Sekarang</a>
        </div>
    </section>

    {{-- Informasi Singkat --}}
    <section class="container my-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Pesan Tiket Online</h5>
                        <p class="card-text">Cukup login dan pilih jadwal keberangkatan, tanpa antre di loket.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Pembayaran Aman</h5>
                        <p class="card-text">Upload bukti pembayaran dan tunggu konfirmasi admin.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Cek Jadwal & Kursi</h5>
                        <p class="card-text">Pilih kursi yang kamu mau, dan lihat jadwal keberangkatan terbaru.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">© {{ date('Y') }} TiketKu - Sistem Pemesanan Tiket</p>
    </footer>

</body>
</html>
