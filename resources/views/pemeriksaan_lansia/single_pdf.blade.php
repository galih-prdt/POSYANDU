<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Pemeriksaan Lansia</title>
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

        td {
            padding: 6px;
        }

        th {
            text-align: left;
            padding: 6px;
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2>Detail Pemeriksaan Lansia</h2>

    <table>
        <tr>
            <th>Nama Lansia</th>
            <td>{{ $data->lansia->nama_lengkap ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Periksa</th>
            <td>{{ $data->tanggal_periksa }}</td>
        </tr>
        <tr>
            <th>Tekanan Darah</th>
            <td>{{ $data->tekanan_darah }}</td>
        </tr>
        <tr>
            <th>Gula Darah</th>
            <td>{{ $data->gula_darah }}</td>
        </tr>
        <tr>
            <th>Keluhan</th>
            <td>{{ $data->keluhan }}</td>
        </tr>
        <tr>
            <th>Catatan</th>
            <td>{{ $data->catatan }}</td>
        </tr>
    </table>
</body>

</html>
