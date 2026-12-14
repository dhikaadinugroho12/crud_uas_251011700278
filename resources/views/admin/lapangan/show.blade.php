<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Lapangan - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f7;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #252a2e;
        }

        .content {
            padding: 35px 15px;
        }

        .card {
            border: 1px solid #e1e4e6;
            border-radius: 5px;
        }

        .gambar-lapangan {
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            ADMIN LAPANGAN OLAHRAGA
        </a>
    </nav>

    <div class="container content">

        <h3 class="mb-1">Detail Lapangan</h3>
        <p class="text-muted mb-4">Informasi lengkap data lapangan olahraga.</p>

        <div class="card bg-white">
            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-5">
                        <img src="{{ asset('lapangan/' . $lapangan->gambar) }}"
                            alt="Gambar {{ $lapangan->nama_lapangan }}" class="gambar-lapangan">
                    </div>

                    <div class="col-md-7">

                        <table class="table">
                            <tr>
                                <th width="35%">ID Lapangan</th>
                                <td>{{ $lapangan->id }}</td>
                            </tr>
                            <tr>
                                <th>Nama Lapangan</th>
                                <td>{{ $lapangan->nama_lapangan }}</td>
                            </tr>
                            <tr>
                                <th>Jenis</th>
                                <td>{{ $lapangan->jenis }}</td>
                            </tr>
                            <tr>
                                <th>Lokasi</th>
                                <td>{{ $lapangan->lokasi }}</td>
                            </tr>
                            <tr>
                                <th>Kondisi</th>
                                <td>{{ $lapangan->kondisi }}</td>
                            </tr>
                        </table>

                        <a href="{{ route('admin.lapangan.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <a href="{{ route('admin.lapangan.edit', $lapangan->id) }}" class="btn btn-warning">
                            Edit Data
                        </a>

                    </div>
                </div>

            </div>
        </div>

    </div>

</body>

</html>
