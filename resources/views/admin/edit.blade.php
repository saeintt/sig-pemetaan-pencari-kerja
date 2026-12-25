@extends('layouts.app')

@section('title', 'Admin Panel — WebGIS Brebes')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root{
        --p:#2563eb;--p2:#1d4ed8;--ac:#0ea5e9;--p-rgb:37,99,235;
        --bg:#f1f5f9;--sur:#fff;--txt:#0f172a;--muted:#64748b;--bdr:#e2e8f0;
        --success:#16a34a;--danger:#dc2626;--warning:#d97706;
        --sh1:0 1px 2px rgba(0,0,0,.05),0 1px 3px rgba(0,0,0,.07);
        --sh2:0 1px 3px rgba(0,0,0,.05),0 4px 6px rgba(0,0,0,.05),0 10px 20px rgba(0,0,0,.04);
        --sh3:0 10px 15px rgba(0,0,0,.04),0 20px 25px rgba(0,0,0,.06);
        --r:14px;--rs:9px;
    }
    body.dark-mode{
        --p:#3b82f6;--p2:#2563eb;--ac:#38bdf8;--p-rgb:59,130,246;
        --bg:#0b0f1a;--sur:#111827;--txt:#f1f5f9;--muted:#94a3b8;--bdr:#1f2937;
        --success:#22c55e;--danger:#ef4444;--warning:#f59e0b;
        --sh1:0 1px 3px rgba(0,0,0,.2);
        --sh2:0 4px 6px rgba(0,0,0,.2),0 10px 20px rgba(0,0,0,.3);
        --sh3:0 10px 15px rgba(0,0,0,.3),0 20px 25px rgba(0,0,0,.4);
    }

    body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--txt);transition:background .3s,color .3s}

    /* ── Admin Page Layout ── */
    .admin-wrap{max-width:1300px;margin:0 auto;padding:28px 20px 60px}

    /* ── Page Header ── */
    .admin-page-header{
        display:flex;align-items:flex-start;justify-content:space-between;
        gap:16px;margin-bottom:28px;flex-wrap:wrap;
    }
    .admin-page-title{font-size:1.4rem;font-weight:800;color:var(--txt);letter-spacing:-.025em;margin-bottom:4px}
    .admin-page-subtitle{font-size:.82rem;color:var(--muted);display:flex;align-items:center;gap:6px}
    .admin-breadcrumb{display:flex;align-items:center;gap:5px;font-size:.76rem;color:var(--muted);margin-bottom:6px}
    .admin-breadcrumb a{color:var(--muted);text-decoration:none;transition:color .15s}
    .admin-breadcrumb a:hover{color:var(--p)}
    .admin-breadcrumb span{color:var(--bdr)}

    /* ── Alert Messages ── */
    .admin-alert{
        display:flex;align-items:flex-start;gap:12px;
        border-radius:var(--r);padding:14px 16px;margin-bottom:20px;
        border:1px solid;animation:alertIn .25s ease;
    }
    @keyframes alertIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:none}}
    .admin-alert.success{
        background:rgba(22,163,74,.07);border-color:rgba(22,163,74,.2);
    }
    .admin-alert.success .alert-icon{color:var(--success)}
    .admin-alert.error{
        background:rgba(220,38,38,.07);border-color:rgba(220,38,38,.2);
    }
    .admin-alert.error .alert-icon{color:var(--danger)}
    .alert-icon{font-size:.9rem;margin-top:1px;flex-shrink:0}
    .alert-body{flex:1}
    .alert-title{font-size:.84rem;font-weight:600;color:var(--txt);margin-bottom:2px}
    .alert-desc{font-size:.8rem;color:var(--muted)}
    .alert-desc ul{margin:4px 0 0 14px;padding:0}
    .alert-desc li{margin-bottom:2px}
    .alert-close{background:none;border:none;color:var(--muted);cursor:pointer;padding:2px;line-height:1;font-size:16px;transition:color .15s}
    .alert-close:hover{color:var(--txt)}

    /* ── Cards ── */
    .a-card{
        background:var(--sur);border-radius:var(--r);
        border:1px solid var(--bdr);
        box-shadow:var(--sh2);
        margin-bottom:24px;
        overflow:hidden;
        transition:background .3s,border-color .3s;
    }
    .a-card-header{
        padding:18px 22px;border-bottom:1px solid var(--bdr);
        display:flex;align-items:center;justify-content:space-between;gap:12px;
        flex-wrap:wrap;
        transition:border-color .3s;
    }
    .a-card-header-left{display:flex;align-items:center;gap:11px}
    .a-card-icon{
        width:36px;height:36px;border-radius:9px;
        display:flex;align-items:center;justify-content:center;
        flex-shrink:0;
    }
    .a-card-icon.blue{background:rgba(var(--p-rgb),.1)}
    .a-card-icon.blue i{color:var(--p);font-size:.85rem}
    .a-card-icon.red{background:rgba(220,38,38,.1)}
    .a-card-icon.red i{color:var(--danger);font-size:.85rem}
    .a-card-icon.gray{background:rgba(100,116,139,.1)}
    .a-card-icon.gray i{color:var(--muted);font-size:.85rem}
    .a-card-title{font-size:.92rem;font-weight:700;color:var(--txt)}
    .a-card-subtitle{font-size:.74rem;color:var(--muted);margin-top:1px}
    .a-card-body{padding:22px}

    /* ── Stats Row ── */
    .admin-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px}
    .a-stat{
        background:var(--sur);border-radius:var(--r);padding:18px 20px;
        border:1px solid var(--bdr);box-shadow:var(--sh1);
        display:flex;align-items:center;gap:14px;
        transition:all .2s;
    }
    .a-stat:hover{box-shadow:var(--sh2);transform:translateY(-2px)}
    .a-stat-icon{width:44px;height:44px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .a-stat-num{font-size:1.6rem;font-weight:800;color:var(--txt);line-height:1;letter-spacing:-.025em}
    .a-stat-label{font-size:.72rem;color:var(--muted);font-weight:500;text-transform:uppercase;letter-spacing:.04em;margin-top:2px}

    /* ── Form ── */
    .form-grid{display:grid;grid-template-columns:1fr;gap:14px}
    .form-row-cols{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
    .f-group{display:flex;flex-direction:column;gap:6px}
    .f-label{font-size:.74rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.05em}
    .f-label span{color:var(--danger);margin-left:2px}
    .f-input{
        padding:9px 12px;border:1.5px solid var(--bdr);border-radius:var(--rs);
        font-size:.86rem;font-family:'Inter',sans-serif;
        background:var(--sur);color:var(--txt);
        transition:border-color .15s,box-shadow .15s;outline:none;width:100%;
    }
    .f-input:focus{border-color:rgba(var(--p-rgb),.5);box-shadow:0 0 0 3px rgba(var(--p-rgb),.1)}
    .f-input::placeholder{color:var(--muted)}
    .edu-group-label{
        font-size:.78rem;font-weight:700;color:var(--txt);
        padding:8px 10px;background:var(--bg);border-radius:var(--rs);
        display:flex;align-items:center;gap:7px;margin-bottom:8px;
        border:1px solid var(--bdr);
    }
    .edu-group-label .edu-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}

    /* ── Buttons ── */
    .btn-primary-admin{
        display:inline-flex;align-items:center;gap:8px;
        background:var(--p);color:#fff;border:none;border-radius:9px;
        padding:9px 18px;font-size:.84rem;font-weight:600;font-family:'Inter',sans-serif;
        cursor:pointer;transition:all .18s;
        box-shadow:0 1px 2px rgba(0,0,0,.08),0 2px 8px rgba(var(--p-rgb),.25);
    }
    .btn-primary-admin:hover{background:var(--p2);transform:translateY(-1px);box-shadow:0 4px 12px rgba(var(--p-rgb),.35)}
    .btn-success-admin{
        display:inline-flex;align-items:center;gap:7px;
        background:rgba(22,163,74,.1);color:var(--success);border:1px solid rgba(22,163,74,.2);
        border-radius:8px;padding:6px 12px;font-size:.78rem;font-weight:600;font-family:'Inter',sans-serif;
        cursor:pointer;transition:all .15s;white-space:nowrap;
    }
    .btn-success-admin:hover{background:var(--success);color:#fff;border-color:var(--success)}
    .btn-danger-admin{
        display:inline-flex;align-items:center;gap:7px;
        background:rgba(220,38,38,.08);color:var(--danger);border:1px solid rgba(220,38,38,.15);
        border-radius:8px;padding:6px 12px;font-size:.78rem;font-weight:600;font-family:'Inter',sans-serif;
        cursor:pointer;transition:all .15s;text-decoration:none;white-space:nowrap;
    }
    .btn-danger-admin:hover{background:var(--danger);color:#fff;border-color:var(--danger)}

    /* ── Table ── */
    .admin-table{width:100%;border-collapse:collapse}
    .admin-table th{
        font-size:.7rem;font-weight:700;color:var(--muted);
        text-transform:uppercase;letter-spacing:.06em;
        padding:11px 14px;text-align:left;
        background:var(--bg);border-bottom:2px solid var(--bdr);
        white-space:nowrap;
        transition:background .3s;
    }
    .admin-table td{
        padding:11px 14px;border-bottom:1px solid var(--bdr);
        font-size:.84rem;color:var(--txt);vertical-align:middle;
        transition:background .15s,border-color .3s;
    }
    .admin-table tr:last-child td{border-bottom:none}
    .admin-table tr:hover td{background:rgba(var(--p-rgb),.03)}
    .district-name-cell{
        font-weight:600;font-size:.85rem;color:var(--txt);
        display:flex;align-items:center;gap:8px;
    }
    .district-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
    .edu-badge{
        display:inline-flex;align-items:center;gap:5px;
        background:rgba(var(--p-rgb),.07);color:var(--p);
        border-radius:50px;padding:2px 9px;font-size:.72rem;font-weight:700;
        letter-spacing:.03em;
    }
    .table-num-input{
        width:88px;padding:6px 9px;border:1.5px solid var(--bdr);
        border-radius:7px;font-size:.82rem;text-align:right;
        font-family:'Inter',sans-serif;background:var(--sur);color:var(--txt);
        outline:none;transition:border-color .15s;
    }
    .table-num-input:focus{border-color:rgba(var(--p-rgb),.4);box-shadow:0 0 0 2px rgba(var(--p-rgb),.08)}
    .total-cell{font-weight:700;color:var(--txt);font-size:.85rem}

    /* ── Table Filter ── */
    .table-controls{
        display:flex;align-items:center;gap:10px;flex-wrap:wrap;
    }
    .table-search{
        flex:1;min-width:180px;max-width:280px;
        padding:8px 12px 8px 34px;border:1.5px solid var(--bdr);
        border-radius:9px;font-size:.82rem;font-family:'Inter',sans-serif;
        background:var(--sur);color:var(--txt);outline:none;
        transition:border-color .15s;position:relative;
    }
    .table-search:focus{border-color:rgba(var(--p-rgb),.4)}
    .search-wrap{position:relative}
    .search-wrap i{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:.75rem;pointer-events:none}
    .table-count{font-size:.76rem;color:var(--muted);white-space:nowrap}

    /* ── Delete District ── */
    .delete-district-form{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap}
    .delete-select{
        flex:1;min-width:200px;padding:9px 12px;
        border:1.5px solid var(--bdr);border-radius:var(--rs);
        font-size:.86rem;font-family:'Inter',sans-serif;
        background:var(--sur);color:var(--txt);outline:none;cursor:pointer;
        transition:border-color .15s;
    }
    .delete-select:focus{border-color:rgba(220,38,38,.4)}
    .btn-delete-district{
        display:inline-flex;align-items:center;gap:8px;
        background:var(--danger);color:#fff;border:none;border-radius:9px;
        padding:9px 16px;font-size:.84rem;font-weight:600;font-family:'Inter',sans-serif;
        cursor:pointer;transition:all .18s;white-space:nowrap;
        box-shadow:0 1px 2px rgba(0,0,0,.1),0 2px 8px rgba(220,38,38,.25);
    }
    .btn-delete-district:hover{background:#b91c1c;transform:translateY(-1px);box-shadow:0 4px 12px rgba(220,38,38,.35)}

    @media(max-width:900px){
        .form-row-cols{grid-template-columns:repeat(2,1fr)}
        .admin-stats{grid-template-columns:1fr 1fr}
    }
    @media(max-width:580px){
        .form-row-cols{grid-template-columns:1fr}
        .admin-stats{grid-template-columns:1fr}
        .admin-wrap{padding:16px 12px 40px}
    }
</style>
@endpush

@section('content')
<div class="admin-wrap">

    <!-- ── Page Header ── -->
    <div class="admin-page-header">
        <div>
            <div class="admin-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span>/</span>
                <span>Admin Panel</span>
            </div>
            <h1 class="admin-page-title">Manajemen Data Pencari Kerja</h1>
            <p class="admin-page-subtitle"><i class="fas fa-database" style="color:var(--p);font-size:.72rem"></i>Kabupaten Brebes — Data Dinas Perindustrian &amp; Tenaga Kerja</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('export.all') }}" class="btn-primary-admin" style="text-decoration:none">
                <i class="fas fa-download" style="font-size:.78rem"></i>Ekspor Semua
            </a>
        </div>
    </div>

    <!-- ── Stats Summary ── -->
    <div class="admin-stats">
        <div class="a-stat">
            <div class="a-stat-icon" style="background:rgba(37,99,235,.1)"><i class="fas fa-map-pin" style="color:#2563eb;font-size:.85rem"></i></div>
            <div>
                <div class="a-stat-num">{{ $districts->count() }}</div>
                <div class="a-stat-label">Kecamatan Aktif</div>
            </div>
        </div>
        <div class="a-stat">
            <div class="a-stat-icon" style="background:rgba(16,185,129,.1)"><i class="fas fa-database" style="color:#10b981;font-size:.85rem"></i></div>
            <div>
                <div class="a-stat-num">{{ $data->count() }}</div>
                <div class="a-stat-label">Total Record</div>
            </div>
        </div>
        <div class="a-stat">
            <div class="a-stat-icon" style="background:rgba(245,158,11,.1)"><i class="fas fa-users" style="color:#f59e0b;font-size:.85rem"></i></div>
            <div>
                <div class="a-stat-num">{{ number_format($data->sum('total_seekers'), 0, ',', '.') }}</div>
                <div class="a-stat-label">Total Pencari Kerja</div>
            </div>
        </div>
    </div>

    <!-- ── Flash Messages ── -->
    @if(session('success'))
        <div class="admin-alert success" id="successAlert">
            <i class="fas fa-check-circle alert-icon"></i>
            <div class="alert-body">
                <div class="alert-title">Berhasil</div>
                <div class="alert-desc">{{ session('success') }}</div>
            </div>
            <button class="alert-close" onclick="this.closest('.admin-alert').remove()">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="admin-alert error" id="errorAlert">
            <i class="fas fa-exclamation-circle alert-icon"></i>
            <div class="alert-body">
                <div class="alert-title">Terjadi Kesalahan</div>
                <div class="alert-desc">
                    <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            </div>
            <button class="alert-close" onclick="this.closest('.admin-alert').remove()">&times;</button>
        </div>
    @endif

    <!-- ── Form Tambah Kecamatan ── -->
    <div class="a-card">
        <div class="a-card-header">
            <div class="a-card-header-left">
                <div class="a-card-icon blue"><i class="fas fa-plus"></i></div>
                <div>
                    <div class="a-card-title">Tambah Kecamatan Baru</div>
                    <div class="a-card-subtitle">Isi nama kecamatan dan data pencari kerja per jenjang pendidikan</div>
                </div>
            </div>
        </div>
        <div class="a-card-body">
            <form method="POST" action="{{ route('admin.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="f-group">
                        <div class="f-label">Nama Kecamatan<span>*</span></div>
                        <input type="text" name="district_name" class="f-input" placeholder="Contoh: Brebes" required>
                    </div>

                    <div>
                        <div style="font-size:.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:12px">Data per Jenjang Pendidikan</div>
                        <div class="form-row-cols">
                            <div>
                                <div class="edu-group-label"><span class="edu-dot" style="background:#3b82f6"></span>SD / Sederajat</div>
                                <div class="f-group" style="margin-bottom:8px"><div class="f-label">Laki-laki<span>*</span></div><input type="number" name="sd_male" class="f-input" placeholder="0" min="0" required></div>
                                <div class="f-group"><div class="f-label">Perempuan<span>*</span></div><input type="number" name="sd_female" class="f-input" placeholder="0" min="0" required></div>
                            </div>
                            <div>
                                <div class="edu-group-label"><span class="edu-dot" style="background:#10b981"></span>SMP / Sederajat</div>
                                <div class="f-group" style="margin-bottom:8px"><div class="f-label">Laki-laki<span>*</span></div><input type="number" name="smp_male" class="f-input" placeholder="0" min="0" required></div>
                                <div class="f-group"><div class="f-label">Perempuan<span>*</span></div><input type="number" name="smp_female" class="f-input" placeholder="0" min="0" required></div>
                            </div>
                            <div>
                                <div class="edu-group-label"><span class="edu-dot" style="background:#f59e0b"></span>SMA / Sederajat</div>
                                <div class="f-group" style="margin-bottom:8px"><div class="f-label">Laki-laki<span>*</span></div><input type="number" name="sma_male" class="f-input" placeholder="0" min="0" required></div>
                                <div class="f-group"><div class="f-label">Perempuan<span>*</span></div><input type="number" name="sma_female" class="f-input" placeholder="0" min="0" required></div>
                            </div>
                            <div>
                                <div class="edu-group-label"><span class="edu-dot" style="background:#ef4444"></span>S1 / Sarjana</div>
                                <div class="f-group" style="margin-bottom:8px"><div class="f-label">Laki-laki<span>*</span></div><input type="number" name="s1_male" class="f-input" placeholder="0" min="0" required></div>
                                <div class="f-group"><div class="f-label">Perempuan<span>*</span></div><input type="number" name="s1_female" class="f-input" placeholder="0" min="0" required></div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="btn-primary-admin">
                            <i class="fas fa-plus" style="font-size:.75rem"></i>Simpan Kecamatan Baru
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Tabel Data ── -->
    <div class="a-card">
        <div class="a-card-header">
            <div class="a-card-header-left">
                <div class="a-card-icon gray"><i class="fas fa-table"></i></div>
                <div>
                    <div class="a-card-title">Data Pencari Kerja</div>
                    <div class="a-card-subtitle">{{ $data->count() }} record dari {{ $districts->count() }} kecamatan</div>
                </div>
            </div>
            <div class="table-controls">
                <div class="search-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" class="table-search" id="tableSearch" placeholder="Cari kecamatan..." oninput="filterTable(this.value)">
                </div>
                <div class="table-count" id="tableCount">{{ $data->count() }} data</div>
            </div>
        </div>
        <div style="overflow-x:auto">
            <table class="admin-table" id="dataTable">
                <thead>
                    <tr>
                        <th>Kecamatan</th>
                        <th>Pendidikan</th>
                        <th style="text-align:right">Laki-laki</th>
                        <th style="text-align:right">Perempuan</th>
                        <th style="text-align:right">Total</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @php
                        $eduColors = ['SD'=>'#3b82f6','SMP'=>'#10b981','SMA'=>'#f59e0b','S1'=>'#ef4444'];
                        $districtColors = ['Brebes'=>'#3b82f6','Bulakamba'=>'#10b981','Wanasari'=>'#f59e0b','Losari'=>'#ef4444','Brebes'=>'#8b5cf6','Jatibarang'=>'#ec4899','Songgom'=>'#06b6d4','Tanjung'=>'#f97316','Larangan'=>'#84cc16','Kersana'=>'#a855f7','Ketanggungan'=>'#14b8a6','Banjarharjo'=>'#f43f5e','Bumiayu'=>'#6366f1','Tonjong'=>'#22c55e','Sirampog'=>'#eab308','Paguyangan'=>'#64748b','Bantarkawung'=>'#78716c','Salem'=>'#71717a'];
                        $di = 0; $prevDistrict = '';
                    @endphp
                    @foreach($data as $item)
                    @if($item->district_name !== $prevDistrict)
                        @php $prevDistrict = $item->district_name; @endphp
                    @endif
                    <tr data-district="{{ strtolower($item->district_name) }}">
                        <td>
                            <div class="district-name-cell">
                                <div class="district-dot" style="background:{{ $eduColors[$item->education_level] ?? '#94a3b8' }}"></div>
                                {{ $item->district_name }}
                            </div>
                        </td>
                        <td><span class="edu-badge">{{ $item->education_level }}</span></td>
                        <form method="POST" action="{{ route('admin.update') }}" style="display:contents">
                            @csrf
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <td style="text-align:right">
                                <input type="number" name="male_seekers" value="{{ $item->male_seekers }}" class="table-num-input" min="0" required>
                            </td>
                            <td style="text-align:right">
                                <input type="number" name="female_seekers" value="{{ $item->female_seekers }}" class="table-num-input" min="0" required>
                            </td>
                            <td style="text-align:right"><span class="total-cell">{{ number_format($item->total_seekers, 0, ',', '.') }}</span></td>
                            <td style="text-align:center">
                                <div style="display:flex;gap:6px;justify-content:center">
                                    <button type="submit" class="btn-success-admin">
                                        <i class="fas fa-save" style="font-size:.7rem"></i>Simpan
                                    </button>
                        </form>
                                    <a href="{{ route('admin.destroy', $item->id) }}"
                                       class="btn-danger-admin"
                                       onclick="event.preventDefault();if(confirm('Hapus data {{ $item->district_name }} ({{ $item->education_level }})?'))document.getElementById('del-{{ $item->id }}').submit();">
                                        <i class="fas fa-trash" style="font-size:.7rem"></i>Hapus
                                    </a>
                                    <form id="del-{{ $item->id }}" action="{{ route('admin.destroy', $item->id) }}" method="POST" style="display:none">
                                        @csrf @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- ── Hapus per Kecamatan ── -->
    <div class="a-card">
        <div class="a-card-header">
            <div class="a-card-header-left">
                <div class="a-card-icon red"><i class="fas fa-trash-alt"></i></div>
                <div>
                    <div class="a-card-title">Hapus Semua Data per Kecamatan</div>
                    <div class="a-card-subtitle">Menghapus seluruh record pendidikan untuk satu kecamatan sekaligus</div>
                </div>
            </div>
        </div>
        <div class="a-card-body">
            <div style="background:rgba(220,38,38,.06);border:1px solid rgba(220,38,38,.15);border-radius:10px;padding:12px 14px;margin-bottom:16px;display:flex;align-items:flex-start;gap:10px">
                <i class="fas fa-exclamation-triangle" style="color:var(--danger);font-size:.82rem;margin-top:1px;flex-shrink:0"></i>
                <span style="color:var(--muted);font-size:.8rem;line-height:1.6">Tindakan ini akan menghapus <strong>semua record (SD, SMP, SMA, S1)</strong> untuk kecamatan yang dipilih secara permanen dan tidak dapat dibatalkan.</span>
            </div>
            <form method="POST" action="{{ route('admin.destroyDistrict') }}" onsubmit="return confirm('Yakin hapus SEMUA data kecamatan ini? Tindakan tidak dapat dibatalkan.')">
                @csrf @method('DELETE')
                <div class="delete-district-form">
                    <select name="district_name" class="delete-select" required>
                        <option value="">— Pilih Kecamatan yang Akan Dihapus —</option>
                        @foreach($districts as $district)
                            <option value="{{ $district }}">{{ $district }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-delete-district">
                        <i class="fas fa-trash" style="font-size:.78rem"></i>Hapus Semua Data
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function filterTable(val){
        const q=val.toLowerCase().trim();
        const rows=document.querySelectorAll('#tableBody tr');
        let visible=0;
        rows.forEach(r=>{
            const d=r.dataset.district||'';
            const show=!q||d.includes(q);
            r.style.display=show?'':'none';
            if(show)visible++;
        });
        document.getElementById('tableCount').textContent=visible+' data';
    }

    // Auto-dismiss alerts
    document.addEventListener('DOMContentLoaded',()=>{
        setTimeout(()=>{
            document.querySelectorAll('.admin-alert').forEach(el=>{
                el.style.transition='opacity .4s';el.style.opacity='0';
                setTimeout(()=>el.remove(),400);
            });
        },5000);
    });
</script>
@endpush
@endsection
