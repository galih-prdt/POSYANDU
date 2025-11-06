@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Daftar Pemeriksaan Lansia</span>
                @auth
                    @if (auth()->user()->role === 'petugas')
                        <div class="d-flex gap-2">
                            <a href="{{ route('pemeriksaan_lansia.export.pdf') }}" class="btn btn-danger">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a>
                            <a href="{{ route('pemeriksaan_lansia.create') }}" class="btn btn-info">
                                <i class="bi bi-plus"></i> Tambah Pemeriksaan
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
                            <th>Nama Lansia</th>
                            <th>Tanggal Periksa</th>
                            <th>Tekanan Darah</th>
                            <th>Gula Darah</th>
                            <th>Keluhan</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pemeriksaanLansia as $index => $data)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $data->lansia->nama_lengkap ?? '-' }}</td>
                                <td>{{ $data->tanggal_periksa }}</td>
                                <td>{{ $data->tekanan_darah ?? '-' }}</td>
                                <td>{{ $data->gula_darah ?? '-' }}</td>
                                <td>{{ $data->keluhan ?? '-' }}</td>
                                <td>{{ $data->catatan ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('pemeriksaan_lansia.edit', $data->id) }}"
                                        class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('pemeriksaan_lansia.destroy', $data->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('pemeriksaan_lansia.export.single', $data->id) }}"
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
