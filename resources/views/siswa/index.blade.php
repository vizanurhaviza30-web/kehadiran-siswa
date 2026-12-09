@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Siswa</h3>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">
        + Tambah Siswa
    </a>
</div>

<form action="{{ route('siswa.index') }}" method="GET" class="mb-3">
    <div class="row g-2">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari NIS atau nama siswa..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-4">
            <select name="kelas_id" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}"
                        {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Cari</button>
        </div>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Jenis Kelamin</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($siswas as $siswa)
                    <tr>
                        <td>{{ $loop->iteration + $siswas->firstItem() - 1 }}</td>

                        <td>
                            @if($siswa->foto)
                                <img src="{{ asset('storage/' . $siswa->foto) }}"
                                     width="55" height="55"
                                     style="object-fit: cover; border-radius: 8px;">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $siswa->nis }}</td>
                        <td>{{ $siswa->nama_siswa }}</td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $siswa->alamat ?? '-' }}</td>

                        <td>
                            <a href="{{ route('siswa.edit', $siswa->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('siswa.destroy', $siswa->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data siswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $siswas->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection