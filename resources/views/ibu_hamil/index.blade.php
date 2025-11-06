@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold">Data Ibu Hamil</span>
                @auth
                    @if (auth()->user()->role === 'petugas')
                        <div class="d-flex gap-2">
                            <a href="{{ route('ibu_hamil.export.pdf') }}" class="btn btn-danger">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a>
                            <a href="{{ route('ibu_hamil.create') }}" class="btn btn-info">
                                <i class="bi bi-plus"></i> Tambah Data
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
                            <th>Nama Lengkap</th>
                            <th>No KK</th>
                            <th>Tanggal Lahir</th>
                            <th>Kehamilan Ke</th>
                            <th>Tanggal Hamil</th>
                            <th>Warga</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ibuHamil as $index => $ibu)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $ibu->nama_lengkap }}</td>
                                <td>{{ $ibu->no_kk }}</td>
                                <td>{{ $ibu->tanggal_lahir }}</td>
                                <td>{{ $ibu->kehamilan_ke }}</td>
                                <td>{{ $ibu->tanggal_hamil }}</td>
                                <td>{{ $ibu->user->name ?? '-' }}</td>
                                <td>
                                    @if ($ibu->foto)
                                        <img src="{{ asset('uploads/foto_ibu/' . $ibu->foto) }}" alt="Foto Ibu"
                                            width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('ibu_hamil.edit', $ibu->id) }}" class="btn btn-sm btn-primary"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('ibu_hamil.destroy', $ibu->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('ibu_hamil.export.single', $ibu->id) }}"
                                        class="btn btn-sm btn-danger">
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
