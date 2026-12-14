<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Lapangan - Data Lapangan Olahraga</title>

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

        .detail-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
        }

        .gambar-detail {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 6px;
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
            padding: 5px 12px;
            border-radius: 4px;
            background: #dcefe5;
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

    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="/">
                DATA LAPANGAN OLAHRAGA
            </a>

            <div class="ms-auto">
                <a href="/" class="nav-link d-inline">Beranda</a>
                <a href="/data-lapangan" class="nav-link d-inline">Data Lapangan</a>
            </div>

        </div>
    </nav>

    <section class="container py-5">

        <div class="mb-4">
            <h2 class="fw-bold">Detail Lapangan</h2>
            <p class="text-secondary">
                Informasi lengkap mengenai lapangan olahraga.
            </p>
        </div>

        <div class="detail-card">

            <div class="row g-4">

                <div class="col-md-6">

                    @if ($lapangan->gambar)
                        <img src="{{ asset('lapangan/' . $lapangan->gambar) }}" class="gambar-detail"
                            alt="{{ $lapangan->nama_lapangan }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                            style="height:350px;">
                            Tidak ada gambar
                        </div>
                    @endif

                </div>

                <div class="col-md-6">

                    <h3 class="fw-bold mb-4">
                        {{ $lapangan->nama_lapangan }}
                    </h3>

                    <p class="mb-3">
                        <strong>ID Lapangan:</strong>
                        {{ $lapangan->id }}
                    </p>

                    <p class="mb-3">
                        <strong>Nama Lapangan:</strong>
                        {{ $lapangan->nama_lapangan }}
                    </p>

                    <p class="mb-3">
                        <strong>Jenis:</strong>
                        {{ $lapangan->jenis }}
                    </p>

                    <p class="mb-3">
                        <strong>Lokasi:</strong>
                        {{ $lapangan->lokasi }}
                    </p>

                    <p class="mb-4">
                        <strong>Kondisi:</strong>
                        <span class="kondisi">
                            {{ $lapangan->kondisi }}
                        </span>
                    </p>

                    <a href="{{ url('/data-lapangan') }}" class="btn btn-hijau">
                        Kembali ke Data Lapangan
                    </a>

                </div>

            </div>

        </div>

    </section>

    <footer>
        <div class="container">
            © 2026 Data Lapangan Olahraga. All rights reserved.
        </div>
    </footer>

</body>

</html>
