<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Lapangan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #252a2e;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 18px;
        }

        .subjudul {
            text-align: center;
            margin-bottom: 20px;
            color: #555;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #555;
            padding: 7px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #252a2e;
            color: #fff;
            text-align: center;
        }

        td.nomor {
            text-align: center;
        }

        td.gambar {
            text-align: center;
            width: 90px;
        }

        img {
            width: 75px;
            height: 55px;
        }

        .footer {
            margin-top: 15px;
            font-size: 10px;
            text-align: right;
            color: #555;
        }
    </style>
</head>

<body>

    <h2>LAPORAN DATA LAPANGAN OLAHRAGA</h2>
    <p class="subjudul">Daftar Data Lapangan Olahraga</p>

    <table>
        <thead>
            <tr>
                <th width="5%">ID</th>
                <th width="17%">Gambar</th>
                <th width="20%">Nama Lapangan</th>
                <th width="13%">Jenis</th>
                <th width="28%">Lokasi</th>
                <th width="17%">Kondisi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($lapangans as $lapangan)
                @php
                    $path = public_path('lapangan/' . $lapangan->gambar);
                    $imageData = null;

                    if ($lapangan->gambar && file_exists($path)) {
                        $imageData =
                            'data:' . mime_content_type($path) . ';base64,' . base64_encode(file_get_contents($path));
                    }
                @endphp

                <tr>
                    <td class="nomor">{{ $lapangan->id }}</td>

                    <td class="gambar">
                        @if ($imageData)
                            <img src="{{ $imageData }}" alt="Gambar Lapangan">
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

    <div class="footer">
        Total Data Lapangan: {{ $lapangans->count() }}
    </div>

</body>

</html>
