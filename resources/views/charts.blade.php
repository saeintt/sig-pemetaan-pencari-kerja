<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Data Pencari Kerja - WebGIS Brebes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root{
            --p:#1e293b;--p2:#0f172a;--ac:#334155;
            --bg:#f1f5f9;--sur:#fff;--txt:#0f172a;--muted:#64748b;--bdr:#e2e8f0;
            --sh1:0 1px 3px rgba(0,0,0,.07),0 1px 2px rgba(0,0,0,.04);
            --sh2:0 4px 20px rgba(0,0,0,.08),0 1px 4px rgba(0,0,0,.04);
            --sh3:0 12px 48px rgba(0,0,0,.1),0 4px 12px rgba(0,0,0,.05);
            --nb:rgba(255,255,255,.95);
        }
        body.dark-mode{
            --p:#94a3b8;--p2:#cbd5e1;--ac:#64748b;
            --bg:#0b0f1a;--sur:#141928;--txt:#f1f5f9;--muted:#94a3b8;--bdr:#1e2a40;
            --sh2:0 4px 20px rgba(0,0,0,.35);--sh3:0 12px 48px rgba(0,0,0,.5);
            --nb:rgba(20,25,40,.97);
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--txt);min-height:100vh;transition:background .3s,color .3s}

        /* ── Navbar ── */
        .navbar{background:var(--nb);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);border-bottom:1px solid var(--bdr);box-shadow:var(--sh2);padding:9px 0;position:sticky;top:0;z-index:1030;transition:background .3s,border-color .3s}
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
        body.dark-mode .dark-toggle{border-color:var(--p);background:rgba(37,99,235,.15)}
        body.dark-mode .dark-toggle::after{transform:translateX(19px);background:var(--p)}
        body.dark-mode .navbar-toggler{filter:invert(1)}

        /* ── Page Header ── */
        .page-header{
            background:#fff;
            padding:28px 0;
            border-bottom:1px solid var(--bdr);
        }
        .page-header::before{display:none}
        .page-header-inner{position:relative;z-index:2}
        .page-header h1{font-size:1.4rem;font-weight:800;color:var(--txt);margin-bottom:6px;letter-spacing:-.02em}
        .page-header p{color:var(--muted);font-size:.88rem}

        /* ── Filter Bar ── */
        .filter-bar{background:var(--sur);border-bottom:1px solid var(--bdr);padding:16px 0;position:sticky;top:58px;z-index:100;box-shadow:var(--sh1);transition:background .3s}
        .filter-label{font-size:.78rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px}
        .select-styled{border:1.5px solid var(--bdr);border-radius:10px;padding:9px 14px;font-size:.88rem;background:var(--sur);color:var(--txt);width:100%;outline:none;transition:all .2s;font-family:'Inter',sans-serif;cursor:pointer}
        .select-styled:focus{border-color:var(--p);box-shadow:0 0 0 3px rgba(30,41,59,.08)}
        body.dark-mode .select-styled option{background:var(--sur)}

        /* ── Main Content ── */
        .charts-wrap{padding:28px 0 60px}

        /* ── Summary Cards ── */
        .summary-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px}
        .sum-card{background:var(--sur);border-radius:16px;padding:20px;border:1px solid var(--bdr);box-shadow:var(--sh1);transition:all .3s;position:relative;overflow:hidden}
        .sum-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px}
        .sum-card.c1::before{background:linear-gradient(90deg,#1e293b,#334155)}
        .sum-card.c2::before{background:linear-gradient(90deg,#3b82f6,#60a5fa)}
        .sum-card.c3::before{background:linear-gradient(90deg,#f43f5e,#fb7185)}
        .sum-card.c4::before{background:linear-gradient(90deg,#8b5cf6,#a78bfa)}
        .sum-card:hover{transform:translateY(-4px);box-shadow:var(--sh3)}
        .sum-label{font-size:.72rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px}
        .sum-val{font-size:1.8rem;font-weight:800;color:var(--txt);line-height:1}
        .sum-icon{position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:2rem;opacity:.1}

        /* ── Chart Cards ── */
        .chart-card{background:var(--sur);border-radius:18px;padding:24px;border:1px solid var(--bdr);box-shadow:var(--sh2);margin-bottom:22px;transition:background .3s,border-color .3s}
        .chart-card:hover{box-shadow:var(--sh3)}
        .cc-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid var(--bdr)}
        .cc-title{font-size:.92rem;font-weight:700;color:var(--txt);display:flex;align-items:center;gap:8px}
        .cc-title .cc-dot{width:8px;height:8px;border-radius:50%;background:var(--p);flex-shrink:0}
        .cc-badge{background:rgba(30,41,59,.08);color:var(--p);border-radius:50px;padding:3px 10px;font-size:.72rem;font-weight:600}

        /* ── Table ── */
        .data-table{width:100%;border-collapse:collapse}
        .data-table th{background:var(--bg);font-size:.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;padding:10px 14px;border-bottom:2px solid var(--bdr)}
        .data-table td{padding:11px 14px;border-bottom:1px solid var(--bdr);font-size:.84rem;color:var(--txt);vertical-align:middle}
        .data-table tr:last-child td{border-bottom:none}
        .data-table tr:hover td{background:rgba(37,99,235,.04)}
        .edu-badge{display:inline-flex;align-items:center;gap:6px;font-weight:600}
        .edu-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
        .prog-mini{background:var(--bdr);height:6px;border-radius:3px;overflow:hidden;min-width:60px}
        .prog-mini-fill{height:100%;border-radius:3px;transition:width .6s ease}

        /* ── Empty / Info State ── */
        .empty-state{text-align:center;padding:60px 20px;color:var(--muted)}
        .empty-state .es-icon{font-size:3rem;margin-bottom:16px;opacity:.4}
        .empty-state h4{font-size:1rem;font-weight:600;color:var(--txt);margin-bottom:8px}
        .empty-state p{font-size:.85rem;color:var(--muted)}

        /* ── Footer ── */
        footer{background:#f8fafc;border-top:1px solid #e2e8f0;padding:24px 0;text-align:center;color:#94a3b8;font-size:.82rem}
        footer strong{color:#64748b}

        @media(max-width:768px){
            .summary-grid{grid-template-columns:1fr 1fr}
            .page-header h1{font-size:1.3rem}
        }
        @media(max-width:480px){
            .summary-grid{grid-template-columns:1fr}
        }

        /* ══ Custom Scrollbar Global ══ */
        ::-webkit-scrollbar{width:6px;height:6px}
        ::-webkit-scrollbar-track{background:transparent}
        ::-webkit-scrollbar-thumb{background:var(--bdr);border-radius:6px;transition:background .2s}
        ::-webkit-scrollbar-thumb:hover{background:var(--muted)}
        ::-webkit-scrollbar-corner{background:transparent}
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
                        <li class="nav-item"><a class="nav-link" href="{{ route('map') }}"><i class="fas fa-map me-1"></i>Peta</a></li>
                        <li class="nav-item"><a class="nav-link active" href="{{ route('charts') }}"><i class="fas fa-chart-bar me-1"></i>Grafik</a></li>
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

    <!-- Page Header -->
    <div class="page-header">
        <div class="container page-header-inner">
            <h1><i class="fas fa-chart-bar me-2"></i>Grafik Data Pencari Kerja</h1>
            <p>Analisis visual per kecamatan berdasarkan tingkat pendidikan dan gender &mdash; Kabupaten Brebes</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-md-4">
                    <div class="filter-label">Pilih Kecamatan</div>
                    <select id="districtSelect" class="select-styled" onchange="updateCharts()">
                        <option value="">-- Pilih Kecamatan --</option>
                        @foreach($districts as $district)
                            <option value="{{ $district }}">{{ $district }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-8 d-flex align-items-end">
                    <div id="selectedLabel" style="color:var(--muted);font-size:.84rem;padding-bottom:4px">
                        <i class="fas fa-info-circle me-1"></i> Pilih kecamatan untuk menampilkan grafik data pencari kerja
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Content -->
    <div class="charts-wrap">
        <div class="container">

            <!-- Empty State -->
            <div id="emptyState">
                <div class="chart-card">
                    <div class="empty-state">
                        <div class="es-icon"><i class="fas fa-chart-pie"></i></div>
                        <h4>Belum Ada Data Ditampilkan</h4>
                        <p>Pilih kecamatan dari dropdown di atas untuk mulai melihat grafik dan analisis data pencari kerja.</p>
                    </div>
                </div>
            </div>

            <!-- Charts Container -->
            <div id="chartsContainer" style="display:none">

                <!-- Summary Cards -->
                <div class="summary-grid">
                    <div class="sum-card c1">
                        <div class="sum-label">Total Pencari Kerja</div>
                        <div class="sum-val" id="totalSeekers">—</div>
                        <i class="fas fa-users sum-icon"></i>
                    </div>
                    <div class="sum-card c2">
                        <div class="sum-label">Laki-laki</div>
                        <div class="sum-val" id="totalMale">—</div>
                        <i class="fas fa-mars sum-icon"></i>
                    </div>
                    <div class="sum-card c3">
                        <div class="sum-label">Perempuan</div>
                        <div class="sum-val" id="totalFemale">—</div>
                        <i class="fas fa-venus sum-icon"></i>
                    </div>
                    <div class="sum-card c4">
                        <div class="sum-label">Rasio L : P</div>
                        <div class="sum-val" id="ratio" style="font-size:1.2rem">—</div>
                        <i class="fas fa-balance-scale sum-icon"></i>
                    </div>
                </div>

                <!-- Bar Chart + Doughnut row -->
                <div class="row g-4 mb-0">
                    <div class="col-lg-8">
                        <div class="chart-card">
                            <div class="cc-header">
                                <div class="cc-title"><div class="cc-dot"></div> Perbandingan per Tingkat Pendidikan</div>
                                <span class="cc-badge">Bar Chart</span>
                            </div>
                            <canvas id="barChart" style="max-height:340px"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="chart-card h-100">
                            <div class="cc-header">
                                <div class="cc-title"><div class="cc-dot" style="background:#f43f5e"></div> Distribusi Gender</div>
                                <span class="cc-badge">Doughnut</span>
                            </div>
                            <canvas id="genderChart" style="max-height:260px"></canvas>
                            <div id="genderLegend" style="margin-top:16px;font-size:.8rem;text-align:center;color:var(--muted)"></div>
                        </div>
                    </div>
                </div>

                <!-- Pie charts row -->
                <div class="row g-4 mb-0">
                    <div class="col-md-6">
                        <div class="chart-card">
                            <div class="cc-header">
                                <div class="cc-title"><div class="cc-dot" style="background:#3b82f6"></div> Laki-laki per Pendidikan</div>
                                <span class="cc-badge">Pie</span>
                            </div>
                            <canvas id="maleChart" style="max-height:280px"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-card">
                            <div class="cc-header">
                                <div class="cc-title"><div class="cc-dot" style="background:#f43f5e"></div> Perempuan per Pendidikan</div>
                                <span class="cc-badge">Pie</span>
                            </div>
                            <canvas id="femaleChart" style="max-height:280px"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Horizontal Bar -->
                <div class="chart-card">
                    <div class="cc-header">
                        <div class="cc-title"><div class="cc-dot" style="background:#10b981"></div> Perbandingan Laki-laki vs Perempuan</div>
                        <span class="cc-badge">Grouped Bar</span>
                    </div>
                    <canvas id="compareChart" style="max-height:280px"></canvas>
                </div>

                <!-- Data Table -->
                <div class="chart-card">
                    <div class="cc-header">
                        <div class="cc-title"><div class="cc-dot" style="background:#8b5cf6"></div> Tabel Data Detail</div>
                        <span class="cc-badge">Tabel</span>
                    </div>
                    <div style="overflow-x:auto">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tingkat Pendidikan</th>
                                    <th>Laki-laki</th>
                                    <th>Perempuan</th>
                                    <th>Total</th>
                                    <th>Proporsi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <tr><td colspan="5" class="text-center" style="color:var(--muted)">Pilih kecamatan terlebih dahulu</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p><i class="fas fa-database me-1"></i> Sumber Data: <strong>DINPERINAKER Kabupaten Brebes</strong> &nbsp;|&nbsp; © 2025 WebGIS Data Pencari Kerja</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const BASE_URL = '{{ rtrim(url('/'), '/') }}';

        // Dark Mode
        function applyDarkMode(d){
            document.body.classList.toggle('dark-mode',d);
            const ic=document.getElementById('toggleIcon');
            if(ic)ic.textContent=d?'☀️':'🌙';
        }
        function toggleDarkMode(){const d=!document.body.classList.contains('dark-mode');localStorage.setItem('darkMode',d);applyDarkMode(d)}
        document.addEventListener('DOMContentLoaded',()=>applyDarkMode(localStorage.getItem('darkMode')==='true'));

        function confirmLogout(e){e.preventDefault();Swal.fire({title:'Apakah Anda yakin?',text:'Anda akan keluar!',icon:'warning',showCancelButton:true,confirmButtoncolor:'#1e293b',cancelButtonColor:'#ef4444',confirmButtonText:'Ya, Logout!',cancelButtonText:'Batal'}).then(r=>{if(r.isConfirmed)document.getElementById('logout-form').submit()})}

        // Charts
        let barChart, maleChart, femaleChart, genderChart, compareChart;
        const COLORS = ['#2563eb','#10b981','#f59e0b','#ef4444'];
        const COLORS_ALPHA = ['rgba(37,99,235,.8)','rgba(16,185,129,.8)','rgba(245,158,11,.8)','rgba(239,68,68,.8)'];

        function getChartDefaults(){
            const dark = document.body.classList.contains('dark-mode');
            return {
                color: dark ? '#94a3b8' : '#64748b',
                gridColor: dark ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.06)',
                font: "'Inter', sans-serif"
            };
        }

        async function updateCharts(){
            const district = document.getElementById('districtSelect').value;
            if(!district){
                document.getElementById('chartsContainer').style.display = 'none';
                document.getElementById('emptyState').style.display = 'block';
                document.getElementById('selectedLabel').innerHTML = '<i class="fas fa-info-circle me-1"></i> Pilih kecamatan untuk menampilkan grafik';
                return;
            }

            document.getElementById('chartsContainer').style.display = 'block';
            document.getElementById('emptyState').style.display = 'none';
            document.getElementById('selectedLabel').innerHTML = `<i class="fas fa-map-pin me-1" style="color:var(--p)"></i> Menampilkan data: <strong>${district}</strong>`;
            document.getElementById('totalSeekers').textContent = '…';

            try{
                const res = await fetch(`${BASE_URL}/api/chart-data?district=${encodeURIComponent(district)}`);
                const data = await res.json();

                let totSeekers=0, totMale=0, totFemale=0;
                const levels = [
                    {code:'SD', label:'SD / Sederajat',   color:COLORS[0]},
                    {code:'SMP',label:'SMP / Sederajat',  color:COLORS[1]},
                    {code:'SMA',label:'SMA / Sederajat',  color:COLORS[2]},
                    {code:'S1', label:'S1 / Sarjana',     color:COLORS[3]}
                ];
                const barData=[],maleData=[],femaleData=[],labels=[];

                levels.forEach(l=>{
                    const it=data[l.code]||{male:0,female:0,total:0};
                    totSeekers+=it.total; totMale+=it.male; totFemale+=it.female;
                    barData.push(it.total); maleData.push(it.male); femaleData.push(it.female);
                    labels.push(l.label);
                });

                document.getElementById('totalSeekers').textContent = totSeekers.toLocaleString('id-ID');
                document.getElementById('totalMale').textContent = totMale.toLocaleString('id-ID');
                document.getElementById('totalFemale').textContent = totFemale.toLocaleString('id-ID');
                const ratio = totMale && totFemale ? (totMale/totFemale).toFixed(2) : '—';
                document.getElementById('ratio').innerHTML = `${ratio}<span style="font-size:.7em;font-weight:400;color:var(--muted);display:block">L/P</span>`;

                // Table
                const tbody = document.getElementById('tableBody');
                tbody.innerHTML = '';
                levels.forEach((l,i)=>{
                    const it=data[l.code]||{male:0,female:0,total:0};
                    const pct = totSeekers>0?((it.total/totSeekers)*100).toFixed(1):0;
                    tbody.innerHTML += `<tr>
                        <td><div class="edu-badge"><div class="edu-dot" style="background:${l.color}"></div>${l.label}</div></td>
                        <td>${it.male.toLocaleString('id-ID')}</td>
                        <td>${it.female.toLocaleString('id-ID')}</td>
                        <td><strong>${it.total.toLocaleString('id-ID')}</strong></td>
                        <td><div style="display:flex;align-items:center;gap:8px">
                            <div class="prog-mini" style="flex:1"><div class="prog-mini-fill" style="background:${l.color};width:${pct}%"></div></div>
                            <span style="font-size:.78rem;color:var(--muted);min-width:36px">${pct}%</span>
                        </div></td>
                    </tr>`;
                });

                const cfg = getChartDefaults();
                const baseOpts = {
                    plugins:{legend:{labels:{font:{family:cfg.font},color:cfg.color}}},
                    color: cfg.color
                };

                [barChart,maleChart,femaleChart,genderChart,compareChart].forEach(c=>{if(c)c.destroy()});

                // Bar
                barChart = new Chart(document.getElementById('barChart'),{
                    type:'bar',
                    data:{labels,datasets:[{
                        label:'Total Pencari Kerja',data:barData,
                        backgroundColor:COLORS_ALPHA,borderColor:COLORS,borderWidth:1.5,borderRadius:8,borderSkipped:false
                    }]},
                    options:{...baseOpts,responsive:true,plugins:{...baseOpts.plugins,legend:{display:false}},
                        scales:{
                            y:{beginAtZero:true,grid:{color:cfg.gridColor},ticks:{color:cfg.color,font:{family:cfg.font},callback:v=>v.toLocaleString('id-ID')}},
                            x:{grid:{display:false},ticks:{color:cfg.color,font:{family:cfg.font}}}
                        }}
                });

                // Gender Doughnut
                genderChart = new Chart(document.getElementById('genderChart'),{
                    type:'doughnut',
                    data:{labels:['Laki-laki','Perempuan'],datasets:[{data:[totMale,totFemale],backgroundColor:['rgba(30,41,59,.85)','rgba(244,63,94,.85)'],borderWidth:0,hoverOffset:6}]},
                    options:{...baseOpts,cutout:'65%',plugins:{...baseOpts.plugins,tooltip:{callbacks:{label:ctx=>`${ctx.label}: ${ctx.parsed.toLocaleString('id-ID')}`}}}}
                });
                document.getElementById('genderLegend').innerHTML=`<span style="color:#2563eb">♂ ${totMale.toLocaleString('id-ID')}</span> &nbsp; <span style="color:#f43f5e">♀ ${totFemale.toLocaleString('id-ID')}</span>`;

                // Male Pie
                maleChart = new Chart(document.getElementById('maleChart'),{
                    type:'pie',
                    data:{labels,datasets:[{data:maleData,backgroundColor:COLORS_ALPHA,borderWidth:0,hoverOffset:6}]},
                    options:{...baseOpts,plugins:{...baseOpts.plugins,tooltip:{callbacks:{label:ctx=>`${ctx.label}: ${ctx.parsed.toLocaleString('id-ID')}`}}}}
                });

                // Female Pie
                femaleChart = new Chart(document.getElementById('femaleChart'),{
                    type:'pie',
                    data:{labels,datasets:[{data:femaleData,backgroundColor:COLORS_ALPHA,borderWidth:0,hoverOffset:6}]},
                    options:{...baseOpts,plugins:{...baseOpts.plugins,tooltip:{callbacks:{label:ctx=>`${ctx.label}: ${ctx.parsed.toLocaleString('id-ID')}`}}}}
                });

                // Compare Bar
                compareChart = new Chart(document.getElementById('compareChart'),{
                    type:'bar',
                    data:{labels,datasets:[
                        {label:'Laki-laki',data:maleData,backgroundColor:'rgba(30,41,59,.8)',borderRadius:6},
                        {label:'Perempuan',data:femaleData,backgroundColor:'rgba(244,63,94,.8)',borderRadius:6}
                    ]},
                    options:{...baseOpts,responsive:true,
                        scales:{
                            y:{beginAtZero:true,grid:{color:cfg.gridColor},ticks:{color:cfg.color,font:{family:cfg.font},callback:v=>v.toLocaleString('id-ID')}},
                            x:{grid:{display:false},ticks:{color:cfg.color,font:{family:cfg.font}}}
                        }}
                });

            }catch(e){
                console.error(e);
                document.getElementById('totalSeekers').textContent='Error';
            }
        }
    </script>
</body>
</html>
