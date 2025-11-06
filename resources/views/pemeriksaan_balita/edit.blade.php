@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Edit Pemeriksaan Balita</span>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('pemeriksaan_balita.update', $pemeriksaan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="balita_id" class="form-label">Nama Balita</label>
                        <div class="form-group position-relative has-icon-left">
                            <select name="balita_id" class="form-control" required>
                                <option value="" disabled>Pilih Balita</option>
                                @foreach ($balita as $item)
                                    <option value="{{ $item->id }}"
                                        {{ $pemeriksaan->balita_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-control-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_periksa" class="form-label">Tanggal Periksa</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="date" name="tanggal_periksa" class="form-control"
                                value="{{ $pemeriksaan->tanggal_periksa }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-calendar-date"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tinggi_badan" class="form-label">Tinggi Badan (cm)</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="number" step="0.1" name="tinggi_badan" class="form-control"
                                value="{{ $pemeriksaan->tinggi_badan }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-rulers"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="berat_badan" class="form-label">Berat Badan (kg)</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="number" step="0.1" name="berat_badan" class="form-control"
                                value="{{ $pemeriksaan->berat_badan }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-scales"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="imunisasi" class="form-label">Imunisasi</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="imunisasi" class="form-control"
                                value="{{ $pemeriksaan->imunisasi }}" placeholder="Contoh: Polio, DPT">
                            <div class="form-control-icon">
                                <i class="bi bi-eyedropper"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="vitamin" class="form-label">Vitamin</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="vitamin" class="form-control" value="{{ $pemeriksaan->vitamin }}"
                                placeholder="Contoh: Vitamin A">
                            <div class="form-control-icon">
                                <i class="bi bi-capsule"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                        <div class="form-group position-relative has-icon-left">
                            <textarea name="keterangan" class="form-control" rows="2" placeholder="Keterangan tambahan">{{ $pemeriksaan->keterangan }}</textarea>
                            <div class="form-control-icon">
                                <i class="bi bi-chat-text"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('pemeriksaan_balita.index') }}" class="btn btn-outline-danger">
                        <i class="bi bi-arrow-left"></i> Batal
                    </a>
                </form>
            </div>
        </div>
    </section>
@endsection
