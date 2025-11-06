<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Data Pemeriksaan Lansia</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2>Data Pemeriksaan Lansia</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lansia</th>
                <th>Tanggal Periksa</th>
                <th>Tekanan Darah</th>
                <th>Gula Darah</th>
                <th>Keluhan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pemeriksaanLansia as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->lansia->nama_lengkap ?? '-' }}</td>
                    <td>{{ $item->tanggal_periksa }}</td>
                    <td>{{ $item->tekanan_darah }}</td>
                    <td>{{ $item->gula_darah }}</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->catatan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
