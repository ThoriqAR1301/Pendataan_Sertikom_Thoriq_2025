@extends('layouts.app')

@section('page-title', 'Dashboard')

@push('styles')
<style>
/* --- Stat Cards Grid --- */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
    margin-bottom: 32px;
}

/* --- Stat Card --- */
.stat-card {
    background: rgba(30, 41, 59, 0.85);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(6, 182, 212, 0.15);
    border-radius: 16px;
    padding: 20px 24px;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(6, 182, 212, 0.15);
}

/* --- Stat Card Icon --- */
.stat-card-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}
.stat-card-icon svg {
    width: 26px;
    height: 26px;
    color: white;
}
.stat-card-icon.blue { background: linear-gradient(135deg, #06b6d4, #0891b2); }
.stat-card-icon.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
.stat-card-icon.green { background: linear-gradient(135deg, #10b981, #059669); }
.stat-card-icon.orange { background: linear-gradient(135deg, #f59e0b, #d97706); }

.stat-card-label {
    font-size: 13px;
    color: #94a3b8;
    font-weight: 500;
    margin-bottom: 6px;
}
.stat-card-value {
    font-size: 32px;
    font-weight: 700;
    color: #f1f5f9;
}

/* --- Dashboard Card --- */
.dashboard-card {
    background: rgba(30, 31, 38, 0.9);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(6, 182, 212, 0.1);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 32px;
}

/* --- Card Header --- */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid rgba(6, 182, 212, 0.1);
}
.card-title {
    font-size: 18px;
    font-weight: 600;
    color: #f1f5f9;
    display: flex;
    align-items: center;
    gap: 8px;
}
.card-title svg {
    width: 20px;
    height: 20px;
    color: #06b6d4;
}

/* --- Table --- */
.table-container {
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(30,41,59,0.7);
    border-radius: 12px;
    overflow: hidden;
}
th, td {
    padding: 10px 14px;
    text-align: left;
    font-size: 13px;
    color: #f1f5f9;
}
thead {
    background: rgba(6, 182, 212, 0.15);
}
thead th {
    font-weight: 600;
    color: #06b6d4;
}
tbody tr {
    border-bottom: 1px solid rgba(6, 182, 212, 0.1);
    transition: background 0.2s ease;
}
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: rgba(6,182,212,0.08); border-radius: 8px; }

/* --- Badges --- */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
}

/* --- Gender Badges --- */
.badge-male { background:#0ea5e9; color:white; }
.badge-female { background:#ec4899; color:white; }

/* --- Class & Year Badges --- */
.badge-class { background:#4da3ff33; color:#4da3ff; }
.badge-year { background:#22c55e33; color:#22c55e; }

/* --- Action Buttons --- */
.table-actions {
    display:flex;
    gap:6px;
    flex-wrap: wrap;
}
.table-actions a, .table-actions button {
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
    font-weight:600;
    display:flex;
    align-items:center;
    gap:5px;
    text-decoration:none;
    transition:all 0.2s ease;
    cursor:pointer;
    border:none;
}
.table-actions a.detail { background:#3b82f6; color:white; }
.table-actions a.edit { background:#eab308; color:black; }
.table-actions button.delete { background:#ef4444; color:white; }
.table-actions a:hover { opacity:0.85; }
.table-actions button:hover { opacity:0.85; }

/* --- Responsive --- */
@media(max-width:768px){
    .stats-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon blue">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
            </svg>
        </div>
        <div class="stat-card-label">Total Siswa</div>
        <div class="stat-card-value">{{ $totalSiswa }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon purple">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
        </div>
        <div class="stat-card-label">Total Jurusan</div>
        <div class="stat-card-value">{{ $totalJurusan }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon green">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
        <div class="stat-card-label">Total Kelas</div>
        <div class="stat-card-value">{{ $totalKelas }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon orange">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div class="stat-card-label">Total User</div>
        <div class="stat-card-value">{{ $totalUser }}</div>
    </div>
</div>

<div class="dashboard-card">
    <div class="card-header">
        <h3 class="card-title">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Data Siswa Terbaru
        </h3>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>NISN</th>
                    <th>Jenis Kelamin</th>
                    <th>Kelas</th>
                    <th>Tahun Ajar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $latestSiswa = $latestSiswa ?? collect(); @endphp
                @foreach ($latestSiswa as $s => $item)
                <tr>
                    <td>{{ $s + 1 }}</td>
                    <td>{{ $item->nama_lengkap }}</td>
                    <td>{{ $item->nisn }}</td>

                    <!-- Gender -->
                    <td>
                        @if ($item->jenis_kelamin === 'laki-laki')
                        <span class="badge badge-male">
                            Laki-laki
                        </span>
                        @else
                        <span class="badge badge-female">
                            Perempuan
                        </span>
                        @endif
                    </td>

                    <!-- Class -->
                    <td>
                        @if($item->activeKelasDetail)
                        <span class="badge badge-class">
                            {{ $item->activeKelasDetail->kelas->nama_kelas }}
                        </span>
                        @else
                        <span>-</span>
                        @endif
                    </td>

                    <!-- Year -->
                    <td>
                        @if($item->activeKelasDetail)
                        <span class="badge badge-year">
                            {{ $item->activeKelasDetail->tahunAjar->kode_tahun_ajar }}
                        </span>
                        @else
                        <span>-</span>
                        @endif
                    </td>

                    <!-- Actions -->
                    <td class="table-actions">
    <a href="{{ route('siswa.show', $item->id) }}" class="detail">
        <!-- ICON DETAIL -->
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24" style="vertical-align:middle;">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        </svg>
        <span>Detail</span>
    </a>

    <a href="{{ route('siswa.edit', $item->id) }}" class="edit">
        <!-- ICON EDIT -->
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24" style="vertical-align:middle;">
            <path d="M11 4h10v10"></path>
            <path d="M21 3l-9.5 9.5-4 1 1-4L17 0z" transform="translate(2,3)"></path>
        </svg>
        <span>Edit</span>
    </a>

    <form action="{{ route('siswa.destroy', $item->id) }}" method="POST"
        onsubmit="return confirm('Yakin ingin menghapus siswa ini?');"
        style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="delete">
            <!-- ICON DELETE -->
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24" style="vertical-align:middle;">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6l-2 14H7L5 6"></path>
                <path d="M10 11v6"></path>
                <path d="M14 11v6"></path>
                <path d="M9 6V4h6v2"></path>
            </svg>
            <span>Hapus</span>
        </button>
    </form>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection