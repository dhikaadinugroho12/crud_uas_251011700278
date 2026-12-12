<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Lapangan Olahraga</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">DATA LAPANGAN OLAHRAGA</a>

            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                Admin Login
            </a>
        </div>
    </nav>

    <div class="container py-5">

        <div class="text-center mb-5">
            <h2>Daftar Lapangan Olahraga</h2>
            <p class="text-muted">Informasi lapangan olahraga yang tersedia.</p>
        </div>

        <div class="row">

            @forelse ($lapangans as $lapangan)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">

                        <img src="{{ asset('lapangan/' . $lapangan->gambar) }}" class="card-img-top"
                            style="height: 200px; object-fit: cover;">

                        <div class="card-body">
                            <h5 class="card-title">{{ $lapangan->nama_lapangan }}</h5>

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

</body>

</html>
