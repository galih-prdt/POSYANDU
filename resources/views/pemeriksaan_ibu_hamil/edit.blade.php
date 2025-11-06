@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4>Edit Pemeriksaan Ibu Hamil</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('pemeriksaan_ibu_hamil.update', $pemeriksaan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="ibu_hamil_id" class="form-label">Nama Ibu Hamil</label>
                        <select name="ibu_hamil_id" class="form-control" required>
                            <option value="">-- Pilih Ibu Hamil --</option>
                            @foreach ($ibuHamil as $ibu)
                                <option value="{{ $ibu->id }}"
                                    {{ $ibu->id == $pemeriksaan->ibu_hamil_id ? 'selected' : '' }}>
                                    {{ $ibu->nama_lengkap }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_periksa" class="form-label">Tanggal Periksa</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="date" name="tanggal_periksa" class="form-control"
                                value="{{ old('tanggal_periksa', $pemeriksaan->tanggal_periksa) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-calendar-date"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="usia_kehamilan" class="form-label">Usia Kehamilan (minggu)</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="number" name="usia_kehamilan" class="form-control"
                                value="{{ old('usia_kehamilan', $pemeriksaan->usia_kehamilan) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-pie-chart-fill"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tekanan_darah" class="form-label">Tekanan Darah</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="tekanan_darah" class="form-control"
                                value="{{ old('tekanan_darah', $pemeriksaan->tekanan_darah) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-activity"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="detak_jantung" class="form-label">Detak Jantung</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="detak_jantung" class="form-control"
                                value="{{ old('detak_jantung', $pemeriksaan->detak_jantung) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="berat_badan" class="form-label">Berat Badan (kg)</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="number" step="0.1" name="berat_badan" class="form-control"
                                value="{{ old('berat_badan', $pemeriksaan->berat_badan) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-scale"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keluhan" class="form-label">Keluhan</label>
                        <textarea name="keluhan" class="form-control" rows="2">{{ old('keluhan', $pemeriksaan->keluhan) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $pemeriksaan->catatan) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('pemeriksaan_ibu_hamil.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </form>
            </div>
        </div>
    </section>
@endsection
