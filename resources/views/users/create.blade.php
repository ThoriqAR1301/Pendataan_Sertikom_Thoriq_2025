@extends('layouts.app')

@section('content')
<style>
<style>
    .page-wrapper {
        min-height: calc(100vh - 64px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        position: relative;
        overflow: hidden;
    }

    .animated-bg {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 0;
        pointer-events: none;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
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
        filter: blur(60px);
        opacity: 0.5;
        animation: float 15s ease-in-out infinite;
    }

    .orb-1 {
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.4) 0%, transparent 70%);
        top: -100px;
        right: -100px;
        animation-delay: 0s;
    }

    .orb-2 {
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(20, 184, 166, 0.3) 0%, transparent 70%);
        bottom: -50px;
        left: -50px;
        animation-delay: -5s;
    }

    .orb-3 {
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(34, 211, 238, 0.3) 0%, transparent 70%);
        top: 50%;
        left: 50%;
        animation-delay: -10s;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(30px, -30px) scale(1.1); }
        50% { transform: translate(-20px, 20px) scale(0.9); }
        75% { transform: translate(20px, 30px) scale(1.05); }
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(6, 182, 212, 0.6);
        border-radius: 50%;
        animation: rise 8s linear infinite;
    }

    @keyframes rise {
        0% {
            transform: translateY(100vh) scale(0);
            opacity: 0;
        }
        10% {
            opacity: 1;
        }
        90% {
            opacity: 1;
        }
        100% {
            transform: translateY(-100vh) scale(1);
            opacity: 0;
        }
    }

    .floating-icon {
        position: absolute;
        font-size: 24px;
        opacity: 0.15;
        animation: floatIcon 20s ease-in-out infinite;
    }

    @keyframes floatIcon {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        25% { transform: translate(20px, -30px) rotate(10deg); }
        50% { transform: translate(-15px, 20px) rotate(-5deg); }
        75% { transform: translate(25px, 15px) rotate(5deg); }
    }

    .form-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 25px;
        box-shadow: 
            0 25px 50px -12px rgba(0, 0, 0, 0.25),
            0 0 0 1px rgba(255, 255, 255, 0.1);
        width: 100%;
        max-width: 600px;
        position: relative;
        z-index: 10;
        overflow: hidden;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #06b6d4, #14b8a6, #22d3ee);
    }

    .form-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
        padding: 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .form-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2306b6d4' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.5;
    }

    .header-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #06b6d4 0%, #14b8a6 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 10px 30px rgba(6, 182, 212, 0.3);
        position: relative;
    }

    .header-icon svg {
        width: 40px;
        height: 40px;
        color: white;
    }

    .form-header h2 {
        color: white;
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 8px;
        position: relative;
    }

    .form-header p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
        position: relative;
    }

    .form-body {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .form-group label svg {
        width: 18px;
        height: 18px;
        color: #06b6d4;
    }

    .required-badge {
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
        font-size: 0.65rem;
        padding: 2px 8px;
        border-radius: 9999px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        color: #1e293b;
        background: #f8fafc;
        transition: all 0.3s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: #06b6d4;
        background: white;
        box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.1);
    }

    .form-input::placeholder {
        color: #94a3b8;
    }

    .form-input.is-invalid {
        border-color: #ef4444;
        background: #fef2f2;
    }

    .form-input.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
    }

    textarea.form-input {
        min-height: 120px;
        resize: vertical;
    }

    .error-message {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        padding: 8px 12px;
        background: #fef2f2;
        border-radius: 8px;
        color: #dc2626;
        font-size: 0.85rem;
    }

    .error-message svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .help-text {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        color: #64748b;
        font-size: 0.8rem;
    }

    .help-text svg {
        width: 14px;
        height: 14px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
        margin-top: 8px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
    }

    .btn svg {
        width: 18px;
        height: 18px;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        border: 2px solid #e2e8f0;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
        transform: translateY(-2px);
    }

    .btn-submit {
        background: linear-gradient(135deg, #06b6d4 0%, #14b8a6 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(6, 182, 212, 0.4);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .alert {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .alert-danger {
        background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
        border: 1px solid #fecaca;
        color: #dc2626;
    }

    .alert-danger svg {
        color: #ef4444;
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .alert-danger ul {
        margin: 0;
        padding-left: 16px;
    }

    .alert-danger li {
        margin-bottom: 4px;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        font-size: 0.9rem;
        margin-bottom: 20px;
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        transition: all 0.3s ease;
        position: relative;
        z-index: 10;
    }

    .back-link:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .back-link svg {
        width: 18px;
        height: 18px;
    }

    .char-counter {
        text-align: right;
        font-size: 0.75rem;
        color: #94a3b8;
        margin-top: 4px;
    }

    .preview-section {
        background: linear-gradient(135deg, #f0fdfa 0%, #ecfeff 100%);
        border: 2px dashed #99f6e4;
        border-radius: 12px;
        padding: 20px;
        margin-top: 24px;
    }

    .preview-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #0d9488;
        margin-bottom: 12px;
    }

    .preview-content {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .preview-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #06b6d4 0%, #14b8a6 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.25rem;
    }

    .preview-info h4 {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .preview-info span {
        display: inline-block;
        padding: 4px 10px;
        background: rgba(6, 182, 212, 0.1);
        color: #0891b2;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    @media (max-width: 640px) {
        .form-header {
            padding: 24px;
        }

        .form-body {
            padding: 24px;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        margin-bottom: 24px;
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

    .custom-select:hover {
        border-color: #0ea5e9;
        background-color: #ffffff;
    }

    .custom-select:focus {
        outline: none;
        border-color: #06b6d4 !important;
        background-color: white;
        box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.15);
    }

    .custom-select:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<div class="animated-bg">
    <div class="grid-pattern"></div>
    
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
    
    @for ($i = 0; $i < 20; $i++)
    <div class="particle" style="left: {{ rand(0, 100) }}%; animation-delay: {{ $i * 0.4 }}s; animation-duration: {{ rand(6, 12) }}s;"></div>
    @endfor
    
    <div class="floating-icon" style="top: 15%; left: 10%; animation-delay: 0s;">📚</div>
    <div class="floating-icon" style="top: 25%; right: 15%; animation-delay: -3s;">🎓</div>
    <div class="floating-icon" style="bottom: 30%; left: 8%; animation-delay: -6s;">📊</div>
    <div class="floating-icon" style="bottom: 20%; right: 10%; animation-delay: -9s;">💼</div>
    <div class="floating-icon" style="top: 60%; left: 15%; animation-delay: -12s;">🏫</div>
</div>

<div class="page-wrapper">
    <div style="width: 100%; max-width: 600px; position: relative; z-index: 10;">

        <a href="{{ route('users.index') }}" class="back-link">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali Ke Data User
        </a>

        <div class="form-card">
            <div class="form-header">
                <div class="header-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <h2>Tambah User Baru</h2>
                <p>Lengkapi Form Berikut Untuk Menambahkan Data User</p>
            </div>

            <div class="form-body">

                {{-- ERROR --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" 
                              stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <strong>Terjadi Kesalahan :</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                <form action="{{ route('users.store') }}" method="POST" id="userForm">
                    @csrf

                    {{-- NAMA LENGKAP --}}
                    <div class="form-group">
                        <label for="name">
                            Nama Lengkap
                            <span class="required-badge">Wajib</span>
                        </label>

                        <input 
                            type="text"
                            id="name"
                            name="name"
                            class="form-input @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Contoh : Budi Santoso"
                            required
                        >

                        @error('name')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" 
                                      stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="form-group">
                        <label for="email">
                            Email
                            <span class="required-badge">Wajib</span>
                        </label>

                        <input 
                            type="email"
                            id="email"
                            name="email"
                            class="form-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="Contoh : admin@gmail.com"
                            required
                        >

                        @error('email')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" 
                                      stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- PASSWORD (TAMPIL APA ADANYA KAYAK MAU KAMU) --}}
                    <div class="form-group">
                        <label for="password">
                            Password
                            <span class="required-badge">Wajib</span>
                        </label>

                        <input 
                            type="text"
                            id="password"
                            name="password"
                            class="form-input @error('password') is-invalid @enderror"
                            value="{{ old('password') }}"
                            placeholder="Masukkan Password Pengguna"
                            required
                        >

                        @error('password')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" 
                                      stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    {{-- ROLE USER --}}
                    <div class="form-group">
                        <label for="role">
                            Role User
                            <span class="required-badge">Wajib</span>
                        </label>

                        <select name="role" class="custom-select" required>
                            <option value="" hidden>Pilih Role</option>
                            <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                        </select>

                        @error('role')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" 
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" 
                                      stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-submit">
                            Simpan Data
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
    function updatePreview() {
        const nama = document.getElementById('nama_tahun_ajar').value;
        const kode = document.getElementById('kode_tahun_ajar').value;
        console.log(nama, kode);
    }
</script>

@endsection