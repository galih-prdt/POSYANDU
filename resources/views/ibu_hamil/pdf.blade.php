<!DOCTYPE html>
<html>

<head>
    <title>Data Ibu Hamil</title>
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
    <h2>Data Ibu Hamil</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Tanggal Lahir</th>
                <th>No KK</th>
                <th>Kehamilan Ke</th>
                <th>Tanggal Hamil</th>
                <th>Alamat</th>
                <th>Warga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ibuHamil as $index => $ibu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $ibu->nama_lengkap }}</td>
                    <td>{{ \Carbon\Carbon::parse($ibu->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $ibu->no_kk }}</td>
                    <td>{{ $ibu->kehamilan_ke }}</td>
                    <td>{{ \Carbon\Carbon::parse($ibu->tanggal_hamil)->format('d-m-Y') }}</td>
                    <td>{{ $ibu->alamat }}</td>
                    <td>{{ $ibu->user->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
