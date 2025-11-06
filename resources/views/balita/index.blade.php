@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold">Daftar Balita</span>

                @auth
                    @if (auth()->user()->role === 'petugas')
                        <div class="d-flex gap-2">
                            <a href="{{ route('balita.export.pdf') }}" class="btn btn-danger">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a>
                            <a href="{{ route('balita.create') }}" class="btn btn-info">
                                <i class="bi bi-plus"></i> Tambah Balita
                            </a>
                        </div>
                    @endif
                @endauth
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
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
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($balitas as $index => $balita)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $balita->nama_lengkap }}</td>
                                <td>{{ \Carbon\Carbon::parse($balita->tanggal_lahir)->format('d-m-Y') }}</td>
                                <td>
                                    @if ($balita->jenis_kelamin == 'L')
                                        <span class="badge bg-primary">Laki-laki</span>
                                    @elseif ($balita->jenis_kelamin == 'P')
                                        <span class="badge bg-warning">Perempuan</span>
                                    @else
                                        <span class="badge bg-secondary">Unknown</span>
                                    @endif
                                </td>
                                <td>{{ $balita->nama_ibu }}</td>
                                <td>{{ $balita->no_kk }}</td>
                                <td>{{ $balita->alamat }}</td>
                                <td>{{ $balita->user->name ?? '-' }}</td>
                                <td>
                                    @if ($balita->foto)
                                        <img src="{{ asset('uploads/foto_balita/' . $balita->foto) }}" alt="Foto Balita"
                                            width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('balita.edit', $balita->id) }}" class="btn btn-sm btn-primary"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('balita.destroy', $balita->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus data balita ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('balita.export.single', $balita->id) }}"
                                        class="btn btn-sm btn-secondary" title="Export PDF Per Data">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
