@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold">Riwayat Pemeriksaan Balita</span>

                @auth
                    @if (auth()->user()->role === 'petugas')
                        <div class="d-flex gap-2">
                            <a href="{{ route('pemeriksaan_balita.export.pdf') }}" class="btn btn-danger">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a>
                            <a href="{{ route('pemeriksaan_balita.create') }}" class="btn btn-info">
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
                            <th>Nama Balita</th>
                            <th>Tanggal Periksa</th>
                            <th>Tinggi Badan (cm)</th>
                            <th>Berat Badan (kg)</th>
                            <th>Imunisasi</th>
                            <th>Vitamin</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pemeriksaanBalita as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->balita->nama_lengkap }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d-m-Y') }}</td>
                                <td>{{ $item->tinggi_badan }}</td>
                                <td>{{ $item->berat_badan }}</td>
                                <td>{{ $item->imunisasi ?? '-' }}</td>
                                <td>{{ $item->vitamin ?? '-' }}</td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('pemeriksaan_balita.edit', $item->id) }}"
                                        class="btn btn-sm btn-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('pemeriksaan_balita.destroy', $item->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('pemeriksaan_balita.export.single', $item->id) }}"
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
