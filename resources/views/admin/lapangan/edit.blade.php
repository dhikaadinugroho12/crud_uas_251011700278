<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Lapangan</title>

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
            max-width: 850px;
            padding-top: 35px;
            padding-bottom: 35px;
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

        .gambar-lapangan {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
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

        <div class="mb-4">
            <h3>Edit Data Lapangan</h3>
            <p class="text-muted mb-0">
                Perbarui informasi lapangan olahraga.
            </p>
        </div>

        <div class="card bg-white">
            <div class="card-body p-4">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.lapangan.update', $lapangan->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Gambar Saat Ini</label>
                        <div class="mb-2">
                            <img src="{{ asset('lapangan/' . $lapangan->gambar) }}"
                                alt="Gambar {{ $lapangan->nama_lapangan }}" class="gambar-lapangan">
                        </div>

                        <label class="form-label">Ganti Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lapangan</label>
                        <input type="text" name="nama_lapangan" class="form-control"
                            value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select" required>
                            <option value="">Pilih Jenis Olahraga</option>

                            @foreach (['Futsal', 'Sepak Bola', 'Basket', 'Badminton', 'Voli', 'Tenis'] as $jenis)
                                <option value="{{ $jenis }}"
                                    {{ old('jenis', $lapangan->jenis) == $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <textarea name="lokasi" class="form-control" rows="3" required>{{ old('lokasi', $lapangan->lokasi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select" required>
                            <option value="">Pilih Kondisi</option>

                            @foreach (['Baik', 'Perlu Perbaikan', 'Rusak'] as $kondisi)
                                <option value="{{ $kondisi }}"
                                    {{ old('kondisi', $lapangan->kondisi) == $kondisi ? 'selected' : '' }}>
                                    {{ $kondisi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr>

                    <button type="submit" class="btn btn-success">
                        Update Data
                    </button>

                    <a href="{{ route('admin.lapangan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>

</body>

</html>
