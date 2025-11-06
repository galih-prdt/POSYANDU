<!DOCTYPE html>
<html>

<head>
    <title>Riwayat Pemeriksaan Balita</title>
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
    <h2>Riwayat Pemeriksaan Balita</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Balita</th>
                <th>Tanggal Periksa</th>
                <th>Tinggi Badan (cm)</th>
                <th>Berat Badan (kg)</th>
                <th>Imunisasi</th>
                <th>Vitamin</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pemeriksaanBalita as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->balita->nama_lengkap ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d-m-Y') }}</td>
                    <td>{{ $item->tinggi_badan }}</td>
                    <td>{{ $item->berat_badan }}</td>
                    <td>{{ $item->imunisasi ?? '-' }}</td>
                    <td>{{ $item->vitamin ?? '-' }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
