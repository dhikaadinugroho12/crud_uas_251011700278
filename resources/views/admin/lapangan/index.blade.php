<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Lapangan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            ADMIN LAPANGAN OLAHRAGA
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </nav>

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3>Data Lapangan</h3>
                <p class="text-muted">Kelola data lapangan olahraga.</p>
            </div>

            <div>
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

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table id="tabelLapangan" class="table table-bordered table-striped">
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
                                        <img src="{{ asset('lapangan/' . $lapangan->gambar) }}" width="80"
                                            height="55" style="object-fit: cover;">
                                    </td>

                                    <td>{{ $lapangan->nama_lapangan }}</td>
                                    <td>{{ $lapangan->jenis }}</td>
                                    <td>{{ $lapangan->lokasi }}</td>
                                    <td>{{ $lapangan->kondisi }}</td>

                                    <td>
                                        <a href="{{ route('admin.lapangan.edit', $lapangan->id) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.lapangan.destroy', $lapangan->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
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
