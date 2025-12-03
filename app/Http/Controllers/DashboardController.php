<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $latestSiswa = Siswa::with(['jurusan', 'activeKelasDetail.kelas', 'activeKelasDetail.tahunAjar'])->orderByDesc('id')->take(5)->get();

        $totalSiswa = Siswa::count();
        $totalJurusan = Jurusan::count();
        $totalKelas = Kelas::count();
        $totalUser = User::count();

        $siswaPerJurusan = Jurusan::withCount('siswas')->get();

        return view('dashboard', compact('totalSiswa', 'totalJurusan', 'totalKelas', 'totalUser', 'latestSiswa', 'siswaPerJurusan'));
    }
}