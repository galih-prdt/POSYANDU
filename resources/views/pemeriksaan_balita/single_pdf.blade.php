<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Pemeriksaan Balita</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td,
        th {
            padding: 6px;
            border: 1px solid #ccc;
        }

        th {
            background-color: #f0f0f0;
        }
    </style>
</head>

<body>
    <h2>Detail Pemeriksaan Balita</h2>

    <table>
        <tr>
            <th>Nama Balita</th>
            <td>{{ $data->balita->nama_lengkap ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Periksa</th>
            <td>{{ $data->tanggal_periksa }}</td>
        </tr>
        <tr>
            <th>Tinggi Badan</th>
            <td>{{ $data->tinggi_badan }} cm</td>
        </tr>
        <tr>
            <th>Berat Badan</th>
            <td>{{ $data->berat_badan }} kg</td>
        </tr>
        <tr>
            <th>Imunisasi</th>
            <td>{{ $data->imunisasi }}</td>
        </tr>
        <tr>
            <th>Vitamin</th>
            <td>{{ $data->vitamin }}</td>
        </tr>
        <tr>
            <th>Keterangan</th>
            <td>{{ $data->keterangan }}</td>
        </tr>
    </table>
</body>

</html>
