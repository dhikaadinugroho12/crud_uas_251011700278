<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Lapangan - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">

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

        .btn-success {
            background: #176b4b;
            border-color: #176b4b;
        }

        .btn-success:hover {
            background: #12563c;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .gambar-lapangan {
            width: 85px;
            height: 60px;
            object-fit: cover;
            border-radius: 3px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            ADMIN LAPANGAN OLAHRAGA
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
    </nav>

    <div class="container content">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="mb-1">Data Lapangan</h3>
                <p class="text-muted mb-0">
                    Kelola data lapangan olahraga.
                </p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.lapangan.pdf') }}" class="btn btn-danger">
                    Export PDF
                </a>

                <a href="{{ route('admin.lapangan.create') }}" class="btn btn-success">
                    + Tambah Lapangan
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card bg-white">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="tabelLapangan" class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Gambar</th>
                                <th>Nama Lapangan</th>
                                <th>Jenis</th>
                                <th>Lokasi</th>
                                <th>Kondisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($lapangans as $lapangan)
                                <tr>
                                    <td>{{ $lapangan->id }}</td>

                                    <td>
                                        <img src="{{ asset('lapangan/' . $lapangan->gambar) }}"
                                            alt="Gambar {{ $lapangan->nama_lapangan }}" class="gambar-lapangan">
                                    </td>

                                    <td>{{ $lapangan->nama_lapangan }}</td>
                                    <td>{{ $lapangan->jenis }}</td>
                                    <td>{{ $lapangan->lokasi }}</td>
                                    <td>{{ $lapangan->kondisi }}</td>

                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.lapangan.show', $lapangan->id) }}"
                                                class="btn btn-info btn-sm text-white">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.lapangan.edit', $lapangan->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.lapangan.destroy', $lapangan->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">
            Kembali ke Dashboard
        </a>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

    <script>
        new DataTable('#tabelLapangan');
    </script>

</body>

</html>
