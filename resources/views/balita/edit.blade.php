@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Edit Data Balita</span>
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

                <form action="{{ route('balita.update', $balita->id) }}" method="POST" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Warga (Orang Tua)</label>
                        <div class="form-group position-relative has-icon-left">
                            <select name="user_id" class="form-control" required>
                                <option value="" disabled>Pilih Warga</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $balita->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} - {{ $user->email }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-control-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Balita</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Balita"
                                value="{{ old('nama_lengkap', $balita->nama_lengkap) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $balita->tanggal_lahir) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-calendar-date"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <div class="form-group position-relative has-icon-left">
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="L" {{ $balita->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki
                                </option>
                                <option value="P" {{ $balita->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan
                                </option>
                            </select>
                            <div class="form-control-icon">
                                <i class="bi bi-gender-ambiguous"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_ibu" class="form-label">Nama Ibu</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="nama_ibu" class="form-control" placeholder="Nama Ibu"
                                value="{{ old('nama_ibu', $balita->nama_ibu) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-person-hearts"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="no_kk" class="form-label">Nomor Kartu Keluarga (KK)</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="no_kk" class="form-control" placeholder="Nomor KK"
                                value="{{ old('no_kk', $balita->no_kk) }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-card-heading"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="text" name="alamat" class="form-control" placeholder="Alamat"
                                value="{{ old('alamat', $balita->alamat) }}" required>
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

                        @if ($balita->foto)
                            <div class="mt-2">
                                <small>Foto saat ini:</small><br>
                                <img src="{{ asset('uploads/foto_balita/' . $balita->foto) }}" width="100"
                                    alt="Foto Balita">
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('balita.index') }}" class="btn btn-outline-danger">
                        <i class="bi bi-arrow-left"></i> Batal
                    </a>
                </form>
            </div>
        </div>
    </section>
@endsection
