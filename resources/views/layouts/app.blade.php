<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WebGIS Kabupaten Brebes')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1e293b;
            --primary-dark: #0f172a;
            --accent: #334155;
            --bg: #f1f5f9;
            --surface: #ffffff;
            --text: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.08), 0 2px 6px rgba(0,0,0,0.04);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.1), 0 4px 12px rgba(0,0,0,0.05);
            --shadow-glow: 0 0 0 3px rgba(30,41,59,.1);
            --radius: 14px;
            --radius-sm: 8px;
            --navbar-bg: rgba(255,255,255,0.92);
            --nav-link: #475569;
        }
        body.dark-mode {
            --primary: #94a3b8;
            --primary-dark: #cbd5e1;
            --accent: #64748b;
            --bg: #0b0f1a;
            --surface: #141928;
            --text: #f1f5f9;
            --text-muted: #94a3b8;
            --border: #1e2a40;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.3);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.3);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.4);
            --navbar-bg: rgba(20,25,40,0.95);
            --nav-link: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); transition: background 0.3s, color 0.3s; }

        /* ── Navbar ── */
        .navbar {
            background: var(--navbar-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-md);
            padding: 10px 0;
            transition: background 0.3s, border-color 0.3s, box-shadow 0.3s;
        }
        .brand-text { line-height: 1.2; }
        .brand-title  { font-size: 0.85rem; font-weight: 700; display: block; color: var(--text); letter-spacing: -0.01em; transition: color 0.3s; }
        .brand-subtitle { font-size: 0.6rem; color: var(--primary); display: block; font-weight: 500; }

        .nav-link {
            font-weight: 500;
            font-size: 0.82rem;
            color: var(--nav-link) !important;
            padding: 6px 12px !important;
            border-radius: var(--radius-sm);
            transition: all 0.18s;
            position: relative;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
            background: rgba(30,41,59,.07);
        }

        /* Dark mode toggle */
        .dark-toggle {
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 50px;
            width: 44px; height: 24px;
            cursor: pointer;
            position: relative;
            margin-left: 8px;
            transition: all 0.3s;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            padding: 0 4px;
            box-shadow: var(--shadow-sm);
        }
        .dark-toggle::after {
            content: '';
            width: 16px; height: 16px;
            border-radius: 50%;
            background: var(--text-muted);
            transition: transform 0.3s, background 0.3s;
            position: absolute; left: 4px;
        }
        .dark-toggle .toggle-icon { font-size: 10px; margin-left: auto; line-height: 1; pointer-events: none; }
        body.dark-mode .dark-toggle { border-color: var(--primary); background: rgba(30,41,59,.1); }
        body.dark-mode .dark-toggle::after { transform: translateX(20px); background: var(--primary); }

        .navbar-toggler { border-color: var(--border) !important; }
        body.dark-mode .navbar-toggler { filter: invert(1); }

        main { padding-top: 0; }

        @media (max-width: 768px) {
            .brand-title { font-size: 0.72rem; }
            .brand-subtitle { font-size: 0.55rem; }
        }
    </style>

    <script>
        (function() {
            if (localStorage.getItem('darkMode') === 'true') document.documentElement.style.setProperty('--pre', '1');
        })();
    </script>

    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('logo-brebes.jpeg') }}" alt="Logo Brebes" style="width:42px;height:42px;object-fit:contain;margin-right:12px;border-radius:8px;">
                <div class="brand-text">
                    <span class="brand-title">PEMERINTAH KABUPATEN BREBES</span>
                    <span class="brand-subtitle">Dinas Perindustrian dan Tenaga Kerja</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.edit') }}"><i class="fas fa-edit me-1"></i>Edit Data</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="confirmLogout(event)"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                            <form id="logout-form" action="/logout" method="POST" style="display:none">@csrf</form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('map') }}"><i class="fas fa-map me-1"></i>Peta</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('charts') }}"><i class="fas fa-chart-bar me-1"></i>Grafik</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/login" style="background:var(--primary);color:#fff!important;padding:6px 16px!important;border-radius:50px;">
                                <i class="fas fa-sign-in-alt me-1"></i>Login Admin
                            </a>
                        </li>
                    @endauth
                    <li class="nav-item d-flex align-items-center ms-1">
                        <button class="dark-toggle" id="darkToggle" onclick="toggleDarkMode()" title="Toggle Dark Mode" aria-label="Toggle Dark Mode">
                            <span class="toggle-icon" id="toggleIcon">🌙</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmLogout(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?', text: 'Anda akan keluar dari sistem!', icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#2563eb', cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Logout!', cancelButtonText: 'Batal'
            }).then(r => { if (r.isConfirmed) document.getElementById('logout-form').submit(); });
        }
        function applyDarkMode(isDark) {
            document.body.classList.toggle('dark-mode', isDark);
            const icon = document.getElementById('toggleIcon');
            if (icon) icon.textContent = isDark ? '☀️' : '🌙';
        }
        function toggleDarkMode() {
            const isDark = !document.body.classList.contains('dark-mode');
            localStorage.setItem('darkMode', isDark);
            applyDarkMode(isDark);
        }
        document.addEventListener('DOMContentLoaded', () => applyDarkMode(localStorage.getItem('darkMode') === 'true'));
    </script>
    @stack('scripts')
</body>
</html>
