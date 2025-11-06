@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Riwayat Pemeriksaan Ibu Hamil</span>
                @auth
                    @if (auth()->user()->role === 'petugas')
                        <div class="d-flex gap-2">
                            <a href="{{ route('pemeriksaan_ibu_hamil.export.pdf') }}" class="btn btn-danger">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a>
                            <a href="{{ route('pemeriksaan_ibu_hamil.create') }}" class="btn btn-info">
                                <i class="bi bi-plus"></i> Tambah Pemeriksaan
                            </a>
                        </div>
                    @endif
                @endauth
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Ibu</th>
                            <th>Tanggal Periksa</th>
                            <th>Usia Kehamilan (minggu)</th>
                            <th>Tekanan Darah</th>
                            <th>Detak Jantung</th>
                            <th>Berat Badan</th>
                            <th>Keluhan</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pemeriksaanIbuHamil as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->ibuHamil->nama_lengkap }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d-m-Y') }}</td>
                                <td>{{ $item->usia_kehamilan }}</td>
                                <td>{{ $item->tekanan_darah }}</td>
                                <td>{{ $item->detak_jantung }}</td>
                                <td>{{ $item->berat_badan }}</td>
                                <td>{{ $item->keluhan ?? '-' }}</td>
                                <td>{{ $item->catatan ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('pemeriksaan_ibu_hamil.edit', $item->id) }}"
                                        class="btn btn-sm btn-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('pemeriksaan_ibu_hamil.destroy', $item->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('pemeriksaan_ibu_hamil.export.single', $item->id) }}"
                                        class="btn btn-secondary btn-sm">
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
