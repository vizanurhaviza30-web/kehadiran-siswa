<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kehadiran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    private function dataLaporan(Request $request)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'nullable|integer|min:2000|max:2100',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $query = Kehadiran::with(['siswa.kelas', 'user']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        } else {
            if ($request->filled('bulan')) {
                $query->whereMonth('tanggal', $request->bulan);
            }

            if ($request->filled('tahun')) {
                $query->whereYear('tanggal', $request->tahun);
            }
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        $data = $query->orderBy('tanggal')
            ->orderBy('siswa_id')
            ->get();

        $rekap = [
            'Hadir' => $data->where('status', 'Hadir')->count(),
            'Izin' => $data->where('status', 'Izin')->count(),
            'Sakit' => $data->where('status', 'Sakit')->count(),
            'Alpa' => $data->where('status', 'Alpa')->count(),
        ];

        return compact('data', 'rekap');
    }

    public function index(Request $request)
    {
        $hasil = $this->dataLaporan($request);
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('laporan.index', [
            'data' => $hasil['data'],
            'rekap' => $hasil['rekap'],
            'kelas' => $kelas,
        ]);
    }

    public function pdf(Request $request)
    {
        $hasil = $this->dataLaporan($request);

        $pdf = Pdf::loadView('laporan.pdf', [
            'data' => $hasil['data'],
            'rekap' => $hasil['rekap'],
            'filter' => $request->all(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-kehadiran-siswa.pdf');
    }
}