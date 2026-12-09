@extends('layouts.app')

@section('title', 'Dashboard Kehadiran Siswa')

@section('content')

<h3 class="mb-4">Dashboard</h3>

<div class="row g-3">

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Jumlah Kelas</h6>
                <h2 class="text-primary">{{ $jumlahKelas }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Jumlah Siswa</h6>
                <h2 class="text-success">{{ $jumlahSiswa }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Hadir Hari Ini</h6>
                <h2 class="text-info">{{ $hadirHariIni }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Izin Hari Ini</h6>
                <h2 class="text-warning">{{ $izinHariIni }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Sakit Hari Ini</h6>
                <h2 class="text-secondary">{{ $sakitHariIni }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Alpa Hari Ini</h6>
                <h2 class="text-danger">{{ $alpaHariIni }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">
        <h5>Informasi Aplikasi</h5>
        <p class="mb-0">
            Aplikasi ini digunakan untuk mengelola data kelas,
            data siswa, pencatatan kehadiran, dan rekapitulasi
            kehadiran siswa.
        </p>
    </div>
</div>

@endsection