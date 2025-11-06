<!DOCTYPE html>
<html>

<head>
    <title>Data Ibu Hamil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td,
        th {
            border: 1px solid #333;
            padding: 8px;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>Data Ibu Hamil</h2>
    <table>
        <tr>
            <th>Nama Lengkap</th>
            <td>{{ $ibuHamil->nama_lengkap }}</td>
        </tr>
        <tr>
            <th>Nomor KK</th>
            <td>{{ $ibuHamil->no_kk }}</td>
        </tr>
        <tr>
            <th>Tanggal Lahir</th>
            <td>{{ $ibuHamil->tanggal_lahir }}</td>
        </tr>
        <tr>
            <th>Kehamilan Ke</th>
            <td>{{ $ibuHamil->kehamilan_ke }}</td>
        </tr>
        <tr>
            <th>Tanggal Hamil</th>
            <td>{{ $ibuHamil->tanggal_hamil }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <td>{{ $ibuHamil->alamat }}</td>
        </tr>
    </table>
</body>

</html>
