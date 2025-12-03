<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jurusan;
use App\Http\Requests\StoreJurusanRequest;
use App\Http\Requests\UpdateJurusanRequest;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $query = Jurusan::query();

        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where('nama_jurusan', 'like', $searchTerm)->orWhere('kode_jurusan', 'like', $searchTerm);
        }

        $jurusans = $query->latest()->paginate(10);

        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(StoreJurusanRequest $request)
    {
        Jurusan::create($request->validated());

        return redirect()->route('jurusan.index')->with('success', 'Data Jurusan Berhasil Ditambahkan');
    }

    public function show(Jurusan $jurusan)
    {
        return view('jurusan.show', compact('jurusan'));
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(UpdateJurusanRequest $request, Jurusan $jurusan)
    {
        $jurusan->update($request->validated());

        return redirect()->route('jurusan.index')
            ->with('success', 'Data Jurusan Berhasil Diperbarui');
    }

    public function destroy(Jurusan $jurusan)
    {
        try {
            $jurusan->delete();
            return redirect()->route('jurusan.index')->with('success', 'Data Jurusan Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->route('jurusan.index')->with('error', 'Gagal Menghapus! Data Jurusan Masih Digunakan.');
        }
    }
}