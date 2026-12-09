@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')

<h3 class="mb-3">Tambah Data Kelas</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas"
                       class="form-control" value="{{ old('nama_kelas') }}"
                       placeholder="Contoh: X RPL 1" required>
                @error('nama_kelas')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tingkat</label>
                <select name="tingkat" class="form-select" required>
                    <option value="">-- Pilih Tingkat --</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
                @error('tingkat')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan"
                       class="form-control" value="{{ old('jurusan') }}"
                       placeholder="Contoh: RPL">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Data
            </button>

            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection