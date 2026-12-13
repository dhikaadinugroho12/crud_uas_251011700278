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
        }

        .navbar {
            background: #20252b;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .navbar a {
            color: white;
        }

        .hero {
            background: #e9ecef;
            padding: 70px 0;
        }

        .hero img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .btn-hijau {
            background: #176b4b;
            color: white;
        }

        .btn-hijau:hover {
            background: #12563c;
            color: white;
        }

        footer {
            background: #20252b;
            color: white;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">DATA LAPANGAN OLAHRAGA</a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/data-lapangan">Data Lapangan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/login">Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4">
                    <h1>Data Lapangan Olahraga</h1>

                    <p class="text-secondary">
                        Website informasi data lapangan olahraga yang
                        berisi nama, jenis, lokasi, dan kondisi lapangan.
                    </p>

                    <a href="/data-lapangan" class="btn btn-hijau">
                        Lihat Data Lapangan
                    </a>
                </div>

                <div class="col-md-7">
                    @if ($lapangans->count() > 0 && $lapangans->first()->gambar)
                        <img src="{{ asset('lapangan/' . $lapangans->first()->gambar) }}" alt="Lapangan olahraga">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                            style="height:300px;">
                            Gambar Lapangan Olahraga
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="container mt-5">
        <h3>Selamat Datang</h3>

        <p class="text-secondary">
            Website ini dibuat untuk memberikan informasi mengenai
            berbagai lapangan olahraga. Pengunjung dapat melihat
            data lapangan berdasarkan jenis, lokasi, dan kondisinya.
        </p>
    </section>

    <footer class="text-center">
        <p class="mb-0">© 2026 Data Lapangan Olahraga</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
