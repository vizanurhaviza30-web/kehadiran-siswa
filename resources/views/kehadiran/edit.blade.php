@extends('layouts.app')

@section('title', 'Edit Kehadiran')

@section('content')

<h3 class="mb-3">Edit Kehadiran Siswa</h3>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('kehadiran.update', $kehadiran->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <select name="siswa_id" class="form-select" required>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}"
                            {{ $kehadiran->siswa_id == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nis }} - {{ $siswa->nama_siswa }}
                            ({{ $siswa->kelas->nama_kelas ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                       value="{{ old('tanggal', $kehadiran->tanggal->format('Y-m-d')) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)
                        <option value="{{ $status }}"
                            {{ $kehadiran->status == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control"
                          rows="3">{{ old('keterangan', $kehadiran->keterangan) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('kehadiran.index') }}"
               class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>

@endsection