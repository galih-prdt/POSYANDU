<!DOCTYPE html>
<html>

<head>
    <title>Data Balita</title>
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
    <h2>Data Balita</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Balita</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Nama Ibu</th>
                <th>No KK</th>
                <th>Alamat</th>
                <th>Warga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($balitas as $index => $balita)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $balita->nama_lengkap }}</td>
                    <td>{{ \Carbon\Carbon::parse($balita->tanggal_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $balita->nama_ibu }}</td>
                    <td>{{ $balita->no_kk }}</td>
                    <td>{{ $balita->alamat }}</td>
                    <td>{{ $balita->user->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
