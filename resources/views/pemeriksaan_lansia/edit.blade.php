@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header">Edit Pemeriksaan Lansia</div>
            <div class="card-body">
                <form action="{{ route('pemeriksaan_lansia.update', $pemeriksaanLansia->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="lansia_id">Nama Lansia</label>
                        <select name="lansia_id" class="form-control" required>
                            <option value="">-- Pilih Lansia --</option>
                            @foreach ($lansia as $item)
                                <option value="{{ $item->id }}"
                                    {{ $item->id == $pemeriksaanLansia->lansia_id ? 'selected' : '' }}>
                                    {{ $item->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mt-2">
                        <label for="tanggal_periksa">Tanggal Periksa</label>
                        <input type="date" name="tanggal_periksa" class="form-control"
                            value="{{ $pemeriksaanLansia->tanggal_periksa }}" required>
                    </div>

                    <div class="form-group mt-2">
                        <label for="tekanan_darah">Tekanan Darah</label>
                        <input type="text" name="tekanan_darah" class="form-control"
                            value="{{ $pemeriksaanLansia->tekanan_darah }}">
                    </div>

                    <div class="form-group mt-2">
                        <label for="gula_darah">Gula Darah</label>
                        <input type="text" name="gula_darah" class="form-control"
                            value="{{ $pemeriksaanLansia->gula_darah }}">
                    </div>

                    <div class="form-group mt-2">
                        <label for="keluhan">Keluhan</label>
                        <textarea name="keluhan" class="form-control">{{ $pemeriksaanLansia->keluhan }}</textarea>
                    </div>

                    <div class="form-group mt-2">
                        <label for="catatan">Catatan</label>
                        <textarea name="catatan" class="form-control">{{ $pemeriksaanLansia->catatan }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="bi bi-save"></i> Update
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
