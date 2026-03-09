<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Analisis Sentimen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            color: white;
            padding: 110px 0;
        }

        .hero h1 {
            font-size: 42px;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .icon {
            font-size: 40px;
        }
    </style>
</head>
<body class="bg-light">

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            Sentimen Analisis
        </a>

        <div class="ms-auto">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">
                    Login
                </a>
                <!-- <a href="{{ route('register') }}" class="btn btn-primary">
                    Daftar
                </a> -->
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    Masuk Dashboard
                </a>
            @endguest
        </div>
    </div>
</nav>

{{-- Hero Section --}}
<section class="hero text-center">
    <div class="container">
        <h1 class="fw-bold mb-3">
            Analisis Sentimen Jadi Lebih Mudah
        </h1>

        <p class="lead mb-4">
            Unggah data komentar dan lihat hasil klasifikasi secara otomatis 
            menggunakan metode SVM dan Naive Bayes.
        </p>

        @guest
            <!-- <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                🚀 Mulai Sekarang
            </a> -->
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                Ayo Mulai Sekarang
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                Buka Dashboard
            </a>
        @endguest
    </div>
</section>

{{-- Fitur --}}
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Kenapa Menggunakan Aplikasi Ini?</h2>
            <p class="text-muted">Semua proses analisis dilakukan secara otomatis</p>
        </div>

        <div class="row">

            <div class="col-md-4 mb-4">
                <div class="card feature-card p-4 text-center">
                    <div class="icon mb-3">🧹</div>
                    <h5 class="fw-bold">Proses Otomatis</h5>
                    <p class="text-muted">
                        Sistem melakukan preprocessing, pembobotan, dan klasifikasi secara otomatis.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card feature-card p-4 text-center">
                    <div class="icon mb-3">🤖</div>
                    <h5 class="fw-bold">Dua Metode AI</h5>
                    <p class="text-muted">
                        Perbandingan hasil klasifikasi menggunakan SVM dan Naive Bayes.
                    </p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card feature-card p-4 text-center">
                    <div class="icon mb-3">📈</div>
                    <h5 class="fw-bold">Hasil Lengkap</h5>
                    <p class="text-muted">
                        Menampilkan akurasi, precision, recall, dan F1-score secara jelas.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="bg-white text-center py-3 border-top">
    <small class="text-muted">
        © {{ date('Y') }} SentimenApp - Sistem Klasifikasi Sentimen
    </small>
</footer>

</body>
</html>