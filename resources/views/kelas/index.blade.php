@extends('layouts.app')

@section('content')

<style>
.content-area {
    position: relative;
    min-height: 100vh;
    padding: 30px;
    overflow-x: hidden;
}

.animated-bg {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 0;
    pointer-events: none;
    overflow: hidden;
}

.grid-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        linear-gradient(rgba(6, 182, 212, 0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(6, 182, 212, 0.03) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: gridMove 20s linear infinite;
}

@keyframes gridMove {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.5;
    animation: orbFloat 15s ease-in-out infinite;
}

.orb-1 {
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(6, 182, 212, 0.3), transparent);
    top: -100px;
    right: -100px;
    animation-delay: 0s;
}

.orb-2 {
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(20, 184, 166, 0.25), transparent);
    bottom: -50px;
    left: -50px;
    animation-delay: -5s;
}

.orb-3 {
    width: 250px;
    height: 250px;
    background: radial-gradient(circle, rgba(8, 145, 178, 0.2), transparent);
    top: 50%;
    left: 50%;
    animation-delay: -10s;
}

@keyframes orbFloat {
    0%, 100% { transform: translate(0, 0) scale(1); }
    25% { transform: translate(30px, -30px) scale(1.1); }
    50% { transform: translate(-20px, 20px) scale(0.95); }
    75% { transform: translate(20px, 30px) scale(1.05); }
}

.particles {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

.particle {
    position: absolute;
    width: 6px;
    height: 6px;
    background: linear-gradient(135deg, #06b6d4, #14b8a6);
    border-radius: 50%;
    opacity: 0;
    animation: particleRise 8s ease-in-out infinite;
    animation-delay: calc(var(--i) * 1s);
    left: calc(var(--i) * 12%);
    bottom: -10px;
}

@keyframes particleRise {
    0% { opacity: 0; transform: translateY(0) scale(0); }
    10% { opacity: 0.8; transform: scale(1); }
    90% { opacity: 0.3; }
    100% { opacity: 0; transform: translateY(-100vh) scale(0.5); }
}

.floating-icons {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

.float-icon {
    position: absolute;
    font-size: 2rem;
    opacity: 0.15;
    animation: floatIcon 12s ease-in-out infinite;
    animation-delay: var(--delay);
    left: var(--x);
    top: var(--y);
}

@keyframes floatIcon {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-25px) rotate(15deg); }
}

.page-content {
    position: relative;
    z-index: 1;
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 20px;
}

.header-info {
    flex: 1;
}

.page-title {
    display: flex;
    align-items: center;
    gap: 15px;
    font-size: 2rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 8px 0;
}

.title-icon {
    width: 40px;
    height: 40px;
    padding: 8px;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    border-radius: 12px;
    color: white;
}

.page-subtitle {
    color: #64748b;
    font-size: 1rem;
    margin: 0;
}

.header-stats {
    display: flex;
    gap: 15px;
}

.stat-badge {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    padding: 15px 25px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(6, 182, 212, 0.3);
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
}

.stat-label {
    display: block;
    font-size: 0.85rem;
    opacity: 0.9;
    margin-bottom: 5px;
}

.alert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.alert-success {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(5, 150, 105, 0.1));
    border: 1px solid rgba(16, 185, 129, 0.3);
    color: #065f46;
}

.alert-error {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: #991b1b;
}

.alert-icon {
    width: 22px;
    height: 22px;
    flex-shrink: 0;
}

.alert-close {
    margin-left: auto;
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    opacity: 0.5;
    transition: opacity 0.2s;
    line-height: 1;
}

.alert-close:hover {
    opacity: 1;
}

.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 25px;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 14px 28px;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    font-weight: 600;
    font-size: 0.95rem;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0891b2, #0e7490);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(6, 182, 212, 0.4);
}

.btn-primary.btn-sm {
    padding: 10px 20px;
    font-size: 0.875rem;
}

.btn-icon {
    width: 20px;
    height: 20px;
}

.search-form {
    display: flex;
    gap: 12px;
    flex: 1;
    max-width: 450px;
}

.search-input-wrapper {
    flex: 1;
    position: relative;
}

.search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    width: 20px;
    height: 20px;
    color: #94a3b8;
}

