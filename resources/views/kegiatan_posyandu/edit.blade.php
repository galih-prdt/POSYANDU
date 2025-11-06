@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4>Edit Kegiatan Posyandu</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('kegiatan_posyandu.update', $kegiatanPosyandu->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" class="form-control" required
                            value="{{ old('nama_kegiatan', $kegiatanPosyandu->nama_kegiatan) }}">
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_kegiatan" class="form-label">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal_kegiatan" class="form-control" required
                            value="{{ old('tanggal_kegiatan', $kegiatanPosyandu->tanggal_kegiatan) }}">
                    </div>

                    <div class="mb-3">
                        <label for="lokasi" class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" required
                            value="{{ old('lokasi', $kegiatanPosyandu->lokasi) }}">
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $kegiatanPosyandu->deskripsi) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('kegiatan_posyandu.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </section>
@endsection
