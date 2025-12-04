<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistem Pendataan Siswa') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Figtree', sans-serif; background: linear-gradient(135deg,#0f172a 0%,#1e293b 50%,#0f172a 100%); min-height:100vh; color:#e2e8f0; }

        .animated-bg { position: fixed; top:0; left:0; width:100%; height:100%; pointer-events:none; overflow:hidden; z-index:0; }
        .grid-pattern { position:absolute; width:200%; height:200%; background-image: linear-gradient(rgba(6,182,212,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(6,182,212,0.03) 1px, transparent 1px); background-size:50px 50px; animation:gridMove 20s linear infinite; }
        @keyframes gridMove { 0%{transform:translate(0,0);} 100%{transform:translate(-50px,-50px);} }
        .floating-orb { position:absolute; border-radius:50%; filter:blur(60px); opacity:0.3; animation:floatOrb 15s ease-in-out infinite; }
        .orb-1{width:300px;height:300px;background:radial-gradient(circle,#06b6d4,transparent);top:10%;right:10%;animation-delay:0s;}
        .orb-2{width:250px;height:250px;background:radial-gradient(circle,#0891b2,transparent);bottom:20%;left:5%;animation-delay:-5s;}
        .orb-3{width:200px;height:200px;background:radial-gradient(circle,#22d3ee,transparent);top:50%;left:50%;animation-delay:-10s;}
        @keyframes floatOrb {0%,100%{transform:translate(0,0) scale(1);}25%{transform:translate(30px,-30px) scale(1.1);}50%{transform:translate(-20px,20px) scale(0.9);}75%{transform:translate(-30px,-20px) scale(1.05);}}
        .data-particle { position:absolute; font-size:10px; color:rgba(6,182,212,0.4); animation:riseParticle 8s linear infinite; font-family:monospace;}
        @keyframes riseParticle {0%{transform:translateY(100vh) rotate(0deg);opacity:0;}10%{opacity:1;}90%{opacity:1;}100%{transform:translateY(-100px) rotate(360deg);opacity:0;}}

        .app-container { display:flex; min-height:100vh; position:relative; z-index:1; }

        .sidebar { width:280px; background:rgba(15,23,42,0.95); backdrop-filter:blur(20px); border-right:1px solid rgba(6,182,212,0.2); position:fixed; height:100vh; overflow-y:auto; z-index:100; }
        .sidebar-header { padding:24px 20px; border-bottom:1px solid rgba(6,182,212,0.2); background:linear-gradient(135deg, rgba(6,182,212,0.1), transparent); display:flex; align-items:center; gap:12px; }
        .logo-icon { width:45px; height:45px; background:linear-gradient(135deg,#06b6d4,#0891b2); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:20px; box-shadow:0 4px 15px rgba(6,182,212,0.4); }
        .logo-text { font-size:16px; font-weight:700; color:#f1f5f9; line-height:1.3; }
        .logo-text span { display:block; font-size:11px; font-weight:400; color:#06b6d4; }
        .sidebar-nav { padding:20px 0; }
        .nav-section { margin-bottom:8px; }
        .nav-section-title { padding:12px 20px 8px; font-size:11px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:1px; }
        .nav-link { display:flex; align-items:center; gap:12px; padding:12px 20px; color:#94a3b8; text-decoration:none; font-size:14px; font-weight:500; transition:all 0.3s ease; border-left:3px solid transparent; }
        .nav-link:hover { background:rgba(6,182,212,0.1); color:#e2e8f0; border-left-color:rgba(6,182,212,0.5);}
        .nav-link.active { background:linear-gradient(90deg, rgba(6,182,212,0.2), transparent); color:#06b6d4; border-left-color:#06b6d4; }
        .nav-link svg { width:20px; height:20px; flex-shrink:0; }

        .main-content { flex:1; margin-left:280px; display:flex; flex-direction:column; }

        .top-header { background:rgba(15,23,42,0.9); backdrop-filter:blur(20px); border-bottom:1px solid rgba(6,182,212,0.2); padding:20px 32px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:50; }
        .header-title { font-size:20px; font-weight:600; color:#f1f5f9; }
        .header-actions { display:flex; align-items:center; gap:16px; }

        .user-dropdown { display:flex; align-items:center; gap:10px; padding:8px 16px; background:rgba(6,182,212,0.1); border:1px solid rgba(6,182,212,0.3); border-radius:10px; cursor:pointer; transition:all 0.3s ease; }
        .user-dropdown:hover { background:rgba(6,182,212,0.2); }
        .user-avatar { width:36px; height:36px; background:linear-gradient(135deg,#06b6d4,#0891b2); border-radius:8px; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:14px; }
        .user-info { display:flex; flex-direction:column; justify-content:center; text-align:left; }
        .user-name { font-size:14px; font-weight:600; color:#f1f5f9; }
        .user-role { font-size:11px; color:#06b6d4; }
        .user-menu { display: none; position: absolute; top: calc(100% + 8px); right: 0; background: rgba(15,23,42,0.95); backdrop-filter: blur(15px); border: 1px solid rgba(6,182,212,0.3); border-radius: 12px; min-width: 180px; overflow: hidden; z-index: 9999; }        
        .user-menu a { display:block; padding:10px 16px; color:#fff; text-decoration:none; transition:all 0.3s ease; }
        .user-menu a:hover { background:rgba(6,182,212,0.4); }
        .user-dropdown-wrapper { position: relative; }

        .content-area { flex:1; padding:32px; overflow-y:auto; }

        @media(max-width:1024px){ .sidebar{transform:translateX(-100%); transition:0.3s;} .sidebar.open{transform:translateX(0);} .main-content{margin-left:0;} }
    </style>
    @stack('styles')
</head>
<body>

<div class="animated-bg">
    <div class="grid-pattern"></div>
    <div class="floating-orb orb-1"></div>
    <div class="floating-orb orb-2"></div>
    <div class="floating-orb orb-3"></div>
</div>

<script>
    const bg=document.querySelector('.animated-bg');
    const dataSymbols=['01','10','11','00','{ }','< >','[ ]','::'];
    for(let i=0;i<20;i++){
        const particle=document.createElement('div');
        particle.className='data-particle';
        particle.textContent=dataSymbols[Math.floor(Math.random()*dataSymbols.length)];
        particle.style.left=Math.random()*100+'%';
        particle.style.animationDelay=Math.random()*8+'s';
        particle.style.animationDuration=(6+Math.random()*4)+'s';
        bg.appendChild(particle);
    }
</script>

<div class="app-container">
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon">S</div>
            <div class="logo-text">Sistem Pendataan <span>Siswa</span></div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active':'' }}">Dashboard</a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Data Master</div>
                <a href="{{ route('tahun-ajar.index') ?? '#' }}" class="nav-link {{ request()->routeIs('tahun-ajar.*') ? 'active':'' }}">Tahun Ajar</a>
                <a href="{{ route('jurusan.index') ?? '#' }}" class="nav-link {{ request()->routeIs('jurusan.*') ? 'active':'' }}">Jurusan</a>
                <a href="{{ route('kelas.index') ?? '#' }}" class="nav-link {{ request()->routeIs('kelas.*') ? 'active':'' }}">Kelas</a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Modul Utama</div>
                <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa.*') ? 'active':'' }}">Siswa</a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Pengaturan</div>
                <a href="{{ route('users.index') ?? '#' }}" class="nav-link {{ request()->routeIs('users.*') ? 'active':'' }}">User Management</a>
            </div>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="header-title">Sistem Pendataan Siswa 2025</div>
            <div class="header-actions">
                <div class="user-dropdown-wrapper">
    <div class="user-dropdown" id="userDropdown">
        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A',0,1)) }}</div>
        <div class="user-info">
            <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
            <div class="user-role">Administrator</div>
        </div>
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M19 9l-7 7-7-7"></path>
        </svg>
    </div>

    <div class="user-menu" id="userMenu">
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> 
            <svg style="width:16px;height:16px;margin-right:8px;vertical-align:middle;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M17 16l4-4m0 0l-4-4m4 4H7"></path>
                <path d="M3 5v14"></path>
            </svg>
            Logout
        </a>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>

            </div>
        </header>

        <div class="content-area">
            @yield('content')
        </div>
    </main>
</div>

<script>
const dropdownBtn=document.getElementById('userDropdown');
const dropdownMenu=document.getElementById('userMenu');
dropdownBtn.addEventListener('click',()=>{dropdownMenu.style.display=dropdownMenu.style.display==='block'?'none':'block';});
document.addEventListener('click',e=>{if(!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)){dropdownMenu.style.display='none';}});
</script>

@stack('scripts')
</body>
</html>