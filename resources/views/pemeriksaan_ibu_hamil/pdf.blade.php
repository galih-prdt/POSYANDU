<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Data Pemeriksaan Ibu Hamil</title>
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
            background-color: #eee;
        }
    </style>
</head>

<body>
    <h2>Data Pemeriksaan Ibu Hamil</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Ibu</th>
                <th>Tanggal Periksa</th>
                <th>Usia Kehamilan</th>
                <th>Tekanan Darah</th>
                <th>Detak Jantung</th>
                <th>Berat Badan</th>
                <th>Keluhan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pemeriksaanIbuHamil as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->ibuHamil->nama_lengkap ?? '-' }}</td>
                    <td>{{ $item->tanggal_periksa }}</td>
                    <td>{{ $item->usia_kehamilan }} minggu</td>
                    <td>{{ $item->tekanan_darah }}</td>
                    <td>{{ $item->detak_jantung }}</td>
                    <td>{{ $item->berat_badan }} kg</td>
                    <td>{{ $item->keluhan }}</td>
                    <td>{{ $item->catatan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