.search-input {
    width: 100%;
    padding: 14px 16px 14px 48px;
    border: 2px solid rgba(6, 182, 212, 0.2);
    border-radius: 12px;
    font-size: 0.95rem;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: #06b6d4;
    box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.1);
}

.search-input::placeholder {
    color: #94a3b8;
}

.btn-search {
    padding: 14px 24px;
    background: rgba(6, 182, 212, 0.1);
    color: #0891b2;
    font-weight: 600;
    border: 2px solid rgba(6, 182, 212, 0.2);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-search:hover {
    background: rgba(6, 182, 212, 0.2);
    border-color: #06b6d4;
}

.table-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(6, 182, 212, 0.1);
    overflow: hidden;
}

.table-wrapper {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table thead {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.08), rgba(20, 184, 166, 0.05));
}

.data-table th {
    padding: 18px 20px;
    text-align: left;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569;
    border-bottom: 2px solid rgba(6, 182, 212, 0.1);
}

.th-no { width: 80px; text-align: center; }
.th-kode { width: 180px; }
.th-nama { }
.th-aksi { width: 200px; text-align: center; }

.table-row {
    transition: all 0.3s ease;
}

.table-row:hover {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.05), rgba(20, 184, 166, 0.03));
}

.data-table td {
    padding: 18px 20px;
    border-bottom: 1px solid rgba(6, 182, 212, 0.08);
    vertical-align: middle;
}

.td-no { text-align: center; }

.row-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(20, 184, 166, 0.1));
    color: #0891b2;
    font-weight: 600;
    border-radius: 10px;
    font-size: 0.9rem;
}

.kode-badge {
    display: inline-block;
    padding: 8px 16px;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    font-weight: 600;
    font-size: 0.85rem;
    border-radius: 8px;
    letter-spacing: 0.5px;
}

.jurusan-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.jurusan-avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.15), rgba(20, 184, 166, 0.15));
    color: #0891b2;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
}

.jurusan-name {
    font-weight: 500;
    color: #1e293b;
    font-size: 1rem;
}

.td-aksi { text-align: center; }

.action-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.inline-form {
    display: inline;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    font-size: 0.85rem;
    font-weight: 500;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    border: none;
}

.btn-action svg {
    width: 16px;
    height: 16px;
}

.btn-edit {
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(6, 182, 212, 0.05));
    color: #0891b2;
    border: 1px solid rgba(6, 182, 212, 0.2);
}

.btn-edit:hover {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
}

