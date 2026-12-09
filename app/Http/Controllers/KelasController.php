<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelas::query();

        if ($request->filled('search')) {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        $kelas = $query->latest()->paginate(10)->withQueryString();

        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.create');
    }

   public function store(Request $request)
{
    $request->validate([
    'nama_kelas' => 'required|unique:kelas,nama_kelas',
    'tingkat' => 'required',
    'jurusan' => 'required',
]);

    Kelas::create($request->only([
        'nama_kelas',
        'tingkat',
        'jurusan'
    ]));

    return redirect()->route('kelas.index')
        ->with('success', 'Data kelas berhasil ditambahkan.');
}

    public function edit(Kelas $kelas)
    {
        return view('kelas.edit', compact('kelas'));
    }

   public function update(Request $request, Kelas $kelas)
{
    $request->validate([
    'nama_kelas' => 'required|unique:kelas,nama_kelas,' . $kelas->id,
    'tingkat' => 'required',
    'jurusan' => 'required',
]);

    $kelas->update($request->only([
        'nama_kelas',
        'tingkat',
        'jurusan'
    ]));

    return redirect()->route('kelas.index')
        ->with('success', 'Data kelas berhasil diperbarui.');
}

   public function destroy($id)
{
    $kelas = Kelas::findOrFail($id);

    $namaKelas = $kelas->nama_kelas;

    $kelas->delete();

    if (Kelas::where('id', $id)->exists()) {
        return redirect()->route('kelas.index')
            ->with('error', 'Data kelas belum berhasil dihapus.');
    }

    return redirect()->route('kelas.index')
        ->with('success', 'Data kelas ' . $namaKelas . ' berhasil dihapus.');
}

}