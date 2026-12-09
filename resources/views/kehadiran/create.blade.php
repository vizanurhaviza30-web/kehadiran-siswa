@extends('layouts.app')

@section('title', 'Catat Kehadiran')

@section('content')

<h3 class="mb-3">Catat Kehadiran Siswa</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('kehadiran.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <select name="siswa_id" class="form-select" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}"
                            {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nis }} - {{ $siswa->nama_siswa }}
                            ({{ $siswa->kelas->nama_kelas ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Kehadiran</label>
                <input type="date" name="tanggal" class="form-control"
                       value="{{ old('tanggal', date('Y-m-d')) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status Kehadiran</label>
                <select name="status" class="form-select" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="Hadir">Hadir</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpa">Alpa</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control"
                          rows="3"
                          placeholder="Masukkan keterangan jika ada">{{ old('keterangan') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Kehadiran
            </button>

            <a href="{{ route('kehadiran.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>

@endsection