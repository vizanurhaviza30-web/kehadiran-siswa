@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')

<h3 class="mb-3">Edit Data Kelas</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('kelas.update', $kelas->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas"
                       class="form-control"
                       value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                       required>
                @error('nama_kelas')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tingkat</label>
                <select name="tingkat" class="form-select" required>
                    @foreach(['X', 'XI', 'XII'] as $tingkat)
                        <option value="{{ $tingkat }}"
                            {{ $kelas->tingkat == $tingkat ? 'selected' : '' }}>
                            {{ $tingkat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan"
                       class="form-control"
                       value="{{ old('jurusan', $kelas->jurusan) }}">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection