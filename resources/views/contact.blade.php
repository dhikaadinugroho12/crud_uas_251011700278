<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Data Lapangan Olahraga</title>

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

        .contact-box {
            background: white;
            padding: 25px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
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
                        <a class="nav-link" href="/about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/data-lapangan">Data Lapangan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/contact">Contact</a>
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
            <h2>Contact</h2>
            <p class="text-secondary mb-0">
                Informasi kontak pengelola website
            </p>
        </div>
    </section>

    <section class="container my-5">
        <div class="row">
            <div class="col-md-5">
                <div class="contact-box">
                    <h4>Hubungi Kami</h4>
                    <p class="text-secondary">
                        Jika ingin mengetahui informasi lebih lanjut
                        mengenai data lapangan olahraga, silakan
                        hubungi pengelola melalui informasi berikut.
                    </p>

                    <hr>

                    <p><strong>Nama:</strong> Dhika Adi Nugroho</p>
                    <p><strong>Email:</strong> dhikangrh9@gmail.com</p>
                    <p><strong>Website:</strong> Data Lapangan Olahraga</p>
                </div>
            </div>

            <div class="col-md-7">
                <div class="contact-box">
                    <h4>Kirim Pesan</h4>

                    <form>
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" placeholder="Masukkan email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pesan</label>
                            <textarea class="form-control" rows="4" placeholder="Tulis pesan"></textarea>
                        </div>

                        <button type="button" class="btn btn-hijau">
                            Kirim
                        </button>
                    </form>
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
