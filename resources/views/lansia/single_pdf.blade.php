<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Data Lansia</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 14px;
        }

        .title {
            text-align: center;
            margin-bottom: 20px;
        }

        .content {
            margin: 0 auto;
            width: 80%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            width: 30%;
        }

        .photo {
            margin-top: 20px;
            text-align: center;
        }

        .photo img {
            max-width: 150px;
            height: auto;
        }
    </style>
</head>

<body>
    <div class="content">
        <h2 class="title">Data Lansia</h2>

        <table>
            <tr>
                <td class="label">Nama Lengkap</td>
                <td>: {{ $lansia->nama_lengkap }}</td>
            </tr>
            <tr>
                <td class="label">NIK</td>
                <td>: {{ $lansia->nik }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Lahir</td>
                <td>: {{ \Carbon\Carbon::parse($lansia->tanggal_lahir)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td>: {{ $lansia->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td>: {{ $lansia->alamat }}</td>
            </tr>
            <tr>
                <td class="label">Akun Warga</td>
                <td>: {{ $lansia->user->name ?? '-' }}</td>
            </tr>
        </table>

        @if ($lansia->foto)
            <div class="photo">
                <p>Foto Lansia:</p>
                <img src="{{ public_path('uploads/lansia/' . $lansia->foto) }}" alt="Foto Lansia">
            </div>
        @endif
    </div>
</body>

</html>
