<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\TahunAjar;
use Illuminate\Http\Request;
use App\Http\Requests\KelasRequest;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $kelases = Kelas::with(['jurusan', 'tahunAjar'])->when($search, function ($query, $search) {
                $query->where('nama_kelas', 'like', "%{$search}%")->orWhere('level_kelas', 'like', "%{$search}%");
            })->orderBy('id', 'desc')->paginate(10);

        return view('kelas.index', compact('kelases'));
    }

    public function create()
    {
        $jurusans = Jurusan::orderBy('nama_jurusan')->get();
        $tahunAjars = TahunAjar::orderBy('nama_tahun_ajar')->get();

        return view('kelas.create', compact('jurusans', 'tahunAjars'));
    }

    public function store(KelasRequest $request)
    {
        Kelas::create($request->validated());

        return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Ditambahkan');
    }

    public function edit(Kelas $kela)
    {
        $jurusans = Jurusan::orderBy('nama_jurusan')->get();
        $tahunAjars = TahunAjar::orderBy('nama_tahun_ajar')->get();

        return view('kelas.edit', [
            'kelas' => $kela,
            'jurusans' => $jurusans,
            'tahunAjars' => $tahunAjars
        ]);
    }

    public function update(KelasRequest $request, Kelas $kela)
    {
        $kela->update($request->validated());

        return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Diperbarui');
    }

    public function destroy(Kelas $kela)
    {
        try {
            $kela->delete();

            return redirect()->route('kelas.index')->with('success', 'Data Kelas Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->route('kelas.index')->with('error', 'Gagal menghapus! Data Ini Masih Digunakan Oleh Data Lain');
        }
    }
}