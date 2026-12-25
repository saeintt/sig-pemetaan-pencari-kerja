<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Peta Interaktif - WebGIS Brebes</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --p:#1e293b;--p2:#0f172a;--ac:#334155;
            --bg:#f1f5f9;--sur:#fff;--txt:#0f172a;--muted:#64748b;--bdr:#e2e8f0;
            --sh1:0 1px 3px rgba(0,0,0,.07);
            --sh2:0 4px 20px rgba(0,0,0,.09),0 1px 4px rgba(0,0,0,.04);
            --sh3:0 12px 48px rgba(0,0,0,.12);
            --nb:rgba(255,255,255,.95);
            --sb:280px;
        }
        body.dark-mode{
            --p:#94a3b8;--p2:#cbd5e1;--ac:#64748b;
            --bg:#0b0f1a;--sur:#141928;--txt:#f1f5f9;--muted:#94a3b8;--bdr:#1e2a40;
            --sh2:0 4px 20px rgba(0,0,0,.35);--sh3:0 12px 48px rgba(0,0,0,.5);
            --nb:rgba(20,25,40,.97);
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--txt);overflow:hidden;height:100vh;transition:background .3s,color .3s}

        /* ── Navbar ── */
        .navbar{background:var(--nb);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);border-bottom:1px solid var(--bdr);box-shadow:var(--sh2);padding:9px 0;position:fixed;top:0;left:0;right:0;z-index:2000;transition:background .3s,border-color .3s}
        .brand-title{font-size:.82rem;font-weight:700;color:var(--txt);display:block;letter-spacing:-.01em;transition:color .3s}
        .brand-subtitle{font-size:.58rem;color:var(--p);display:block;font-weight:500}
        .nav-link{font-weight:500;font-size:.82rem;color:var(--muted)!important;padding:5px 12px!important;border-radius:7px;transition:all .2s}
        .nav-link:hover,.nav-link.active{color:var(--p)!important;background:rgba(30,41,59,.07)}
        .btn-nav-pill{
            display:inline-flex!important;align-items:center!important;gap:6px!important;
            background:transparent!important;
            color:var(--txt)!important;
            border:1.5px solid var(--bdr)!important;
            padding:5px 14px!important;
            border-radius:8px!important;
            font-weight:600!important;
            letter-spacing:.01em!important;
            transition:all .2s!important;
            box-shadow:none!important;
        }
        .btn-nav-pill:hover{background:var(--p)!important;color:#fff!important;border-color:var(--p)!important;transform:translateY(-1px)!important;box-shadow:0 4px 12px rgba(30,41,59,.18)!important}
        .dark-toggle{background:var(--bg);border:1.5px solid var(--bdr);border-radius:50px;width:42px;height:23px;cursor:pointer;position:relative;margin-left:8px;transition:all .3s;flex-shrink:0;display:inline-flex;align-items:center;padding:0 4px}
        .dark-toggle::after{content:'';width:15px;height:15px;border-radius:50%;background:var(--muted);transition:transform .3s,background .3s;position:absolute;left:4px}
        .dark-toggle .toggle-icon{font-size:9px;margin-left:auto;line-height:1;pointer-events:none}
        body.dark-mode .dark-toggle{border-color:var(--p);background:rgba(30,41,59,.1)}
        body.dark-mode .dark-toggle::after{transform:translateX(19px);background:var(--p)}
        body.dark-mode .navbar-toggler{filter:invert(1)}

        /* ── Layout ── */
        .map-wrapper{display:flex;height:100vh;padding-top:58px;position:relative}

        /* ══════════════════════ SIDEBAR ══════════════════════ */
        .sidebar{
            width:var(--sb);flex-shrink:0;
            background:var(--sur);
            border-right:1px solid var(--bdr);
            box-shadow:2px 0 12px rgba(0,0,0,.06);
            display:flex;flex-direction:column;
            overflow:hidden;
            transition:width .3s cubic-bezier(.4,0,.2,1),background .3s,border-color .3s;
            position:relative;z-index:100;
        }
        .sidebar.collapsed{width:0;border-right:none;box-shadow:none;overflow:hidden}

        /* Header */
        .sb-header{padding:16px 16px 12px;flex-shrink:0}
        .sb-title{font-size:.85rem;font-weight:700;color:var(--txt);letter-spacing:-.01em}
        .sb-desc{font-size:.68rem;color:var(--muted);margin-top:2px}

        /* Toolbar: search + sort */
        .sb-toolbar{display:flex;gap:7px;padding:0 12px 12px;flex-shrink:0;border-bottom:1px solid var(--bdr)}
        .sb-search-box{position:relative;flex:1;min-width:0}
        .sb-search-box input{
            width:100%;border:1px solid var(--bdr);border-radius:8px;
            padding:7px 26px 7px 30px;font-size:.78rem;
            background:var(--bg);color:var(--txt);outline:none;
            transition:all .2s;font-family:'Inter',sans-serif;
        }
        .sb-search-box input:focus{border-color:var(--p);box-shadow:0 0 0 3px rgba(30,41,59,.1)}
        .sb-search-box .search-ic{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.72rem;pointer-events:none}
        .sb-clear{position:absolute;right:6px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:var(--muted);cursor:pointer;font-size:.62rem;display:none;padding:3px;border-radius:5px;line-height:1;transition:all .15s}
        .sb-clear.show{display:flex;align-items:center;justify-content:center}
        .sb-clear:hover{color:var(--p)}
        .sb-sort-btn{
            flex-shrink:0;width:34px;height:34px;
            border:1px solid var(--bdr);background:var(--bg);color:var(--muted);
            border-radius:8px;cursor:pointer;font-size:.75rem;
            display:flex;align-items:center;justify-content:center;
            transition:all .2s;
        }
        .sb-sort-btn:hover{color:var(--p);border-color:var(--p);background:rgba(30,41,59,.05)}
        .sb-sort-btn.active{background:var(--p);color:#fff;border-color:var(--p)}

        /* List */
        .sb-list{flex:1;overflow-y:auto;padding:8px 8px 4px;direction:rtl}
        .sb-list > *{direction:ltr}
        .sb-empty{text-align:center;padding:32px 14px;color:var(--muted);font-size:.76rem}
        .sb-empty i{display:block;font-size:1.2rem;opacity:.4;margin-bottom:8px}
        .district-item{
            display:flex;align-items:center;gap:10px;
            padding:8px 10px;border-radius:9px;cursor:pointer;
            border:1px solid transparent;margin-bottom:3px;
            transition:background .15s,border-color .15s;
        }
        .district-item:hover{background:rgba(30,41,59,.05);border-color:rgba(30,41,59,.07)}
        .district-item.active{background:rgba(30,41,59,.08);border-color:rgba(30,41,59,.12)}
        .di-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0;margin-top:1px}
        .di-info{flex:1;min-width:0}
        .di-name{font-size:.8rem;font-weight:500;color:var(--txt);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.3}
        .district-item.active .di-name{font-weight:700;color:var(--p)}
        .di-meta{display:flex;align-items:center;gap:5px;margin-top:3px}
        .di-total{font-size:.65rem;font-weight:600;color:var(--muted)}
        .di-bar{flex:1;height:3px;background:rgba(30,41,59,.07);border-radius:3px;overflow:hidden}
        .di-bar span{display:block;height:100%;width:0;border-radius:3px;transition:width .6s cubic-bezier(.4,0,.2,1)}
        .di-arr{color:var(--muted);font-size:.62rem;opacity:0;transition:opacity .15s}
        .district-item:hover .di-arr,.district-item.active .di-arr{opacity:1;color:var(--p)}

        /* Footer — total saja */
        .sb-footer{
            padding:11px 14px;border-top:1px solid var(--bdr);flex-shrink:0;
        }
        .sbf-info .sbf-label{font-size:.6rem;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;font-weight:600}
        .sbf-info .sbf-num{font-size:.95rem;font-weight:800;color:var(--txt);letter-spacing:-.02em;line-height:1.2}

        /* ══════════════════════ LEGENDA (di dalam sidebar) ══════════════════════ */
        .sb-legend{
            border-top:1px solid var(--bdr);flex-shrink:0;
            padding:12px 14px;
        }
        .sb-leg-title{
            font-size:.6rem;font-weight:700;color:var(--muted);
            text-transform:uppercase;letter-spacing:.09em;
            margin-bottom:10px;display:flex;align-items:center;gap:6px;
        }
        .sb-leg-grid{
            display:grid;grid-template-columns:1fr 1fr;
            gap:5px 8px;
        }
        .sb-leg-item{display:flex;align-items:center;gap:7px;font-size:.68rem;color:var(--muted);min-width:0}
        .sb-leg-ic{
            width:18px;height:18px;border-radius:50%;
            display:flex;align-items:center;justify-content:center;flex-shrink:0;
            border:2px solid #fff;
            box-shadow:0 1px 3px rgba(0,0,0,.2);
        }
        .sb-leg-ic i{color:#fff;font-size:9px;line-height:1}
        .sb-leg-poly{
            width:18px;height:18px;border-radius:3px;
            border:1.5px solid #334155;background:rgba(30,41,59,.08);
            flex-shrink:0;display:flex;align-items:center;justify-content:center;
        }
        .sb-leg-poly svg{width:11px;height:8px}

        /* Mobile backdrop */
        .sb-backdrop{display:none;position:fixed;top:58px;left:0;right:0;bottom:0;background:rgba(0,0,0,.45);z-index:1100}
        /* ── User Location Marker ── */
        .user-marker{
            position:relative;
            width:20px;height:20px;
            display:flex;align-items:center;justify-content:center;
        }
        .user-marker-dot{
            width:14px;height:14px;border-radius:50%;
            background:var(--p);
            border:2.5px solid #fff;
            box-shadow:0 2px 8px rgba(30,41,59,.4);
            position:relative;z-index:2;
        }
        .user-marker-pulse{
            position:absolute;inset:-6px;border-radius:50%;
            background:rgba(30,41,59,.18);
            animation:userPulse 2s ease-out infinite;
        }
        .user-marker-pulse2{
            position:absolute;inset:-12px;border-radius:50%;
            background:rgba(30,41,59,.08);
            animation:userPulse 2s ease-out infinite .6s;
        }
        @keyframes userPulse{
            0%{transform:scale(.6);opacity:1}
            100%{transform:scale(1.8);opacity:0}
        }
        .user-popup{font-family:'Inter',sans-serif;min-width:160px}
        .user-popup-head{
            background:var(--p);
            color:#fff;padding:10px 14px;
            font-size:.82rem;font-weight:700;
            display:flex;align-items:center;gap:7px;
        }
        .user-popup-body{padding:10px 14px}
        .user-popup-coords{font-size:.72rem;color:var(--muted);margin-bottom:10px;line-height:1.6}
        .user-popup-remove{
            width:100%;border:1px solid var(--bdr);background:var(--bg);
            color:var(--muted);padding:6px;border-radius:7px;
            font-size:.72rem;font-weight:600;cursor:pointer;
            font-family:'Inter',sans-serif;transition:all .2s;
        }
        /* Scale bar — pojok kiri bawah */
        .leaflet-bottom.leaflet-left{padding-bottom:6px!important}

        /* ══════════════════════ SIDEBAR TOGGLE TAB ══════════════════════ */
        .sb-tab{
            position:fixed;
            top:58px;           /* tepat di bawah navbar */
            bottom:0;           /* full ke bawah */
            left:280px;
            z-index:1500;

            width:16px;
            height:auto;        /* full height */
            border-radius:0;

            background:var(--sur);
            border:none;
            border-left:1px solid var(--bdr);  /* garis kiri = sambungan border sidebar */
            border-right:1px solid var(--bdr); /* garis kanan tipis */
            box-shadow:none;

            cursor:pointer;
            display:flex;align-items:center;justify-content:center;
            padding:0;
            outline:none;
            overflow:visible;

            transition:
                left .35s cubic-bezier(.4,0,.2,1),
                background .2s,
                width .15s ease;
        }

        .sb-tab:hover{
            width:22px;
            background:var(--bg);
        }
        .sb-tab:hover .sb-tab-icon{
            color:var(--p);
            transform:scale(1.1);
        }
        .sb-tab:active{ background:var(--bdr); }

        .sb-tab-icon{
            color:var(--muted);
            font-size:.65rem;
            transition:color .2s, transform .2s cubic-bezier(.34,1.56,.64,1);
            line-height:1;
            pointer-events:none;
        }

        /* Tooltip */
        .sb-tab::before{
            content:attr(data-tooltip);
            position:absolute;
            left:calc(100% + 6px);
            top:50%;
            transform:translateY(-50%) translateX(-4px);
            background:var(--p);
            color:#fff;
            font-size:.65rem;
            font-weight:600;
            font-family:'Inter',sans-serif;
            white-space:nowrap;
            padding:3px 8px;
            border-radius:5px;
            opacity:0;
            pointer-events:none;
            transition:opacity .15s, transform .15s;
        }
        .sb-tab:hover::before{
            opacity:1;
            transform:translateY(-50%) translateX(0);
        }

        body.dark-mode .sb-tab{
            background:var(--sur);
            border-color:var(--bdr);
        }
        body.dark-mode .sb-tab:hover{
            background:var(--bg);
        }

        /* ══════════════════════ MAP ══════════════════════ */
        #map{flex:1;height:100%;position:relative;margin-left:16px} /* 16px = lebar sb-tab */

        /* Leaflet zoom styling */
        .leaflet-control-zoom{margin:14px 10px 10px 10px!important;z-index:1000!important}
        /* Dorong semua control di kiri atas agar tidak tertutup navbar */
        .leaflet-top.leaflet-left{padding-top:10px!important}

        /* Wrapper bar zoom */
        .leaflet-control-zoom.leaflet-bar{
            border:1px solid var(--bdr)!important;
            border-radius:8px!important;
            overflow:hidden!important;
            box-shadow:var(--sh1)!important;
        }
        .leaflet-control-zoom a{
            background-color:var(--sur)!important;color:var(--txt)!important;
            border-color:var(--bdr)!important;
            width:36px!important;height:36px!important;
            line-height:36px!important;
            border-radius:0!important;
            margin:0!important;
            box-shadow:none!important;
            font-size:1.05rem!important;
            font-weight:600!important;
            border-bottom:1px solid var(--bdr)!important;
        }
        .leaflet-control-zoom a:last-child{border-bottom:none!important}
        .leaflet-control-zoom a:hover{background:#f1f5f9!important;color:var(--p)!important}

        /* ══════════════════════ TOMBOL LOKASI — IKUT LEAFLET CONTROL STYLE ══════════════════════ */
        .leaflet-control-location{
            margin:0 10px 6px 10px !important;
            border:1px solid var(--bdr)!important;
            border-radius:8px!important;
            overflow:hidden!important;
            box-shadow:var(--sh1)!important;
        }
        .btn-location-ctrl{
            display:flex!important;align-items:center!important;justify-content:center!important;
            width:36px!important;height:36px!important;
            background:var(--sur)!important;
            color:var(--txt)!important;
            border:none!important;
            border-radius:0!important;
            box-shadow:none!important;
            cursor:pointer!important;
            font-size:.95rem!important;
            transition:background .15s,color .15s!important;
            padding:0!important;
        }
        .btn-location-ctrl:hover{background:#f1f5f9!important;color:var(--p)!important}
        body.dark-mode .btn-location-ctrl{background:var(--sur)!important;color:var(--txt)!important}
        body.dark-mode .btn-location-ctrl:hover{background:rgba(148,163,184,.15)!important;color:var(--p)!important}

        /* ══════════════════════ TOMBOL FULLSCREEN ══════════════════════ */
        .leaflet-control-fullscreen{
            margin:0 10px 6px 10px !important;
            border:1px solid var(--bdr)!important;
            border-radius:8px!important;
            overflow:hidden!important;
            box-shadow:var(--sh1)!important;
        }
        .btn-fullscreen-ctrl{
            display:flex!important;align-items:center!important;justify-content:center!important;
            width:36px!important;height:36px!important;
            background:var(--sur)!important;
            color:var(--txt)!important;
            border:none!important;
            border-radius:0!important;
            box-shadow:none!important;
            cursor:pointer!important;
            font-size:.95rem!important;
            transition:background .15s,color .15s!important;
            padding:0!important;
        }
        .btn-fullscreen-ctrl:hover{background:#f1f5f9!important;color:var(--p)!important}
        body.dark-mode .btn-fullscreen-ctrl{background:var(--sur)!important;color:var(--txt)!important}
        body.dark-mode .btn-fullscreen-ctrl:hover{background:rgba(148,163,184,.15)!important;color:var(--p)!important}

        /* ══════════════════════ BASEMAP SWITCHER ══════════════════════ */
        .basemap-ctrl{
            position:absolute;
            top:14px;right:14px;
            z-index:999;
        }
        .basemap-btn{
            display:flex;align-items:center;gap:7px;
            background:var(--sur);
            border:1px solid var(--bdr);
            border-radius:8px;
            padding:7px 12px;
            font-size:.78rem;font-weight:600;color:var(--txt);
            cursor:pointer;
            box-shadow:var(--sh2);
            transition:all .18s;
            white-space:nowrap;
        }
        .basemap-btn:hover{background:#f8fafc;border-color:#cbd5e1}
        .basemap-btn i{font-size:.75rem;color:var(--muted)}
        .basemap-btn .caret{font-size:.6rem;color:var(--muted);margin-left:2px;transition:transform .2s}
        .basemap-btn.open .caret{transform:rotate(180deg)}

        .basemap-dropdown{
            position:absolute;top:calc(100% + 6px);right:0;
            background:var(--sur);
            border:1px solid var(--bdr);
            border-radius:10px;
            box-shadow:var(--sh3);
            min-width:200px;
            overflow:hidden;
            display:none;
            animation:dropIn .15s ease;
        }
        @keyframes dropIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}
        .basemap-dropdown.open{display:block}
        .bm-group-label{
            font-size:.62rem;font-weight:700;color:var(--muted);
            text-transform:uppercase;letter-spacing:.08em;
            padding:10px 14px 4px;
        }
        .bm-item{
            display:flex;align-items:center;gap:10px;
            padding:9px 14px;cursor:pointer;
            font-size:.82rem;color:var(--txt);font-weight:500;
            transition:background .15s;
            border-left:3px solid transparent;
        }
        .bm-item:hover{background:rgba(30,41,59,.05)}
        .bm-item.active{background:rgba(30,41,59,.07);border-left-color:var(--p);font-weight:600}
        .bm-item-icon{
            width:28px;height:20px;border-radius:4px;
            border:1px solid var(--bdr);flex-shrink:0;
            overflow:hidden;font-size:.5rem;
            display:flex;align-items:center;justify-content:center;
            background:#e2e8f0;
        }
        .bm-sep{height:1px;background:var(--bdr);margin:4px 0}

        /* ── Custom popup ── */
        .leaflet-popup-content-wrapper{border-radius:12px!important;box-shadow:var(--sh3)!important;padding:0!important;overflow:hidden;border:1px solid var(--bdr)}
        .leaflet-popup-content{margin:0!important;width:auto!important}
        .custom-btn-primary{background:var(--p);color:#fff;border:none;padding:8px 14px;border-radius:8px;cursor:pointer;width:100%;font-size:.8rem;font-weight:600;transition:all .2s;font-family:'Inter',sans-serif}
        .custom-btn-primary:hover{background:var(--p2)}

        @media(max-width:768px){
            .sidebar{position:fixed;top:58px;left:0;bottom:0;z-index:1200;box-shadow:8px 0 30px rgba(0,0,0,.28)}
            .sidebar.collapsed{width:0}
            .sb-tab{top:58px;bottom:0;height:auto}
            .brand-title{font-size:.7rem}
            .brand-subtitle{font-size:.55rem}
            .sb-backdrop{display:block;opacity:0;pointer-events:none;transition:opacity .3s}
            .sb-backdrop.show{opacity:1;pointer-events:auto}
        }

        /* ══ Custom Scrollbar Global ══ */
        ::-webkit-scrollbar{width:6px;height:6px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:var(--bdr);border-radius:6px;transition:background .2s}
        ::-webkit-scrollbar-thumb:hover{background:var(--muted)}
        ::-webkit-scrollbar-corner{background:transparent}
        /* Firefox */
        *{scrollbar-width:thin;scrollbar-color:var(--bdr) transparent}
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('logo-brebes.jpeg') }}" alt="Logo" style="width:38px;height:38px;object-fit:contain;margin-right:11px;border-radius:7px">
                <div>
                    <span class="brand-title">PEMERINTAH KABUPATEN BREBES</span>
                    <span class="brand-subtitle">DINAS PERINDUSTRIAN DAN TENAGA KERJA</span>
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
                        <li class="nav-item"><a class="nav-link active" href="{{ route('map') }}"><i class="fas fa-map me-1"></i>Peta</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('charts') }}"><i class="fas fa-chart-bar me-1"></i>Grafik</a></li>
                        <li class="nav-item"><a class="nav-link btn-nav-pill" href="/admin/login"><i class="fas fa-lock" style="font-size:.72rem"></i>Admin</a></li>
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

    <div class="map-wrapper" id="mapWrapper">
        <!-- Backdrop mobile (tutup sidebar dengan tap di luar) -->
        <div class="sb-backdrop" id="sbBackdrop" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sb-header">
                <div class="sb-title">Daftar Kecamatan</div>
                <div class="sb-desc">Klik untuk lihat data pencari kerja</div>
            </div>
            <div class="sb-toolbar">
                <div class="sb-search-box">
                    <i class="fas fa-search search-ic"></i>
                    <input type="text" id="searchInput" placeholder="Cari kecamatan..." oninput="filterDistricts(this.value)">
                    <button class="sb-clear" id="sbClear" onclick="clearSearch()" aria-label="Hapus pencarian"><i class="fas fa-times"></i></button>
                </div>
                <button class="sb-sort-btn" id="sbSort" onclick="toggleSort()" title="A–Z"><i class="fas fa-arrow-down-a-z"></i></button>
            </div>
            <div class="sb-list" id="districts-list">
                <div class="text-center py-4" style="color:var(--muted)"><i class="fas fa-spinner fa-spin"></i> Memuat...</div>
            </div>
            <div class="sb-footer">
                <div class="sbf-info">
                    <div class="sbf-label">Total Pencari Kerja</div>
                    <div class="sbf-num" id="sbGrandTotal">—</div>
                </div>
            </div>
            <div class="sb-legend">
                <div class="sb-leg-title">Legenda</div>
                <div class="sb-leg-grid">
                    <div class="sb-leg-item">
                        <div class="sb-leg-poly"><svg viewBox="0 0 14 9" fill="none"><polygon points="7,1 13,4 11,8 3,8 1,4" fill="rgba(30,41,59,.1)" stroke="#334155" stroke-width="1.4" stroke-linejoin="round"/></svg></div>
                        <span>Kecamatan</span>
                    </div>
                    <div class="sb-leg-item">
                        <div class="sb-leg-ic" style="background:#16a34a"><i class="fas fa-umbrella-beach"></i></div>
                        <span>Wisata</span>
                    </div>
                    <div class="sb-leg-item">
                        <div class="sb-leg-ic" style="background:#0ea5e9"><i class="fas fa-mosque"></i></div>
                        <span>Masjid</span>
                    </div>
                    <div class="sb-leg-item">
                        <div class="sb-leg-ic" style="background:#ef4444"><i class="fas fa-hospital"></i></div>
                        <span>Rumah Sakit</span>
                    </div>
                    <div class="sb-leg-item">
                        <div class="sb-leg-ic" style="background:#f59e0b"><i class="fas fa-store"></i></div>
                        <span>Pasar</span>
                    </div>
                    <div class="sb-leg-item">
                        <div class="sb-leg-ic" style="background:#8b5cf6"><i class="fas fa-school"></i></div>
                        <span>Sekolah</span>
                    </div>
                    <div class="sb-leg-item">
                        <div class="sb-leg-ic" style="background:#1e293b"><i class="fas fa-landmark"></i></div>
                        <span>Pemerintahan</span>
                    </div>
                    <div class="sb-leg-item">
                        <div class="sb-leg-ic" style="background:#1d4ed8"><i class="fas fa-shield-alt"></i></div>
                        <span>Polisi</span>
                    </div>
                    <div class="sb-leg-item">
                        <div class="sb-leg-ic" style="background:#78716c"><i class="fas fa-train"></i></div>
                        <span>Stasiun KA</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Sidebar tab toggle -->
        <button class="sb-tab" id="sbTab" onclick="toggleSidebar()" data-tooltip="Sembunyikan" aria-label="Toggle Sidebar">
            <i class="fas fa-chevron-left sb-tab-icon" id="sbTabIcon"></i>
        </button>

        <!-- Map -->
        <div id="map">
            <!-- Basemap Switcher -->
            <div class="basemap-ctrl" id="basemapCtrl">
                <button class="basemap-btn" id="basemapBtn" onclick="toggleBasemapDropdown()">
                    <i class="fas fa-layer-group"></i>
                    <span id="basemapLabel">Peta Dasar</span>
                    <i class="fas fa-chevron-down caret" id="basemapCaret"></i>
                </button>
                <div class="basemap-dropdown" id="basemapDropdown">
                    <div class="bm-group-label">Ringan</div>
                    <div class="bm-item active" id="bm-stadia" onclick="switchBasemap('stadia')">
                        <div class="bm-item-icon" style="background:#f8fafc;color:#94a3b8">●</div>
                        Stadia Smooth
                    </div>
                    <div class="bm-item" id="bm-osm" onclick="switchBasemap('osm')">
                        <div class="bm-item-icon" style="background:#e8f5e9;color:#388e3c">●</div>
                        OpenStreetMap
                    </div>
                    <div class="bm-sep"></div>
                    <div class="bm-group-label">Satelit</div>
                    <div class="bm-item" id="bm-google-sat" onclick="switchBasemap('google-sat')">
                        <div class="bm-item-icon" style="background:#1a2e1a;color:#4caf50">◼</div>
                        Google Satellite
                    </div>
                    <div class="bm-item" id="bm-google-hybrid" onclick="switchBasemap('google-hybrid')">
                        <div class="bm-item-icon" style="background:#1e2a1e;color:#66bb6a">⊞</div>
                        Google Hybrid
                    </div>
                    <div class="bm-sep"></div>
                    <div class="bm-group-label">Lainnya</div>
                    <div class="bm-item" id="bm-topo" onclick="switchBasemap('topo')">
                        <div class="bm-item-icon" style="background:#e8f4f8;color:#1976d2">≋</div>
                        Topografi (ESRI)
                    </div>
                    <div class="bm-item" id="bm-dark" onclick="switchBasemap('dark')">
                        <div class="bm-item-icon" style="background:#1a1a2e;color:#7986cb">●</div>
                        Dark (Stadia)
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var BASE_URL = '{{ rtrim(url('/'), '/') }}';
        var chartLabels = @json($chartData['labels'] ?? []);
        var chartTotals = @json($chartData['totals'] ?? []);

        // ── Pemetaan label kecamatan → total pencari kerja ──
        function normName(s){ return String(s||'').toLowerCase().replace(/\s*kecamatan\s*/g,'').trim(); }
        var totalsMap = {};
        (chartLabels||[]).forEach(function(l,i){ totalsMap[normName(l)] = +chartTotals[i] || 0; });
        var grandTotal = (chartTotals||[]).reduce(function(a,b){ return a + (+b||0); }, 0);
        var maxDistrictTotal = Math.max.apply(null, [1].concat((chartTotals||[]).map(Number)));

        // Map init
        var map = L.map('map', {zoomControl:false}).setView([-6.8833, 108.9000], 10);

        // Zoom control di kiri atas
        L.control.zoom({position:'topleft'}).addTo(map);

        // ══ Tombol Lokasi — kanan bawah ══
        var LocationControl = L.Control.extend({
            options:{position:'bottomright'},
            onAdd:function(map){
                var div = L.DomUtil.create('div','leaflet-control-location leaflet-bar');
                div.innerHTML = '<button class="btn-location-ctrl" onclick="getUserLocation()" title="Lokasi Saya"><i class="fas fa-location-dot"></i></button>';
                L.DomEvent.disableClickPropagation(div);
                return div;
            }
        });
        new LocationControl().addTo(map);

        // ══ Tombol Fullscreen — di bawah tombol lokasi (kanan bawah) ══
        var isFullscreen = false;
        var FullscreenControl = L.Control.extend({
            options:{position:'bottomright'},
            onAdd:function(map){
                var div = L.DomUtil.create('div','leaflet-control-fullscreen leaflet-bar');
                div.innerHTML = '<button class="btn-fullscreen-ctrl" id="btnFullscreen" onclick="toggleFullscreen()" title="Fullscreen"><i class="fas fa-expand" id="fsIcon"></i></button>';
                L.DomEvent.disableClickPropagation(div);
                return div;
            }
        });
        new FullscreenControl().addTo(map);

        L.control.scale({position:'bottomleft'}).addTo(map);

        // ══ Basemap layers ══
        var basemaps = {
            'stadia': L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth/{z}/{x}/{y}{r}.png',{maxZoom:20,attribution:'© Stadia | © OSM'}),
            'osm':    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,subdomains:'abc',attribution:'© OSM'}),
            'google-sat':    L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}',{maxZoom:20,subdomains:['mt0','mt1','mt2','mt3'],attribution:'Google'}),
            'google-hybrid': L.tileLayer('http://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}',{maxZoom:20,subdomains:['mt0','mt1','mt2','mt3'],attribution:'Google'}),
            'topo': L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}',{maxZoom:19,attribution:'© ESRI'}),
            'dark': L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png',{maxZoom:20,attribution:'© Stadia | © OSM'}),
        };
        var currentBasemap = 'stadia';
        basemaps[currentBasemap].addTo(map);

        var bmLabels = {
            'stadia':'Stadia Smooth','osm':'OpenStreetMap',
            'google-sat':'Google Satellite','google-hybrid':'Google Hybrid',
            'topo':'Topografi (ESRI)','dark':'Dark (Stadia)'
        };

        function switchBasemap(key){
            if(key === currentBasemap) { closeBasemapDropdown(); return; }
            map.removeLayer(basemaps[currentBasemap]);
            basemaps[key].addTo(map);
            basemaps[key].bringToBack();
            currentBasemap = key;
            document.getElementById('basemapLabel').textContent = bmLabels[key];
            document.querySelectorAll('.bm-item').forEach(el=>el.classList.remove('active'));
            document.getElementById('bm-'+key)?.classList.add('active');
            closeBasemapDropdown();
        }

        function toggleBasemapDropdown(){
            var dd = document.getElementById('basemapDropdown');
            var btn = document.getElementById('basemapBtn');
            var open = dd.classList.toggle('open');
            btn.classList.toggle('open', open);
        }

        function closeBasemapDropdown(){
            document.getElementById('basemapDropdown').classList.remove('open');
            document.getElementById('basemapBtn').classList.remove('open');
        }

        // Tutup dropdown klik luar
        document.addEventListener('click', function(e){
            if(!document.getElementById('basemapCtrl').contains(e.target)) closeBasemapDropdown();
        });

        function formatNumber(n){return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g,".")}

        // Simpan centroid tiap kecamatan dari GeoJSON (akurat, bukan hardcoded)
        var districtCentroids = {};

        function calcCentroid(feature){
            // Ambil semua koordinat dari polygon/multipolygon lalu rata-rata
            var coords = [];
            function collectCoords(c){
                if(typeof c[0] === 'number'){ coords.push(c); }
                else { c.forEach(collectCoords); }
            }
            collectCoords(feature.geometry.coordinates);
            if(!coords.length) return null;
            var lat = coords.reduce(function(s,c){ return s+c[1]; },0) / coords.length;
            var lng = coords.reduce(function(s,c){ return s+c[0]; },0) / coords.length;
            return [lat, lng];
        }

        function getDistrictCoordinates(name){
            return districtCentroids[name] || null;
        }

        function showJobSeekerDetail(districtName){
            fetch(`${BASE_URL}/api/chart-data?district=${encodeURIComponent(districtName)}`)
            .then(r=>r.json())
            .then(data=>{
                let tot=0,m=0,f=0;
                const levels=[{code:'SD',label:'SD / Sederajat'},{code:'SMP',label:'SMP / Sederajat'},{code:'SMA',label:'SMA / Sederajat'},{code:'S1',label:'S1 / Sarjana'}];
                let edHtml='';
                levels.forEach(lv=>{
                    const it=data[lv.code]||{male:0,female:0,total:0};
                    tot+=it.total;m+=it.male;f+=it.female;
                    edHtml+=`<div style="margin-bottom:8px;padding:8px;background:rgba(30,41,59,.05);border-radius:7px">
                        <div style="font-size:11px;font-weight:600;margin-bottom:4px">🎓 ${lv.label}</div>
                        <div style="font-size:11px;color:#64748b">♂ Laki-laki: <strong>${it.male.toLocaleString('id-ID')}</strong> &nbsp; ♀ Perempuan: <strong>${it.female.toLocaleString('id-ID')}</strong></div>
                    </div>`;
                });
                const popup=`
                <div style="font-family:'Inter',sans-serif;min-width:280px;overflow:hidden">
                    <div style="background:linear-gradient(135deg,#0f172a,#1e293b);padding:14px 16px">
                        <div style="font-size:1rem;font-weight:700;color:#fff"><i class="fas fa-briefcase"></i> ${districtName}</div>
                        <div style="font-size:.7rem;color:rgba(255,255,255,.75)">Data Pencari Kerja</div>
                    </div>
                    <div style="padding:14px">
                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;margin-bottom:14px">
                            <div style="text-align:center;background:#eff6ff;border-radius:9px;padding:10px">
                                <div style="font-size:1.1rem;font-weight:800;color:#1e293b">${tot.toLocaleString('id-ID')}</div>
                                <div style="font-size:.65rem;color:#64748b">Total</div>
                            </div>
                            <div style="text-align:center;background:#f0fdf4;border-radius:9px;padding:10px">
                                <div style="font-size:1.1rem;font-weight:800;color:#16a34a">${m.toLocaleString('id-ID')}</div>
                                <div style="font-size:.65rem;color:#64748b">Laki-laki</div>
                            </div>
                            <div style="text-align:center;background:#fff1f2;border-radius:9px;padding:10px">
                                <div style="font-size:1.1rem;font-weight:800;color:#e11d48">${f.toLocaleString('id-ID')}</div>
                                <div style="font-size:.65rem;color:#64748b">Perempuan</div>
                            </div>
                        </div>
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin-bottom:8px">Per Pendidikan</div>
                        ${edHtml}
                        <button onclick="exportDistrictData('${districtName}')" class="custom-btn-primary" style="margin-top:8px">
                            <i class="fas fa-download"></i> Ekspor CSV
                        </button>
                    </div>
                </div>`;
                const coords=getDistrictCoordinates(districtName);
                if(coords) L.popup({maxWidth:320}).setLatLng(coords).setContent(popup).openOn(map);
                else console.warn('Centroid tidak ditemukan untuk:', districtName);
            })
            .catch(e=>console.error('Error:',e));
        }

        var userLocationMarker = null;

        function getUserLocation(){
            if(!navigator.geolocation){
                alert('Geolocation tidak didukung browser ini.');
                return;
            }
            navigator.geolocation.getCurrentPosition(function(pos){
                var lat = pos.coords.latitude;
                var lng = pos.coords.longitude;
                var acc = Math.round(pos.coords.accuracy);

                // Hapus marker lama kalau ada
                if(userLocationMarker){ map.removeLayer(userLocationMarker); userLocationMarker=null; }

                // Custom marker: dot + pulse se-tema
                var icon = L.divIcon({
                    className:'',
                    iconSize:[32,32],
                    iconAnchor:[16,16],
                    popupAnchor:[0,-18],
                    html:'<div class="user-marker">'
                        + '<div class="user-marker-pulse2"></div>'
                        + '<div class="user-marker-pulse"></div>'
                        + '<div class="user-marker-dot"></div>'
                        + '</div>'
                });

                // Popup
                var popupContent =
                    '<div class="user-popup">'
                    + '<div class="user-popup-head"><i class="fas fa-location-dot"></i> Lokasi Anda</div>'
                    + '<div class="user-popup-body">'
                    +   '<div class="user-popup-coords">'
                    +     '<i class="fas fa-crosshairs" style="margin-right:5px;opacity:.5"></i>'
                    +     lat.toFixed(6) + ', ' + lng.toFixed(6) + '<br>'
                    +     '<i class="fas fa-circle-dot" style="margin-right:5px;opacity:.5"></i>'
                    +     'Akurasi ±' + acc + ' m'
                    +   '</div>'
                    +   '<button class="user-popup-remove" onclick="removeUserLocation()">'
                    +     '<i class="fas fa-trash-can" style="margin-right:5px"></i>Hapus Marker'
                    +   '</button>'
                    + '</div>'
                    + '</div>';

                userLocationMarker = L.marker([lat, lng], {icon:icon, zIndexOffset:1000})
                    .bindPopup(popupContent, {maxWidth:220, minWidth:180})
                    .addTo(map)
                    .openPopup();

                map.setView([lat, lng], 15, {animate:true});

            }, function(){
                alert('Tidak dapat mengambil lokasi. Pastikan izin lokasi diaktifkan.');
            }, {enableHighAccuracy:true, timeout:10000});
        }

        function removeUserLocation(){
            if(userLocationMarker){ map.removeLayer(userLocationMarker); userLocationMarker=null; }
            map.closePopup();
        }

        // ══ Fullscreen toggle ══
        var isFullscreen = false;
        function toggleFullscreen(){
            var el   = document.documentElement;
            var icon = document.getElementById('fsIcon');
            if(!isFullscreen){
                if(el.requestFullscreen)           el.requestFullscreen();
                else if(el.webkitRequestFullscreen) el.webkitRequestFullscreen();
                else if(el.msRequestFullscreen)     el.msRequestFullscreen();
            } else {
                if(document.exitFullscreen)           document.exitFullscreen();
                else if(document.webkitExitFullscreen) document.webkitExitFullscreen();
                else if(document.msExitFullscreen)     document.msExitFullscreen();
            }
        }
        document.addEventListener('fullscreenchange', syncFsIcon);
        document.addEventListener('webkitfullscreenchange', syncFsIcon);
        function syncFsIcon(){
            isFullscreen = !!document.fullscreenElement || !!document.webkitFullscreenElement;
            var icon = document.getElementById('fsIcon');
            var btn  = document.getElementById('btnFullscreen');
            if(icon){ icon.className = isFullscreen ? 'fas fa-compress' : 'fas fa-expand'; }
            if(btn){  btn.title = isFullscreen ? 'Keluar Fullscreen' : 'Fullscreen'; }
            setTimeout(()=>map.invalidateSize(), 200);
        }

        var allDistricts=[];
        fetch('{{ asset('data/brebes-districts.geojson') }}')
        .then(r=>r.json())
        .then(data=>{
            var colors=['#334155','#e74c3c','#27ae60','#f39c12','#8e44ad','#16a085','#e67e22','#2980b9','#c0392b','#1abc9c','#d35400','#7f8c8d','#2c3e50','#f1c40f','#e91e63','#9c27b0','#4caf50'];
            data.features.forEach(function(feature,index){
                var name=feature.properties.kecamatan||feature.properties.nama||'Kecamatan';
                name=name.replace('Kecamatan ','');
                var color=colors[index%colors.length];
                // Hitung centroid dari GeoJSON langsung
                var centroid = calcCentroid(feature);
                if(centroid) districtCentroids[name] = centroid;
                allDistricts.push({name:name,color:color,total:totalsMap[normName(name)] ?? null});
                L.geoJSON(feature,{
                    style:{color:'#1e293b',weight:1,opacity:0.5,fillColor:color,fillOpacity:0.25},
                    onEachFeature:function(ft,layer){
                        layer.bindTooltip(`<b>${name}</b>`,{permanent:false,direction:'center',className:'leaflet-tooltip'});
                        layer.bindPopup(`
                            <div style="font-family:'Inter',sans-serif;min-width:200px;padding:4px">
                                <h5 style="color:${color};margin-bottom:8px;font-size:.9rem"><i class="fas fa-map-marker-alt"></i> ${name}</h5>
                                <p style="font-size:.78rem;color:#64748b;margin-bottom:4px"><strong>Kabupaten:</strong> Brebes</p>
                                <p style="font-size:.78rem;color:#64748b;margin-bottom:10px"><strong>Provinsi:</strong> Jawa Tengah</p>
                                <button onclick="showJobSeekerDetail('${name}')" class="custom-btn-primary">
                                    <i class="fas fa-briefcase"></i> Lihat Data Pencari Kerja
                                </button>
                            </div>`);
                        layer.on('mouseover',()=>layer.setStyle({fillOpacity:0.5,weight:1.5,color:'#1e293b',opacity:0.8}));
                        layer.on('mouseout',()=>layer.setStyle({fillOpacity:0.25,weight:1,color:'#1e293b',opacity:0.5}));
                        layer.on('click',()=>{
                            document.querySelectorAll('.district-item').forEach(el=>el.classList.remove('active'));
                            const el=document.querySelector(`.district-item[data-name="${name}"]`);
                            if(el){el.classList.add('active');el.scrollIntoView({behavior:'smooth',block:'nearest'})}
                        });
                    }
                }).addTo(map);
            });
            renderSidebar(allDistricts);
        });

        // ══ Sidebar: render, sort, filter, reset ══
        var sortMode = 'az'; // 'az' | 'desc' | 'asc'

        function renderSidebar(list){
            if(!list.length){
                document.getElementById('districts-list').innerHTML =
                    '<div class="sb-empty"><i class="fas fa-magnifying-glass"></i>Tidak ada kecamatan yang cocok.</div>';
                return;
            }
            var sorted = list.slice().sort(function(a,b){
                if(sortMode === 'desc') return (b.total||0) - (a.total||0);
                if(sortMode === 'asc')  return (a.total||0) - (b.total||0);
                return a.name.localeCompare(b.name,'id');
            });
            var html = sorted.map(function(d){
                var metaHtml = '';
                if(d.total != null){
                    var pct = Math.max(4, Math.round((d.total / maxDistrictTotal) * 100));
                    metaHtml = '<div class="di-meta">'
                        + '<span class="di-total">' + formatNumber(d.total) + '</span>'
                        + '<div class="di-bar"><span style="background:' + d.color + '" data-w="' + pct + '"></span></div>'
                        + '</div>';
                }
                return '<div class="district-item" data-name="' + d.name + '" onclick="sidebarClick(\'' + d.name + '\')">'
                     +   '<div class="di-dot" style="background:' + d.color + '"></div>'
                     +   '<div class="di-info">'
                     +     '<div class="di-name">' + d.name + '</div>'
                     +     metaHtml
                     +   '</div>'
                     +   '<i class="fas fa-chevron-right di-arr"></i>'
                     + '</div>';
            }).join('');
            document.getElementById('districts-list').innerHTML = html;
            requestAnimationFrame(function(){
                document.querySelectorAll('#districts-list .di-bar span').forEach(function(el){
                    el.style.width = el.getAttribute('data-w') + '%';
                });
            });
        }

        function sidebarClick(name){
            document.querySelectorAll('.district-item').forEach(el=>el.classList.remove('active'));
            const el=document.querySelector(`.district-item[data-name="${name}"]`);
            if(el) el.classList.add('active');
            showJobSeekerDetail(name);
            const c=getDistrictCoordinates(name);
            if(c) map.setView(c,13,{animate:true});
        }

        function filterDistricts(val){
            var clearBtn = document.getElementById('sbClear');
            if(clearBtn) clearBtn.classList.toggle('show', !!val);
            const q=(val||'').toLowerCase();
            const filtered=allDistricts.filter(d=>d.name.toLowerCase().includes(q));
            renderSidebar(filtered);
        }

        function clearSearch(){
            var inp = document.getElementById('searchInput');
            if(!inp) return;
            inp.value = '';
            inp.focus();
            filterDistricts('');
        }

        function toggleSort(){
            // Siklus: az → desc (terbanyak) → asc (tersedikit) → az
            sortMode = sortMode === 'az' ? 'desc' : sortMode === 'desc' ? 'asc' : 'az';
            var btn = document.getElementById('sbSort');
            if(btn){
                var icons = { az:'fa-arrow-down-a-z', desc:'fa-arrow-down-short-wide', asc:'fa-arrow-up-short-wide' };
                var titles = { az:'A–Z', desc:'Terbanyak → Tersedikit', asc:'Tersedikit → Terbanyak' };
                btn.innerHTML = '<i class="fas ' + icons[sortMode] + '"></i>';
                btn.title = titles[sortMode];
                btn.classList.toggle('active', sortMode !== 'az');
            }
            filterDistricts(document.getElementById('searchInput')?.value || '');
        }

        function resetMapView(){
            map.setView([-6.8833, 108.9000], 10, {animate:true});
            map.closePopup();
            document.querySelectorAll('.district-item').forEach(el=>el.classList.remove('active'));
        }

        // ══ Sidebar toggle via tab ══
        var sbOpen = true;
        var SB_WIDTH = 280;

        function setSbTabPos(){
            var tab = document.getElementById('sbTab');
            if(tab) tab.style.left = (sbOpen ? SB_WIDTH : 0) + 'px';
        }

        function updateSbBackdrop(){
            var bd = document.getElementById('sbBackdrop');
            if(bd) bd.classList.toggle('show', sbOpen && window.innerWidth <= 768);
        }

        function toggleSidebar(){
            sbOpen = !sbOpen;
            var sb   = document.getElementById('sidebar');
            var tab  = document.getElementById('sbTab');
            var icon = document.getElementById('sbTabIcon');
            sb.classList.toggle('collapsed', !sbOpen);
            setSbTabPos();
            updateSbBackdrop();
            icon.className = sbOpen
                ? 'fas fa-chevron-left sb-tab-icon'
                : 'fas fa-chevron-right sb-tab-icon';
            tab.setAttribute('data-tooltip', sbOpen ? 'Sembunyikan' : 'Tampilkan');
            tab.setAttribute('aria-label',   sbOpen ? 'Sembunyikan Sidebar' : 'Tampilkan Sidebar');
            setTimeout(() => map.invalidateSize(), 350);
        }

        document.addEventListener('DOMContentLoaded', function(){
            setSbTabPos();
            var gt = document.getElementById('sbGrandTotal');
            if(gt) gt.textContent = grandTotal > 0 ? formatNumber(grandTotal) : '—';
            if(window.innerWidth <= 768 && sbOpen){ toggleSidebar(); }
            updateSbBackdrop();
        });
        window.addEventListener('resize', updateSbBackdrop);

        // ── Shortcut keyboard: "/" fokus pencarian, Esc bersihkan ──
        document.addEventListener('keydown', function(e){
            var inp = document.getElementById('searchInput');
            if(!inp) return;
            if(e.key === '/' && document.activeElement !== inp){
                e.preventDefault();
                if(sbOpen === false) toggleSidebar();
                inp.focus();
            }
            if(e.key === 'Escape' && document.activeElement === inp){
                clearSearch();
                inp.blur();
            }
        });

        // ══ Places / POI ══
        // Marker: lingkaran warna + ikon Font Awesome putih di tengah
        function makePinIcon(color, faClass){
            return L.divIcon({
                className:'',
                iconSize:[28,28],
                iconAnchor:[14,14],
                popupAnchor:[0,-14],
                html:`<div style="
                    width:28px;height:28px;border-radius:50%;
                    background:${color};
                    border:2.5px solid #fff;
                    box-shadow:0 2px 6px rgba(0,0,0,.25);
                    display:flex;align-items:center;justify-content:center;
                ">
                    <i class="${faClass}" style="color:#fff;font-size:11px;line-height:1"></i>
                </div>`
            });
        }

        // Font Awesome class per kategori
        var POI_ICONS = {
            wisata:     'fas fa-umbrella-beach',
            masjid:     'fas fa-mosque',
            rumahsakit: 'fas fa-hospital',
            pasar:      'fas fa-store',
            sekolah:    'fas fa-school',
            pemerintah: 'fas fa-landmark',
            polisi:     'fas fa-shield-alt',
            stasiun:    'fas fa-train',
        };

        var places = [
            // Wisata
            {name:'Pantai Randusanga Indah',   lat:-6.858, lng:109.014, type:'wisata',      desc:'Pantai populer di Brebes utara'},
            {name:'Telaga Renjeng',            lat:-7.253, lng:109.012, type:'wisata',      desc:'Danau kawah vulkanik di Paguyangan'},
            {name:'Curug Gomblang',            lat:-7.228, lng:109.025, type:'wisata',      desc:'Air terjun di Sirampog'},
            {name:'Objek Wisata Cipanas',      lat:-7.195, lng:108.885, type:'wisata',      desc:'Pemandian air panas Bantarkawung'},
            // Masjid
            {name:'Masjid Agung Brebes',       lat:-6.869, lng:109.038, type:'masjid',      desc:'Masjid utama Kabupaten Brebes'},
            {name:'Masjid Agung Bumiayu',      lat:-7.233, lng:108.983, type:'masjid',      desc:'Masjid utama Kecamatan Bumiayu'},
            // Rumah Sakit
            {name:'RSUD Brebes',               lat:-6.874, lng:109.045, type:'rumahsakit',  desc:'Rumah Sakit Umum Daerah Brebes'},
            {name:'RS Islam Bhakti Rahayu',    lat:-6.871, lng:109.041, type:'rumahsakit',  desc:'RS Islam di Brebes kota'},
            {name:'RSUD Bumiayu',              lat:-7.230, lng:108.986, type:'rumahsakit',  desc:'Rumah Sakit Daerah Bumiayu'},
            // Pasar
            {name:'Pasar Brebes',              lat:-6.868, lng:109.040, type:'pasar',       desc:'Pasar tradisional pusat kota'},
            {name:'Pasar Bumiayu',             lat:-7.228, lng:108.981, type:'pasar',       desc:'Pasar utama wilayah selatan'},
            {name:'Pasar Ketanggungan',        lat:-6.924, lng:108.904, type:'pasar',       desc:'Pasar Kecamatan Ketanggungan'},
            // Sekolah / Kampus
            {name:'SMAN 1 Brebes',             lat:-6.873, lng:109.044, type:'sekolah',     desc:'SMA Negeri 1 Brebes'},
            {name:'SMKN 1 Bumiayu',            lat:-7.232, lng:108.979, type:'sekolah',     desc:'SMK Negeri 1 Bumiayu'},
            // Pemerintahan
            {name:'Kantor Bupati Brebes',      lat:-6.870, lng:109.042, type:'pemerintah',  desc:'Pusat pemerintahan Kab. Brebes'},
            {name:'Alun-alun Brebes',          lat:-6.869, lng:109.038, type:'pemerintah',  desc:'Pusat kota Brebes'},
            // Polisi
            {name:'Polres Brebes',             lat:-6.872, lng:109.043, type:'polisi',      desc:'Kepolisian Resor Brebes'},
            // Stasiun
            {name:'Stasiun Brebes',            lat:-6.864, lng:109.034, type:'stasiun',     desc:'Stasiun KA Brebes'},
            {name:'Stasiun Larangan',          lat:-6.976, lng:108.959, type:'stasiun',     desc:'Stasiun KA Larangan'},
            {name:'Stasiun Ketanggungan Barat',lat:-6.930, lng:108.887, type:'stasiun',     desc:'Stasiun KA Ketanggungan Barat'},
        ];

        var pColors = {
            wisata:     '#16a34a',
            masjid:     '#0ea5e9',
            rumahsakit: '#ef4444',
            pasar:      '#f59e0b',
            sekolah:    '#8b5cf6',
            pemerintah: '#1e293b',
            polisi:     '#1d4ed8',
            stasiun:    '#78716c',
        };

        places.forEach(function(p){
            var icon = makePinIcon(pColors[p.type], POI_ICONS[p.type] || POI_ICONS.wisata);
            L.marker([p.lat, p.lng], {icon: icon})
              .bindPopup(`
                <div style="font-family:'Inter',sans-serif;padding:4px 2px;min-width:160px">
                    <div style="font-size:.82rem;font-weight:700;color:#0f172a;margin-bottom:3px">${p.name}</div>
                    <div style="font-size:.72rem;color:#64748b">${p.desc}</div>
                </div>`, {maxWidth:220})
              .addTo(map);
        });

        function exportDistrictData(name){
            fetch(`${BASE_URL}/api/chart-data?district=${encodeURIComponent(name)}`).then(r=>r.json()).then(data=>{
                let rows=[['Kecamatan: '+name],[''],['Tingkat Pendidikan','Laki-laki','Perempuan','Total']];
                const levels=[{code:'SD',label:'SD / Sederajat'},{code:'SMP',label:'SMP / Sederajat'},{code:'SMA',label:'SMA / Sederajat'},{code:'S1',label:'S1 / Sarjana'}];
                let tl=0,tp=0;
                levels.forEach(l=>{const it=data[l.code]||{male:0,female:0,total:0};tl+=it.male;tp+=it.female;rows.push([l.label,it.male,it.female,it.total])});
                rows.push([''],['Total',tl,tp,tl+tp],[''],['Sumber: Dinperinaker Kabupaten Brebes']);
                const csv=rows.map(r=>r.join(',')).join('\n');
                const blob=new Blob(['\uFEFF'+csv],{type:'text/csv;charset=utf-8;'});
                const a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download=`pencari_kerja_${name}.csv`;a.click();
            });
        }

        if(localStorage.getItem('showUserLocation')==='true'){
            localStorage.removeItem('showUserLocation');
            setTimeout(getUserLocation,500);
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function applyDarkMode(d){document.body.classList.toggle('dark-mode',d);const ic=document.getElementById('toggleIcon');if(ic)ic.textContent=d?'☀️':'🌙'}
        function toggleDarkMode(){const d=!document.body.classList.contains('dark-mode');localStorage.setItem('darkMode',d);applyDarkMode(d)}
        document.addEventListener('DOMContentLoaded',()=>applyDarkMode(localStorage.getItem('darkMode')==='true'));
        function confirmLogout(e){e.preventDefault();Swal.fire({title:'Apakah Anda yakin?',text:'Anda akan keluar!',icon:'warning',showCancelButton:true,confirmButtonColor:'#2563eb',cancelButtonColor:'#ef4444',confirmButtonText:'Ya, Logout!',cancelButtonText:'Batal'}).then(r=>{if(r.isConfirmed)document.getElementById('logout-form').submit()})}
    </script>
</body>
</html>
