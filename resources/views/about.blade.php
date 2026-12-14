<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - Data Lapangan Olahraga</title>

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

        .isi-about {
            padding: 55px 0;
        }

        .isi-about img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 6px;
        }

        .isi-about h3 {
            font-weight: bold;
            margin-bottom: 20px;
        }

        .isi-about p {
            line-height: 1.8;
            color: #555;
            text-align: justify;
        }

        .info-box {
            background: white;
            border: 1px solid #ddd;
            padding: 20px;
            margin-top: 20px;
            border-radius: 6px;
        }

        footer {
            background: #20252b;
            color: white;
            padding: 22px 0;
            margin-top: 30px;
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
                        <a class="nav-link active" href="/about">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Kontak</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Admin Login
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <!-- Judul -->
    <section class="judul">
        <div class="container">

            <h2>Tentang Kami</h2>

            <p class="text-secondary mb-0">
                Mengenal lebih dekat website Data Lapangan Olahraga.
            </p>

        </div>
    </section>


    <!-- Isi Tentang -->
    <section class="isi-about">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-5 mb-4">

                    <img src="{{ asset('images/backgroundlogin.jpg') }}" alt="Fasilitas olahraga">

                </div>

                <div class="col-md-7">

                    <h3>Tentang Website</h3>

                    <p>
                        Data Lapangan Olahraga merupakan website yang
                        dibuat untuk menampilkan informasi mengenai
                        berbagai lapangan olahraga.
                    </p>

                    <p>
                        Website ini menyediakan informasi berupa nama
                        lapangan, jenis olahraga, lokasi, gambar, dan
                        kondisi lapangan sehingga pengunjung dapat
                        melihat data lapangan dengan lebih mudah.
                    </p>

                    <p>
                        Selain itu, tersedia halaman admin yang
                        digunakan untuk mengelola data lapangan,
                        mulai dari menambahkan, mengubah, hingga
                        menghapus data.
                    </p>

                    <div class="info-box">

                        <h5 class="fw-bold">Tujuan Website</h5>

                        <p class="mb-0">
                            Memudahkan pengunjung dalam melihat
                            informasi lapangan olahraga serta
                            membantu pengelolaan data lapangan
                            agar lebih teratur.
                        </p>

                    </div>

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
                <a href="/data-lapangan" class="text-white text-decoration-none me-3">Data Lapangan</a>
                <a href="/contact" class="text-white text-decoration-none">Kontak</a>
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
