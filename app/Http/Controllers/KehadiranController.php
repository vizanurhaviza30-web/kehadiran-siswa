<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        $query = Kehadiran::with(['siswa.kelas', 'user']);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        if ($request->filled('search')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('nama_siswa', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
            });
        }

        $kehadirans = $query->latest('tanggal')
            ->paginate(10)->withQueryString();

        $kelas = Kelas::all();

        return view('kehadiran.index', compact('kehadirans', 'kelas'));
    }

    public function create()
    {
        $siswas = Siswa::with('kelas')->orderBy('nama_siswa')->get();

        return view('kehadiran.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => [
                'required',
                'exists:siswas,id',
                Rule::unique('kehadirans')->where(function ($query) use ($request) {
                    return $query->where('tanggal', $request->tanggal);
                })
            ],
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string'
        ], [
            'siswa_id.unique' => 'Kehadiran siswa pada tanggal tersebut sudah dicatat.'
        ]);

        Kehadiran::create([
            'siswa_id' => $request->siswa_id,
            'user_id' => auth()->id(),
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('kehadiran.index')
            ->with('success', 'Data kehadiran berhasil disimpan.');
    }

    public function edit(Kehadiran $kehadiran)
    {
        $siswas = Siswa::with('kelas')->orderBy('nama_siswa')->get();

        return view('kehadiran.edit', compact('kehadiran', 'siswas'));
    }

    public function update(Request $request, Kehadiran $kehadiran)
    {
        $request->validate([
            'siswa_id' => [
                'required',
                'exists:siswas,id',
                Rule::unique('kehadirans')
                    ->where(function ($query) use ($request) {
                        return $query->where('tanggal', $request->tanggal);
                    })
                    ->ignore($kehadiran->id)
            ],
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan' => 'nullable|string'
        ]);

        $kehadiran->update([
            'siswa_id' => $request->siswa_id,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('kehadiran.index')
            ->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    public function destroy(Kehadiran $kehadiran)
    {
        $kehadiran->delete();

        return redirect()->route('kehadiran.index')
            ->with('success', 'Data kehadiran berhasil dihapus.');
    }
}