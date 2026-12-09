@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Kelas</h3>
    <a href="{{ route('kelas.create') }}" class="btn btn-primary">
        + Tambah Kelas
    </a>
</div>

<form action="{{ route('kelas.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control"
               placeholder="Cari nama kelas..."
               value="{{ request('search') }}">
        <button class="btn btn-primary">Cari</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kelas as $item)
                    <tr>
                        <td>{{ $loop->iteration + $kelas->firstItem() - 1 }}</td>
                        <td>{{ $item->nama_kelas }}</td>
                        <td>{{ $item->tingkat }}</td>
                        <td>{{ $item->jurusan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('kelas.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('kelas.destroy', $item->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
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
                        <td colspan="5" class="text-center">
                            Belum ada data kelas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $kelas->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection