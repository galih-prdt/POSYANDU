@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Tambah Ibu Hamil</span>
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

                <form action="{{ route('ibu_hamil.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Pilih Warga</label>
                        <div class="form-group position-relative has-icon-left">
                            <select name="user_id" id="user_id" class="form-control" required>
                                <option value="" disabled selected>-- Pilih Warga --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-control-icon">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control"
                                placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="no_kk" class="form-label">No KK</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="no_kk" id="no_kk" class="form-control" placeholder="Nomor KK"
                                value="{{ old('no_kk') }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-credit-card"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir') }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-calendar-date"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kehamilan_ke" class="form-label">Kehamilan Ke-</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="number" name="kehamilan_ke" id="kehamilan_ke" class="form-control" min="1"
                                placeholder="Kehamilan Ke-" value="{{ old('kehamilan_ke') }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-bag-check"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_hamil" class="form-label">Tanggal Hamil</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="date" name="tanggal_hamil" id="tanggal_hamil" class="form-control"
                                value="{{ old('tanggal_hamil') }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <div class="form-group position-relative has-icon-left">
                            <textarea name="alamat" id="alamat" class="form-control" rows="3" placeholder="Alamat" required>{{ old('alamat') }}</textarea>
                            <div class="form-control-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Balita</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <div class="form-control-icon">
                                <i class="bi bi-image"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('ibu_hamil.index') }}" class="btn btn-outline-danger">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </form>
            </div>
        </div>
    </section>
@endsection
