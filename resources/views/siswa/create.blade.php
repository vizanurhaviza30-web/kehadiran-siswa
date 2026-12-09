@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')

<h3 class="mb-3">Tambah Data Siswa</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('siswa.store') }}" method="POST"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">NIS</label>
                <input type="text" name="nis" class="form-control"
                       value="{{ old('nis') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <input type="text" name="nama_siswa" class="form-control"
                       value="{{ old('nama_siswa') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}">
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control"
                          rows="3">{{ old('alamat') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Siswa</label>
                <input type="file" name="foto" class="form-control"
                       accept=".jpg,.jpeg,.png">
                <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Data
            </button>

            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection