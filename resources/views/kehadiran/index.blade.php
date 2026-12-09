@extends('layouts.app')

@section('title', 'Data Kehadiran')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Kehadiran Siswa</h3>

    <a href="{{ route('kehadiran.create') }}" class="btn btn-primary">
        + Catat Kehadiran
    </a>
</div>

<form method="GET" action="{{ route('kehadiran.index') }}" class="mb-3">
    <div class="row g-2">

        <div class="col-md-3">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari nama atau NIS"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-2">
            <input type="date" name="tanggal" class="form-control"
                   value="{{ request('tanggal') }}">
        </div>

        <div class="col-md-2">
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
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $status)
                    <option value="{{ $status }}"
                        {{ request('status') == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('kehadiran.index') }}"
               class="btn btn-secondary">Reset</a>
        </div>

    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Dicatat Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kehadirans as $item)
                    <tr>
                        <td>{{ $loop->iteration + $kehadirans->firstItem() - 1 }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $item->siswa->nis }}</td>
                        <td>{{ $item->siswa->nama_siswa }}</td>
                        <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('kehadiran.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('kehadiran.destroy', $item->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus catatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            Belum ada catatan kehadiran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $kehadirans->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection