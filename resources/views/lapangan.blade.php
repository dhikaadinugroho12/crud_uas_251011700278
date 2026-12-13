<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Lapangan Olahraga</title>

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
            font-weight: bold;
        }

        .judul {
            background: #e9ecef;
            padding: 40px 0;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .card img {
            height: 200px;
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

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                DATA LAPANGAN OLAHRAGA
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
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
                        <a class="nav-link active" href="/data-lapangan">
                            Data Lapangan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/contact">Contact</a>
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

    <section class="judul">
        <div class="container">
            <h2>Daftar Lapangan Olahraga</h2>
            <p class="text-muted mb-0">
                Informasi lapangan olahraga yang tersedia.
            </p>
        </div>
    </section>

    <div class="container py-5">

        <div class="row">

            @forelse ($lapangans as $lapangan)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">

                        @if ($lapangan->gambar)
                            <img src="{{ asset('lapangan/' . $lapangan->gambar) }}" class="card-img-top"
                                alt="{{ $lapangan->nama_lapangan }}">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                                style="height: 200px;">
                                Tidak ada gambar
                            </div>
                        @endif

                        <div class="card-body">
                            <h5 class="card-title">
                                {{ $lapangan->nama_lapangan }}
                            </h5>

                            <p class="mb-1">
                                <strong>Jenis:</strong> {{ $lapangan->jenis }}
                            </p>

                            <p class="mb-1">
                                <strong>Lokasi:</strong> {{ $lapangan->lokasi }}
                            </p>

                            <p class="mb-0">
                                <strong>Kondisi:</strong> {{ $lapangan->kondisi }}
                            </p>
                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center">
                    <p>Belum ada data lapangan.</p>
                </div>
            @endforelse

        </div>

    </div>

    <footer class="text-center">
        <p class="mb-0">© 2026 Data Lapangan Olahraga</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
