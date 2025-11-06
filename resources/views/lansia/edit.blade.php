@extends('v_layouts.app')

@section('content')
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4>Edit Data Lansia</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('lansia.update', $lansia->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                            value="{{ $lansia->nama_lengkap }}" required>
                    </div>

                    <div class="form-group mt-3">
                        <label for="nik">NIK</label>
                        <input type="text" class="form-control" id="nik" name="nik" maxlength="16"
                            value="{{ $lansia->nik }}" required>
                    </div>

                    <div class="form-group mt-3">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir"
                            value="{{ $lansia->tanggal_lahir }}" required>
                    </div>

                    <div class="form-group mt-3">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ $lansia->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $lansia->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group mt-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2" required>{{ $lansia->alamat }}</textarea>
                    </div>

                    <div class="form-group mt-3">
                        <label for="user_id">Warga</label>
                        <select class="form-control" id="user_id" name="user_id" required>
                            <option value="">-- Pilih Warga --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ $lansia->user_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Lansia</label>
                        <div class="form-group position-relative has-icon-left">
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <div class="form-control-icon">
                                <i class="bi bi-image"></i>
                            </div>
                        </div>

                        @if ($lansia->foto)
                            <div class="mt-2">
                                <small>Foto saat ini:</small><br>
                                <img src="{{ asset('uploads/lansia/' . $lansia->foto) }}" width="100"
                                    alt="Foto Lansia">
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-success mt-4">
                        <i class="bi bi-save2-fill"></i> Perbarui
                    </button>
                    <a href="{{ route('lansia.index') }}" class="btn btn-secondary mt-4">Batal</a>
                </form>
            </div>
        </div>
    </section>
@endsection
