
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Data Lapangan Olahraga</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            color: #252525;
        }

        .navbar {
            background: #20252b;
            padding: 15px 0;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
            font-size: 21px;
        }

        .navbar-brand:hover,
        .navbar .nav-link:hover {
            color: #80c9a6;
        }

        .navbar .nav-link {
            color: white;
            margin-left: 15px;
        }

        .hero {
            position: relative;
            min-height: 350px;
            display: flex;
            align-items: center;
            color: white;
            background: #333;
        }

        .hero img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.55;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            padding-top: 65px;
            padding-bottom: 65px;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: bold;
        }

        .btn-hijau {
            background: #176b4b;
            color: white;
            padding: 10px 22px;
            border: none;
        }

        .btn-hijau:hover {
            background: #12563c;
            color: white;
        }

        .judul-section {
            font-weight: bold;
            margin-bottom: 25px;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            height: 100%;
        }

        .card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .card-body {
            padding: 18px;
        }

        .card-title {
            font-weight: bold;
            font-size: 19px;
        }

        .info {
            margin-bottom: 7px;
        }

        footer {
            background: #20252b;
            color: white;
            padding: 22px 0;
            margin-top: 50px;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 30px;
            }

            .hero {
                min-height: 300px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="/">
                DATA LAPANGAN OLAHRAGA
            </a>

            <button class="navbar-toggler bg-light" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/data-lapangan">Data Lapangan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/about">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Kontak</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/login">Admin Login</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <!-- Hero -->
    <section class="hero">

        @if ($lapangans->count() > 0 && $lapangans->first()->gambar)
            <img src="{{ asset('lapangan/' . $lapangans->first()->gambar) }}"
                alt="Lapangan olahraga">
        @endif

        <div class="container hero-content">

            <h1>Data Lapangan Olahraga</h1>

            <p class="fs-5">
                Informasi lengkap mengenai berbagai lapangan olahraga
                yang dapat menjadi pilihan Anda.
            </p>

            <a href="/data-lapangan" class="btn btn-hijau mt-2">
                Lihat Data Lapangan
            </a>

        </div>
    </section>


    <!-- Data Lapangan -->
    <section class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3 class="judul-section mb-0">
                Data Lapangan Olahraga
            </h3>

            <a href="/data-lapangan" class="btn btn-hijau">
                Lihat Semua
            </a>

        </div>

        <div class="row g-4">

            @forelse ($lapangans->take(3) as $lapangan)

                <div class="col-md-4">

                    <div class="card">

                        @if ($lapangan->gambar)
                            <img src="{{ asset('lapangan/' . $lapangan->gambar) }}"
                                alt="{{ $lapangan->nama_lapangan }}">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                style="height:190px;">
                                Tidak ada gambar
                            </div>
                        @endif

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $lapangan->nama_lapangan }}
                            </h5>

                            <p class="info">
                                Lokasi : {{ $lapangan->lokasi }}
                            </p>

                            <p class="info">
                                Jenis : {{ $lapangan->jenis }}
                            </p>

                            <p class="info">
                                Kondisi : {{ $lapangan->kondisi }}
                            </p>

                            <a href="/data-lapangan"
                                class="btn btn-hijau w-100 mt-2">
                                Lihat Data
                            </a>

                        </div>
                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <p>Belum ada data lapangan olahraga.</p>
                </div>

            @endforelse

        </div>
    </section>


    <!-- Footer -->
    <footer>
        <div class="container d-flex justify-content-between flex-wrap">

            <p class="mb-0">
                © 2026 Data Lapangan Olahraga. All rights reserved.
            </p>

            <div>
                <a href="/" class="text-white text-decoration-none me-3">Beranda</a>
                <a href="/about" class="text-white text-decoration-none me-3">Tentang</a>
                <a href="/contact" class="text-white text-decoration-none">Kontak</a>
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
