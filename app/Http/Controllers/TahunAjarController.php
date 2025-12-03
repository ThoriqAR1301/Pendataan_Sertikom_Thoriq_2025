<?php

namespace App\Http\Controllers;

use App\Models\TahunAjar;
use Illuminate\Http\Request;
use App\Http\Requests\TahunAjarRequest;

class TahunAjarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $tahunAjars = TahunAjar::when($search, function ($query, $search) {
            $query->where('kode_tahun_ajar', 'like', "%{$search}%")->orWhere('nama_tahun_ajar', 'like', "%{$search}%");
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

        return view('master.tahun-ajar.index', compact('tahunAjars'));
    }

    public function create()
    {
        return view('master.tahun-ajar.create');
    }

    public function store(TahunAjarRequest $request)
    {
        TahunAjar::create($request->validated());

        return redirect()->route('tahun-ajar.index')->with('success', 'Data Tahun Ajar Berhasil Ditambahkan');
    }

    public function edit(TahunAjar $tahunAjar)
    {
        return view('master.tahun-ajar.edit', compact('tahunAjar'));
    }

    public function update(TahunAjarRequest $request, TahunAjar $tahunAjar)
    {
        $tahunAjar->update($request->validated());

        return redirect()->route('tahun-ajar.index')->with('success', 'Data Tahun Ajar Berhasil Diperbarui');
    }

    public function destroy(TahunAjar $tahunAjar)
    {
        try {
            $tahunAjar->delete();
            return redirect()->route('tahun-ajar.index')->with('success', 'Data Tahun Ajar Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->route('tahun-ajar.index')->with('error', 'Gagal menghapus! Data Ini Masih Digunakan Oleh Data Lain');
        }
    }
}