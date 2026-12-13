<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Data Lapangan Olahraga</title>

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

        .judul {
            background: #e9ecef;
            padding: 40px 0;
        }

        .isi-about {
            padding: 50px 0;
        }

        .isi-about img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }

        footer {
            background: #20252b;
            color: white;
            padding: 20px;
            margin-top: 40px;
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
                        <a class="nav-link active" href="/about">About</a>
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

    <section class="judul">
        <div class="container">
            <h2>About</h2>
            <p class="text-secondary mb-0">
                Mengenal website Data Lapangan Olahraga
            </p>
        </div>
    </section>

    <section class="isi-about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4">
                    <img src="/images/backgroundlogin.jpg" alt="Fasilitas olahraga">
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
                        Website ini juga memiliki halaman admin yang
                        digunakan untuk mengelola data lapangan,
                        mulai dari menambahkan, mengubah, hingga
                        menghapus data.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        <p class="mb-0">© 2026 Data Lapangan Olahraga</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
