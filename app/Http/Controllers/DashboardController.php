<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Kehadiran;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahKelas = Kelas::count();
        $jumlahSiswa = Siswa::count();

        $tanggalHariIni = now()->toDateString();

        $hadirHariIni = Kehadiran::where('tanggal', $tanggalHariIni)
            ->where('status', 'Hadir')->count();

        $izinHariIni = Kehadiran::where('tanggal', $tanggalHariIni)
            ->where('status', 'Izin')->count();

        $sakitHariIni = Kehadiran::where('tanggal', $tanggalHariIni)
            ->where('status', 'Sakit')->count();

        $alpaHariIni = Kehadiran::where('tanggal', $tanggalHariIni)
            ->where('status', 'Alpa')->count();

        return view('dashboard', compact(
            'jumlahKelas',
            'jumlahSiswa',
            'hadirHariIni',
            'izinHariIni',
            'sakitHariIni',
            'alpaHariIni'
        ));
    }
}