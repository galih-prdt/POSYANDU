<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Pemeriksaan Ibu Hamil</title>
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
    <h2>Detail Pemeriksaan Ibu Hamil</h2>

    <table>
        <tr>
            <th>Nama Ibu</th>
            <td>{{ $data->ibuHamil->nama_lengkap ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Periksa</th>
            <td>{{ $data->tanggal_periksa }}</td>
        </tr>
        <tr>
            <th>Usia Kehamilan</th>
            <td>{{ $data->usia_kehamilan }} minggu</td>
        </tr>
        <tr>
            <th>Berat Badan</th>
            <td>{{ $data->berat_badan }} kg</td>
        </tr>
        <tr>
            <th>Tekanan Darah</th>
            <td>{{ $data->tekanan_darah }}</td>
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
