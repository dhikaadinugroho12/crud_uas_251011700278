<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Lapangan Olahraga</title>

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

        .navbar .nav-link {
            color: white;
            margin-left: 15px;
        }

        .navbar .nav-link:hover {
            color: #80c9a6;
        }

        .judul {
            background: #e9ecef;
            padding: 35px 0;
        }

        .judul h2 {
            font-weight: bold;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            height: 100%;
        }

        .card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .card-body {
            padding: 18px;
        }

        .card-title {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .info {
            margin-bottom: 8px;
        }

        .btn-hijau {
            background: #176b4b;
            color: white;
            border: none;
        }

        .btn-hijau:hover {
            background: #12563c;
            color: white;
        }

        .kondisi {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            background: #dcefe5;
            color: #176b4b;
            font-size: 13px;
        }

        .pagination {
            justify-content: center;
            margin-top: 30px;
        }

        .page-item.active .page-link {
            background: #176b4b;
            border-color: #176b4b;
        }

        .page-link {
            color: #176b4b;
        }

        footer {
            background: #20252b;
            color: white;
            padding: 22px 0;
            margin-top: 40px;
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

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="/">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="/data-lapangan">Data Lapangan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/about">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Kontak</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Admin Login</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Judul Halaman -->
    <section class="judul">
        <div class="container">

            <h2>Data Lapangan Olahraga</h2>

            <p class="text-secondary mb-0">
                Berikut daftar lapangan olahraga yang tersedia.
            </p>

        </div>
    </section>

    <!-- Daftar Lapangan -->
    <section class="container py-5">

        <!-- Search -->
        <form action="{{ url('/data-lapangan') }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari nama, jenis, atau lokasi lapangan..." value="{{ request('search') }}">

                        <button type="submit" class="btn btn-hijau">
                            Cari
                        </button>

                        @if (request('search'))
                            <a href="{{ url('/data-lapangan') }}" class="btn btn-secondary">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        <div class="row g-4">

            @forelse ($lapangans as $lapangan)
                <div class="col-md-6 col-lg-4">

                    <div class="card">

                        @if ($lapangan->gambar)
                            <img src="{{ asset('lapangan/' . $lapangan->gambar) }}"
                                alt="{{ $lapangan->nama_lapangan }}">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                style="height:210px;">
                                Tidak ada gambar
                            </div>
                        @endif

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $lapangan->nama_lapangan }}
                            </h5>

                            <p class="info">
                                <strong>Lokasi :</strong>
                                {{ $lapangan->lokasi }}
                            </p>

                            <p class="info">
                                <strong>Jenis :</strong>
                                {{ $lapangan->jenis }}
                            </p>

                            <p class="info">
                                <strong>Kondisi :</strong>
                                <span class="kondisi">
                                    {{ $lapangan->kondisi }}
                                </span>
                            </p>

                            <a href="{{ route('lapangan.detail', $lapangan->id) }}" class="btn btn-hijau w-100 mt-2">
                                Lihat Detail
                            </a>

                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <h5>Data lapangan tidak ditemukan.</h5>
                    <p class="text-secondary">
                        Silakan coba kata pencarian lainnya.
                    </p>
                </div>
            @endforelse

        </div>

        <!-- Pagination -->
        @if ($lapangans->hasPages())
            <div class="mt-4">
                {{ $lapangans->links('pagination::bootstrap-5') }}
            </div>
        @endif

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
