<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Lapangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <h4 class="mb-4">Edit Data Lapangan</h4>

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
                        <label class="form-label">Gambar Saat Ini</label><br>

                        <img src="{{ asset('lapangan/' . $lapangan->gambar) }}" width="150" class="mb-2 rounded">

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

                    <div class="mb-3">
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

                    <button type="submit" class="btn btn-success">Update</button>

                    <a href="{{ route('admin.lapangan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>
        </div>
    </div>

</body>

</html>
