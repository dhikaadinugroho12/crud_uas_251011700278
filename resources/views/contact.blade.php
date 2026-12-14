<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - Data Lapangan Olahraga</title>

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
            padding: 40px 0;
        }

        .judul h2 {
            font-weight: bold;
        }

        .contact-box {
            background: white;
            padding: 25px;
            border: 1px solid #ddd;
            border-radius: 6px;
            height: 100%;
        }

        .contact-box h4 {
            font-weight: bold;
            margin-bottom: 15px;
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
                        <a class="nav-link" href="/data-lapangan">Data Lapangan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/about">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="/contact">Kontak</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Admin Login</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <!-- Judul -->
    <section class="judul">
        <div class="container">

            <h2>Hubungi Kami</h2>

            <p class="text-secondary mb-0">
                Informasi kontak pengelola website Data Lapangan Olahraga.
            </p>

        </div>
    </section>


    <!-- Isi Kontak -->
    <section class="container my-5">

        <div class="row g-4">

            <div class="col-md-6">

                <div class="contact-box">

                    <h4>Informasi Pengelola</h4>

                    <p class="text-secondary">
                        Jika ingin mengetahui informasi lebih lanjut
                        mengenai data lapangan olahraga, silakan
                        hubungi pengelola melalui informasi berikut.
                    </p>

                    <hr>

                    <p>
                        <strong>Nama:</strong><br>
                        Dhika Adi Nugroho
                    </p>

                    <p>
                        <strong>Email:</strong><br>
                        dhikangrh9@gmail.com
                    </p>

                    <p>
                        <strong>Whatsapp:</strong><br>
                        081234567890
                    </p>

                    <p class="mb-0">
                        <strong>Website:</strong><br>
                        Data Lapangan Olahraga
                    </p>

                </div>

            </div>

            <div class="col-md-6">

                <div class="contact-box">

                    <h4>Tentang Layanan</h4>

                    <p class="text-secondary">
                        Website ini menyediakan informasi mengenai
                        berbagai lapangan olahraga, mulai dari nama
                        lapangan, jenis olahraga, lokasi, hingga
                        kondisi lapangan.
                    </p>

                    <p class="text-secondary">
                        Pengunjung dapat melihat informasi lapangan
                        secara langsung melalui halaman Data Lapangan.
                    </p>

                    <a href="/data-lapangan" class="btn btn-hijau mt-2">
                        Lihat Data Lapangan
                    </a>

                </div>

            </div>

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