.btn-delete {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
    color: #dc2626;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.btn-delete:hover {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

.empty-state {
    padding: 60px 20px !important;
    text-align: center;
}

.empty-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.empty-icon {
    width: 80px;
    height: 80px;
    color: #cbd5e1;
}

.empty-text {
    color: #64748b;
    font-size: 1.1rem;
    margin: 0;
}

.pagination-wrapper {
    padding: 20px 25px;
    border-top: 1px solid rgba(6, 182, 212, 0.1);
    display: flex;
    justify-content: center;
}

.pagination-wrapper nav {
    display: flex;
    gap: 8px;
}

.pagination-wrapper .page-link,
.pagination-wrapper a,
.pagination-wrapper span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 12px;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.pagination-wrapper a {
    background: rgba(6, 182, 212, 0.1);
    color: #0891b2;
    border: 1px solid rgba(6, 182, 212, 0.2);
}

.pagination-wrapper a:hover {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    transform: translateY(-2px);
}

.pagination-wrapper .active span,
.pagination-wrapper span[aria-current="page"] {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
    border: none;
}

.pagination-wrapper .disabled span {
    background: #f1f5f9;
    color: #94a3b8;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .content-area {
        padding: 20px 15px;
    }
    
    .page-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .header-stats {
        justify-content: center;
    }
    
    .action-bar {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-form {
        max-width: 100%;
        flex-direction: column;
    }
    
    .btn-primary {
        justify-content: center;
    }
    
    .data-table th,
    .data-table td {
        padding: 12px 15px;
    }
    
    .btn-action span {
        display: none;
    }
    
    .btn-action {
        padding: 10px;
    }
    
    .jurusan-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .jurusan-avatar {
        width: 35px;
        height: 35px;
        font-size: 0.8rem;
    }
}
</style>

<div class="content-area">
    <div class="animated-bg">
        <div class="grid-pattern"></div>
        
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
        
        <div class="particles">
            <span class="particle" style="--i:1;"></span>
            <span class="particle" style="--i:2;"></span>
            <span class="particle" style="--i:3;"></span>
            <span class="particle" style="--i:4;"></span>
            <span class="particle" style="--i:5;"></span>
            <span class="particle" style="--i:6;"></span>
            <span class="particle" style="--i:7;"></span>
            <span class="particle" style="--i:8;"></span>
        </div>

        <div class="floating-icons">
            <span class="float-icon" style="--delay: 0s; --x: 10%; --y: 20%;">📅</span>
            <span class="float-icon" style="--delay: 2s; --x: 85%; --y: 15%;">📘</span>
            <span class="float-icon" style="--delay: 4s; --x: 70%; --y: 70%;">🗂️</span>
            <span class="float-icon" style="--delay: 1s; --x: 20%; --y: 75%;">📆</span>
            <span class="float-icon" style="--delay: 3s; --x: 50%; --y: 85%;">🏫</span>
        </div>
    </div>

    <div class="page-content">
    <div class="page-header">
        <div class="header-info">
            <h1 class="page-title" style="color: #e0f7fa;">
                <svg class="title-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
               </svg>
                Data Kelas
            </h1>
            <p class="page-subtitle" style="color:#b6f1ff;">Kelola Data Kelas Yang Berlaku Di Sekolah</p>
        </div>

        <div class="header-stats">
            <div class="stat-badge">
                <span class="stat-label">Total Kelas</span>
                <span class="stat-number">{{ $kelases->total() ?? count($kelases) }}</span>
            </div>
        </div>
    </div>

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success">
            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span>{{ session('success') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if (session('error'))
        <div class="alert alert-error">
            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="15" y1="9" x2="9" y2="15"></line>
                <line x1="9" y1="9" x2="15" y2="15"></line>
            </svg>
            <span>{{ session('error') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <div class="action-bar">
        <a href="{{ route('kelas.create') }}" class="btn-primary">
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Kelas
        </a>

        <form action="{{ route('kelas.index') }}" method="GET" class="search-form">
            <div class="search-input-wrapper">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>

                <input type="text" 
                       name="search" 
                       placeholder="Cari Kelas..." 
                       value="{{ request('search') }}" 
                       class="search-input">
            </div>
            <button type="submit" class="btn-search">Cari</button>
        </form>
    </div>

    <div class="table-card">
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="th-no">No</th>
                        <th class="th-nama">Nama Kelas</th>
                        <th class="th-level">Level</th>
                        <th class="th-jurusan">Jurusan</th>
                        <th class="th-jurusan">Tahun Ajar</th>
                        <th class="th-aksi">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kelases as $index => $k)
                        <tr class="table-row">
                            <td class="td-no">
                                <span class="row-number">{{ $kelases->firstItem() + $index }}</span>
                            </td>

                            <td class="td-nama">
                                <span class="jurusan-name">{{ $k->nama_kelas }}</span>
                            </td>

                            <td class="td-level">
                                <span class="kode-badge">{{ $k->level_kelas }}</span>
                            </td>

                            <td class="td-jurusan">
                                <span class="jurusan-name">{{ $k->jurusan->nama_jurusan ?? '-' }}</span>
                            </td>

                            <td class="td-jurusan">
                                <span class="jurusan-name">{{ $k->tahunAjar->kode_tahun_ajar ?? '-' }}</span>
                            </td>

                            <td class="td-aksi">
                                <div class="action-buttons">

                                    {{-- EDIT --}}
                                    <a href="{{ route('kelas.edit', $k->id) }}" 
                                       class="btn-action btn-edit" title="Edit">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('kelas.destroy', $k->id) }}" 
                                          method="POST" class="inline-form"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Hapus">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                <line x1="10" y1="11" x2="10" y2="17"></line>
                                                <line x1="14" y1="11" x2="14" y2="17"></line>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <div class="empty-content">
                                    <svg class="empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                    </svg>
                                    <p class="empty-text">Tidak Ada Data Kelas</p>

                                    <a href="{{ route('kelas.create') }}" class="btn-primary btn-sm">
                                        + Tambah Kelas Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($kelases->hasPages())
            <div class="pagination-wrapper">
                {{ $kelas->links() }}
            </div>
        @endif

    </div>
</div>

@endsection