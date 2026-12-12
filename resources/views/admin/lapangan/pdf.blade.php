<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Lapangan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #ddd;
        }

        img {
            width: 75px;
            height: 55px;
        }
    </style>
</head>

<body>

    <h2>Laporan Data Lapangan Olahraga</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Lapangan</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($lapangans as $lapangan)
                @php
                    $path = public_path('lapangan/' . $lapangan->gambar);

                    $imageData = null;

                    if (file_exists($path)) {
                        $imageData =
                            'data:' . mime_content_type($path) . ';base64,' . base64_encode(file_get_contents($path));
                    }
                @endphp

                <tr>
                    <td>{{ $lapangan->id }}</td>

                    <td>
                        @if ($imageData)
                            <img src="{{ $imageData }}">
                        @else
                            Tidak ada gambar
                        @endif
                    </td>

                    <td>{{ $lapangan->nama_lapangan }}</td>
                    <td>{{ $lapangan->jenis }}</td>
                    <td>{{ $lapangan->lokasi }}</td>
                    <td>{{ $lapangan->kondisi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
