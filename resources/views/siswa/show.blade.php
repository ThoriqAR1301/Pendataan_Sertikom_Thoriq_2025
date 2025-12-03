@extends('layouts.app')

@section('content')
<style>
<style>
/* ===================== */
/* --- Background & Grid --- */
.page-wrapper {
    min-height: calc(100vh - 64px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
    font-family: 'Inter', sans-serif; /* Sesuai proyek */
}

.animated-bg {
    position: fixed;
    top: 0; left:0; right:0; bottom:0;
    z-index: 0;
    pointer-events: none;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
}

.grid-pattern {
    position: absolute;
    top:0; left:0; right:0; bottom:0;
    background-image: 
        linear-gradient(rgba(6,182,212,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(6,182,212,0.03) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: gridMove 20s linear infinite;
}

@keyframes gridMove { 0%{transform:translate(0,0);}100%{transform:translate(50px,50px);} }

.orb { position:absolute; border-radius:50%; filter:blur(60px); opacity:0.5; animation:float 15s ease-in-out infinite; }
.orb-1 { width:400px; height:400px; background: radial-gradient(circle, rgba(6,182,212,0.4) 0%, transparent 70%); top:-100px; right:-100px; animation-delay:0s; }
.orb-2 { width:300px; height:300px; background: radial-gradient(circle, rgba(20,184,166,0.3) 0%, transparent 70%); bottom:-50px; left:-50px; animation-delay:-5s; }
.orb-3 { width:250px; height:250px; background: radial-gradient(circle, rgba(34,211,238,0.3) 0%, transparent 70%); top:50%; left:50%; animation-delay:-10s; }

@keyframes float { 0%,100%{transform:translate(0,0) scale(1);}25%{transform:translate(30px,-30px) scale(1.1);}50%{transform:translate(-20px,20px) scale(0.9);}75%{transform:translate(20px,30px) scale(1.05);} }

.particle { position:absolute; width:4px; height:4px; background: rgba(6,182,212,0.6); border-radius:50%; animation:rise 8s linear infinite; }
@keyframes rise { 0%{transform:translateY(100vh) scale(0);opacity:0;}10%,90%{opacity:1;}100%{transform:translateY(-100vh) scale(1);opacity:0;} }

.floating-icon { position:absolute; font-size:24px; opacity:0.15; animation: floatIcon 20s ease-in-out infinite; }
@keyframes floatIcon { 0%,100%{transform:translate(0,0) rotate(0deg);}25%{transform:translate(20px,-30px) rotate(10deg);}50%{transform:translate(-15px,20px) rotate(-5deg);}75%{transform:translate(25px,15px) rotate(5deg);} }

/* ===================== */
/* --- Card Styling --- */
.card-premium {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    box-shadow:0 15px 25px rgba(0,0,0,0.15);
    padding:30px;
    position:relative;
    z-index:10;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-premium:hover {
    transform: translateY(-6px);
    box-shadow:0 25px 45px rgba(0,0,0,0.25);
}

.card-title { font-weight:700; font-size:1.25rem; margin-bottom:20px; display:flex; align-items:center; gap:8px; color:#0f172a; }

.back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        margin-bottom: 10px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
        z-index: 10;
    }

    .back-link:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    .back-link svg {
        width: 18px;
        height: 18px;
        stroke: #06b6d4;
    }

/* ===================== */
/* --- Detail Grid --- */
.detail-grid { display:grid; grid-template-columns:1fr 2fr; row-gap:15px; column-gap:12px; }
.detail-label { font-weight:600; color:#0f172a; }
.detail-value { color:#1e293b; }

/* ===================== */
/* --- Update Form --- */
.form-group { margin-bottom:20px; display:flex; flex-direction:column; gap:6px; }
.form-group label { font-weight:600; color:#0f172a; }
.custom-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    width: 100%;
    padding: 14px 18px;
    font-size: 1rem;
    border-radius: 12px;
    border: 2px solid #d1d5db;
    background: #f8fafc;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 8 12 14 18 8'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 14px center;
    background-size: 18px;
    transition: all 0.25s ease;
    cursor: pointer;
}
.custom-select:hover { border-color:#0ea5e9; background-color:#ffffff; }
.custom-select:focus { outline:none; border-color:#06b6d4 !important; background-color:white; box-shadow:0 0 0 4px rgba(6,182,212,0.15); }
.custom-select:disabled { opacity:0.5; cursor:not-allowed; }

.btn-premium {
    padding:12px 24px; border-radius:12px;
    background: linear-gradient(135deg,#06b6d4,#14b8a6);
    color:white; font-weight:600; cursor:pointer;
    display:inline-flex; align-items:center; border:none;
    transition: all 0.4s ease;
}
.btn-premium:hover { transform:translateY(-2px); box-shadow:0 8px 25px rgba(6,182,212,0.4); }

/* ===================== */
/* --- Riwayat Table --- */
.table-premium {
    width:100%;
    border-collapse:collapse;
    transition:all 0.3s ease;
}
.table-premium th, .table-premium td {
    border:2.5px solid #b6f1ff;
    padding:10px 12px;
    text-align:left;
    color:#0f172a;
}
.table-premium tbody tr:hover { background:rgba(6,182,212,0.05); }

.badge-non { padding:4px 8px; background:#f1f5f9; border-radius:8px; color:#475569; font-weight:600; }

/* ===================== */
/* --- Responsive --- */
@media(max-width:1024px){ .detail-grid{ grid-template-columns:1fr; } }
</style>

<div class="page-wrapper">

    {{-- Background Animasi --}}
    <div class="animated-bg">
        <div class="grid-pattern"></div>
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        @for($i=0;$i<20;$i++)
            <div class="particle" style="left:{{rand(0,100)}}%; animation-delay:{{$i*0.4}}s; animation-duration:{{rand(6,12)}}s;"></div>
        @endfor
        <div class="floating-icon" style="top:15%; left:10%; animation-delay:0s;">📚</div>
        <div class="floating-icon" style="top:25%; right:15%; animation-delay:-3s;">🎓</div>
        <div class="floating-icon" style="bottom:30%; left:8%; animation-delay:-6s;">📊</div>
        <div class="floating-icon" style="bottom:20%; right:10%; animation-delay:-9s;">💼</div>
        <div class="floating-icon" style="top:60%; left:15%; animation-delay:-12s;">🏫</div>
    </div>

    {{-- Konten --}}
    <div class="content-area" style="position: relative; z-index: 10; width:100%; max-width:1500px; display:flex; flex-direction:column; gap:20px;">

        <a href="{{ route('siswa.index') }}" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali Ke Data Siswa
        </a>

        {{-- DETAIL CARD --}}
        <div class="card-premium">
            <h2 class="card-title"><i class="fa-solid fa-user text-blue-600"></i> {{ $siswa->nama_lengkap }}</h2>
            <div class="detail-grid">
                <div class="detail-label">NISN</div><div class="detail-value">{{ $siswa->nisn }}</div>
                <div class="detail-label">Nama Siswa</div><div class="detail-value">{{ $siswa->nama_lengkap }}</div>
                <div class="detail-label">Jenis Kelamin</div><div class="detail-value">{{ ucfirst($siswa->jenis_kelamin) }}</div>
                <div class="detail-label">Tanggal Lahir</div><div class="detail-value">{{ $siswa->tanggal_lahir->format('d F Y') }}</div>
                <div class="detail-label">Alamat</div><div class="detail-value">{{ $siswa->alamat }}</div>
                <div class="detail-label">Kelas</div><div class="detail-value">{{ $siswa->activeKelasDetail->kelas->nama_kelas ?? '-' }}</div>
                <div class="detail-label">Tahun Ajar</div><div class="detail-value">{{ $siswa->activeKelasDetail->tahunAjar->kode_tahun_ajar ?? '-' }}</div>
            </div>
        </div>

        {{-- UPDATE FORM CARD --}}
        <div class="card-premium">
            <h2 class="card-title"><i class="fa-solid fa-pen-to-square text-blue-600"></i>Update Kelas & Tahun Ajar</h2>
            <form action="{{ url()->current() }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Kelas</label>
                    <select name="kelas_id" class="custom-select">
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" @selected($siswa->activeKelasDetail && $siswa->activeKelasDetail->kelas_id == $k->id)>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tahun Ajar</label>
                    <select name="tahun_ajar_id" class="custom-select">
                        @foreach($tahunAjar as $t)
                            <option value="{{ $t->id }}" @selected($siswa->activeKelasDetail && $siswa->activeKelasDetail->tahun_ajar_id == $t->id)>{{ $t->kode_tahun_ajar }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-premium"><i class="fa-solid fa-check-circle mr-1"></i>Update</button>
            </form>
        </div>

        {{-- RIWAYAT KELAS CARD --}}
        <div class="card-premium">
            <h2 class="card-title"><i class="fa-solid fa-clock-rotate-left text-blue-600"></i>Riwayat Kelas</h2>
            <table class="table-premium">
                <thead>
                    <tr><th>Kelas</th><th>Tahun Ajar</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach($riwayatKelas as $item)
                    <tr>
                        <td>{{ $item->kelas->nama_kelas }}</td>
                        <td>{{ $item->tahunAjar->kode_tahun_ajar }}</td>
                        <td><span class="badge-non">Tidak Aktif</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection