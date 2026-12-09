@extends('layouts.app')

@section('title', 'Rekap Kehadiran')

@section('content')

<h3 class="mb-4">Rekapitulasi Kehadiran Siswa</h3>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">

        <form action="{{ route('laporan.index') }}" method="GET">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="form-label">Tanggal Khusus</label>
                    <input type="date" name="tanggal"
                           class="form-control"
                           value="{{ request('tanggal') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        @foreach(range(1, 12) as $b)
                            <option value="{{ $b }}"
                                {{ request('bulan') == $b ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="tahun"
                           class="form-control"
                           min="2000" max="2100"
                           value="{{ request('tahun', date('Y')) }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Kelas</label>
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

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Tampilkan</button>
                </div>

            </div>

            <div class="mt-3">
                <a href="{{ route('laporan.index') }}"
                   class="btn btn-secondary btn-sm">Reset Filter</a>

                <a href="{{ route('laporan.pdf', request()->query()) }}"
                   class="btn btn-danger btn-sm">
                    Unduh Laporan PDF
                </a>
            </div>
        </form>

    </div>
</div>

<div class="row g-3 mb-4">

    @foreach([
        'Hadir' => 'success',
        'Izin' => 'warning',
        'Sakit' => 'info',
        'Alpa' => 'danger'
    ] as $status => $warna)

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted mb-1">{{ $status }}</p>
                    <h3 class="text-{{ $warna }}">
                        {{ $rekap[$status] }}
                    </h3>
                    <small class="text-muted">Catatan kehadiran</small>
                </div>
            </div>
        </div>

    @endforeach

</div>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">

        <h5 class="mb-3">Daftar Kehadiran</h5>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $item->siswa->nis }}</td>
                        <td>{{ $item->siswa->nama_siswa }}</td>
                        <td>{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data kehadiran untuk filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection