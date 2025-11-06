@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Edit Data Ibu Hamil</span>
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

                <form action="{{ route('ibu_hamil.update', $ibuHamil->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Warga</label>
                        <div class="form-group position-relative has-icon-left">
                            <select name="user_id" class="form-control" required>
                                <option value="" disabled>Pilih Warga</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $ibuHamil->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-control-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="nama_lengkap" class="form-control"
                                value="{{ old('nama_lengkap', $ibuHamil->nama_lengkap) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="no_kk" class="form-label">No KK</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="no_kk" class="form-control"
                                value="{{ old('no_kk', $ibuHamil->no_kk) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-card-list"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $ibuHamil->tanggal_lahir) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-calendar-date"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kehamilan_ke" class="form-label">Kehamilan Ke</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="number" name="kehamilan_ke" class="form-control"
                                value="{{ old('kehamilan_ke', $ibuHamil->kehamilan_ke) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-list-ol"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_hamil" class="form-label">Tanggal Hamil</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="date" name="tanggal_hamil" class="form-control"
                                value="{{ old('tanggal_hamil', $ibuHamil->tanggal_hamil) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-calendar-heart"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <div class="form-group position-relative has-icon-left">
                            <textarea name="alamat" class="form-control" required>{{ old('alamat', $ibuHamil->alamat) }}</textarea>
                            <div class="form-control-icon">
                                <i class="bi bi-house-door"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Ibu</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <div class="form-control-icon">
                                <i class="bi bi-image"></i>
                            </div>
                        </div>

                        @if ($ibuHamil->foto)
                            <div class="mt-2">
                                <small>Foto saat ini:</small><br>
                                <img src="{{ asset('uploads/foto_ibu/' . $ibuHamil->foto) }}" width="100"
                                    alt="Foto Ibu Hamil">
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('ibu_hamil.index') }}" class="btn btn-outline-danger">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </form>
            </div>
        </div>
    </section>
@endsection
