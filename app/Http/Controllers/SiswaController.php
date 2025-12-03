<?php

namespace App\Http\Controllers;

use App\Http\Requests\SiswaRequest;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\TahunAjar;
use App\Models\KelasDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index()
    {        
        $siswas = Siswa::with([
            'jurusan',
            'kelas',
            'tahunAjar',
            'activeKelasDetail.kelas', 
            'activeKelasDetail.tahunAjar'
        ])->latest()->paginate(10);
        
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        $kelas = Kelas::all();
        $tahunAjars = TahunAjar::all();

        return view('siswa.create', compact('jurusans','kelas','tahunAjars'));
    }

    public function store(SiswaRequest $request)
    {
        $validatedData = $request->validated();

        $siswaData = $validatedData;
        $kelasDetailData = [
            'kelas_id' => $validatedData['kelas_id'],
            'tahun_ajar_id' => $validatedData['tahun_ajar_id'],
            'status' => 'aktif',
        ];
        
        unset($siswaData['kelas_id']);
        unset($siswaData['tahun_ajar_id']);

        $siswa = Siswa::create($siswaData);
        
        $kelasDetail = new KelasDetail($kelasDetailData);
        $siswa->kelasDetails()->save($kelasDetail);

        return redirect()->route('siswa.index')->with('success', 'Data Siswa Berhasil Ditambahkan dan Kelas Awal Dicatat');
    }

    public function edit(Siswa $siswa)
    {
        $jurusans = Jurusan::all();
        $kelas = Kelas::all();
        $tahunAjars = TahunAjar::all();
        
        $siswa->load('activeKelasDetail'); 

        return view('siswa.edit', compact('siswa','jurusans','kelas','tahunAjars'));
    }

    public function update(SiswaRequest $request, Siswa $siswa)
    {
        $validatedData = $request->validated();

        unset($validatedData['kelas_id']);
        unset($validatedData['tahun_ajar_id']);
        
        $siswa->update($validatedData);

        return redirect()->route('siswa.index')->with('success', 'Data Siswa Berhasil Diperbarui');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data Siswa Berhasil Dihapus');
    }
    
    public function show(Request $request, $id)
{
    $siswa = Siswa::with([
        'jurusan',
        'activeKelasDetail.kelas',
        'activeKelasDetail.tahunAjar',
        'kelasDetails.kelas',
        'kelasDetails.tahunAjar'
    ])->findOrFail($id);

    $kelas = Kelas::orderBy('nama_kelas')->get();
    $tahunAjar = TahunAjar::orderByDesc('tahun')->get();

    if ($request->isMethod('post')) {

        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
        ]);

        DB::transaction(function () use ($siswa, $request) {

            KelasDetail::where('siswa_id', $siswa->id)
                ->where('status', 'aktif')
                ->update(['status' => 'nonaktif']);

            KelasDetail::create([
                'siswa_id'      => $siswa->id,
                'kelas_id'      => $request->kelas_id,
                'tahun_ajar_id' => $request->tahun_ajar_id,
                'status'        => 'aktif',
            ]);
        });

        return redirect()
            ->route('siswa.show', $siswa->id)
            ->with('success', 'Kelas siswa berhasil diperbarui.');
    }

    $riwayatKelas = $siswa->kelasDetails()
        ->where('status', 'nonaktif')
        ->with(['kelas','tahunAjar'])
        ->get();

    return view('siswa.show', compact('siswa', 'kelas', 'tahunAjar', 'riwayatKelas'));
}

}