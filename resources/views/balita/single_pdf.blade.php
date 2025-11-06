<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Data Balita</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        .label {
            font-weight: bold;
            width: 200px;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center;">Detail Data Balita</h2>
    <table>
        <tr>
            <td class="label">Nama Lengkap</td>
            <td>: {{ $balita->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Lahir</td>
            <td>: {{ \Carbon\Carbon::parse($balita->tanggal_lahir)->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <td class="label">Jenis Kelamin</td>
            <td>: {{ $balita->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        </tr>
        <tr>
            <td class="label">Nama Ibu</td>
            <td>: {{ $balita->nama_ibu }}</td>
        </tr>
        <tr>
            <td class="label">No. KK</td>
            <td>: {{ $balita->no_kk }}</td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td>: {{ $balita->alamat }}</td>
        </tr>
        <tr>
            <td class="label">Nama Wali</td>
            <td>: {{ $balita->user->name }}</td>
        </tr>
    </table>
</body>

</html>
