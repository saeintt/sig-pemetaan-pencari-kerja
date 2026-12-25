<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebGIS Kabupaten Brebes — Data Pencari Kerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --p:#1e293b;--p2:#0f172a;--ac:#334155;--p-rgb:30,41,59;
            --bg:#f1f5f9;--sur:#fff;--txt:#0f172a;--muted:#64748b;--bdr:#e2e8f0;
            --sh1:0 1px 3px rgba(0,0,0,.07),0 1px 2px rgba(0,0,0,.04);
            --sh2:0 4px 6px rgba(0,0,0,.04),0 10px 15px rgba(0,0,0,.06);
            --sh3:0 10px 15px rgba(0,0,0,.04),0 20px 25px rgba(0,0,0,.07),0 0 0 1px rgba(0,0,0,.02);
            --sh4:0 25px 50px rgba(0,0,0,.12),0 10px 20px rgba(0,0,0,.06);
            --nb:rgba(255,255,255,.92);
            --r:16px;--rs:10px;
        }
        body.dark-mode{
            --p:#94a3b8;--p2:#cbd5e1;--ac:#64748b;--p-rgb:148,163,184;
            --bg:#0b0f1a;--sur:#111827;--txt:#f1f5f9;--muted:#94a3b8;--bdr:#1f2937;
            --sh1:0 1px 3px rgba(0,0,0,.3);
            --sh2:0 4px 6px rgba(0,0,0,.2),0 10px 15px rgba(0,0,0,.3);
            --sh3:0 10px 15px rgba(0,0,0,.3),0 20px 25px rgba(0,0,0,.4);
            --sh4:0 25px 50px rgba(0,0,0,.5);
            --nb:rgba(17,24,39,.96);
        }
        *{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--txt);transition:background .3s,color .3s;overflow-x:hidden}

        /* ══════════════════════ NAVBAR ══════════════════════ */
        .navbar{
            background:var(--nb);
            backdrop-filter:saturate(180%) blur(20px);
            -webkit-backdrop-filter:saturate(180%) blur(20px);
            border-bottom:1px solid var(--bdr);
            box-shadow:0 1px 0 rgba(0,0,0,.06),var(--sh1);
            padding:11px 0;
            position:sticky;top:0;z-index:1030;
            transition:background .3s,border-color .3s;
        }
        .brand-title{font-size:.82rem;font-weight:700;color:var(--txt);display:block;letter-spacing:-.01em;line-height:1.3;transition:color .3s}
        .brand-subtitle{font-size:.58rem;color:var(--p);display:block;font-weight:500;letter-spacing:.01em}
        .nav-link{font-weight:500;font-size:.82rem;color:var(--muted)!important;padding:6px 12px!important;border-radius:var(--rs);transition:all .18s;position:relative}
        .nav-link:hover{color:var(--p)!important;background:rgba(var(--p-rgb),.07)}
        .nav-link.active{color:var(--p)!important;background:rgba(var(--p-rgb),.09)}
        .btn-nav-pill{
            display:inline-flex!important;align-items:center!important;gap:6px!important;
            background:transparent!important;
            color:var(--txt)!important;
            border:1.5px solid var(--bdr)!important;
            padding:5px 14px!important;
            border-radius:8px!important;
            font-weight:600!important;font-size:.8rem!important;
            letter-spacing:.01em!important;
            transition:all .2s!important;
            box-shadow:none!important;
        }
        .btn-nav-pill:hover{
            background:var(--p)!important;
            color:#fff!important;
            border-color:var(--p)!important;
            transform:translateY(-1px)!important;
            box-shadow:0 4px 12px rgba(var(--p-rgb),.18)!important;
        }
        .dark-toggle{
            background:var(--sur);border:1.5px solid var(--bdr);border-radius:50px;
            width:42px;height:23px;cursor:pointer;position:relative;margin-left:8px;
            transition:all .3s;flex-shrink:0;display:inline-flex;align-items:center;padding:0 3px;
            box-shadow:var(--sh1);
        }
        .dark-toggle::after{
            content:'';width:15px;height:15px;border-radius:50%;
            background:var(--muted);transition:transform .3s cubic-bezier(.4,0,.2,1),background .3s;
            position:absolute;left:3px;
        }
        .dark-toggle .toggle-icon{font-size:9px;margin-left:auto;line-height:1;pointer-events:none}
        body.dark-mode .dark-toggle{border-color:rgba(var(--p-rgb),.5);background:rgba(var(--p-rgb),.12)}
        body.dark-mode .dark-toggle::after{transform:translateX(19px);background:var(--p)}
        body.dark-mode .navbar-toggler{border-color:var(--bdr)!important;filter:invert(1)}

        /* ══════════════════════ HERO — SPLIT EDITORIAL ══════════════════════ */

        /* Hero wrapper: full viewport, dua kolom tidak simetris */
        .hero{
            position:relative;
            min-height:calc(100vh - 60px);
            display:grid;
            grid-template-columns:1fr;
            overflow:hidden;
            background:#fff;
        }

        /* Inner split: 42% copy | 58% map */
        .hero-split{
            display:grid;
            grid-template-columns:42% 1fr;
            min-height:calc(100vh - 60px);
        }

        /* ── LEFT PANEL ── */
        .hero-left{
            display:flex;flex-direction:column;justify-content:center;
            padding:0;
            background:#fff;
            position:relative;
            z-index:2;
        }
        .hero-left::after{
            content:'';
            position:absolute;top:0;right:0;bottom:0;width:1px;
            background:linear-gradient(to bottom,transparent,#e2e8f0 20%,#e2e8f0 80%,transparent);
        }
        .hero-left-inner{
            padding:64px 56px 64px max(24px, calc((100vw - 1200px)/2 + 24px));
            max-width:520px;
        }

        /* Main heading */
        .hero-heading{ margin-bottom:22px; }
        .hero-heading .h-label{
            display:block;
            font-size:.68rem;font-weight:600;letter-spacing:.12em;
            text-transform:uppercase;color:#94a3b8;
            margin-bottom:14px;
        }
        .hero-heading h1{
            font-size:clamp(1.75rem,2.4vw,2.4rem);
            font-weight:800;color:#0f172a;
            line-height:1.18;letter-spacing:-.03em;
            margin:0 0 10px;
        }
        .hero-heading .h-sub{
            font-size:.82rem;color:#64748b;font-weight:400;
            line-height:1.5;
        }

        /* Description */
        .hero-desc{
            font-size:.88rem;color:#64748b;
            line-height:1.8;
            margin-bottom:32px;
            margin-top:0;
        }

        /* CTA */
        .hero-cta{display:flex;flex-wrap:wrap;gap:10px}
        .btn-primary-hero{
            display:inline-flex;align-items:center;gap:7px;
            background:#0f172a;color:#fff;
            padding:10px 22px;border-radius:7px;
            font-weight:600;font-size:.84rem;text-decoration:none;
            box-shadow:0 1px 3px rgba(0,0,0,.12),0 4px 10px rgba(15,23,42,.18);
            transition:all .18s;letter-spacing:.01em;white-space:nowrap;
        }
        .btn-primary-hero:hover{background:#1e293b;color:#fff;transform:translateY(-1px);box-shadow:0 4px 8px rgba(0,0,0,.14),0 8px 16px rgba(15,23,42,.22)}
        .btn-secondary-hero{
            display:inline-flex;align-items:center;gap:7px;
            background:#fff;color:#334155;
            padding:9px 22px;border-radius:7px;font-weight:500;font-size:.84rem;
            text-decoration:none;border:1px solid #e2e8f0;
            transition:all .18s;letter-spacing:.01em;
            box-shadow:0 1px 2px rgba(0,0,0,.05);white-space:nowrap;
        }
        .btn-secondary-hero:hover{border-color:#cbd5e1;color:#0f172a;background:#f8fafc}

        /* ── RIGHT PANEL — FULL MAP ── */
        .hero-right{
            position:relative;
            overflow:hidden;
        }
        /* Map container takes full panel */
        #heroMapPreview{
            position:absolute;inset:0;
            width:100%;height:100%;
            cursor:grab;
            z-index:1;
            transition:filter .3s ease;
        }
        #heroMapPreview:active{cursor:grabbing}

        /* Hover overlay — blur + tombol */
        .map-hover-overlay{
            position:absolute;inset:0;z-index:15;
            display:flex;align-items:center;justify-content:center;
            opacity:0;
            transition:opacity .25s ease;
            pointer-events:none;
        }
        .hero-right:hover .map-hover-overlay{
            opacity:1;
            pointer-events:auto;
        }
        .hero-right:hover #heroMapPreview{
            filter:blur(3px) brightness(.85);
        }
        .map-expand-btn{
            display:flex;align-items:center;gap:10px;
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:50px;
            padding:12px 24px;
            font-size:.88rem;font-weight:600;
            color:#0f172a;
            text-decoration:none;
            box-shadow:0 4px 20px rgba(0,0,0,.18),0 1px 4px rgba(0,0,0,.1);
            transition:all .2s;
            cursor:pointer;
        }
        .map-expand-btn:hover{
            background:#0f172a;color:#fff;
            transform:scale(1.04);
            box-shadow:0 8px 28px rgba(0,0,0,.28);
        }
        .map-expand-btn i{font-size:1rem}

        /* Thin left border where panels meet */
        .hero-right::before{
            content:'';position:absolute;top:0;left:0;bottom:0;width:5px;
            background:#fff;
            z-index:10;
        }

        /* Map header chip */
        .map-chip{
            position:absolute;top:16px;left:22px;z-index:20;
            background:rgba(255,255,255,.92);
            backdrop-filter:blur(8px);
            border:1px solid #e2e8f0;
            border-radius:6px;padding:5px 10px;
            display:flex;align-items:center;gap:7px;
            box-shadow:0 1px 4px rgba(0,0,0,.08);
        }
        .map-chip-dot{
            width:7px;height:7px;border-radius:50%;
            background:#22c55e;
            box-shadow:0 0 0 2px rgba(34,197,94,.2);
            flex-shrink:0;
        }
        .map-chip-text{font-size:.68rem;font-weight:600;color:#334155;letter-spacing:.04em}

        /* Leaflet controls refinement */
        #heroMapPreview .leaflet-popup-content-wrapper{
            background:#fff;border:1px solid #e2e8f0;
            border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.12);
            color:#0f172a;padding:0;overflow:hidden;
        }
        #heroMapPreview .leaflet-popup-content{margin:0!important}
        #heroMapPreview .leaflet-popup-tip{background:#fff}
        #heroMapPreview .leaflet-popup-close-button{color:#94a3b8!important;top:8px!important;right:8px!important;font-size:16px!important}
        #heroMapPreview .leaflet-popup-close-button:hover{color:#0f172a!important}
        #heroMapPreview .leaflet-control-zoom a{
            background:#fff!important;border-color:#e2e8f0!important;
            color:#475569!important;border-radius:6px!important;
            margin:2px 0!important;box-shadow:0 1px 4px rgba(0,0,0,.08)!important;
        }
        #heroMapPreview .leaflet-control-zoom a:hover{background:#f1f5f9!important;color:#0f172a!important}

        /* ── STATS STRIP (below hero) ── */
        .hero-stats-strip{
            background:#fff;
            border-top:1px solid #e2e8f0;
            border-bottom:1px solid #e2e8f0;
        }
        .stats-strip-inner{
            display:flex;align-items:stretch;
            max-width:100%;
        }
        .strip-item{
            flex:1;
            padding:22px 32px;
            display:flex;flex-direction:column;justify-content:center;
            border-right:1px solid #e2e8f0;
            transition:background .18s;
        }
        .strip-item:last-child{border-right:none}
        .strip-item:hover{background:#f8fafc}
        .strip-num{
            font-size:1.65rem;font-weight:800;color:#0f172a;
            line-height:1;letter-spacing:-.03em;margin-bottom:4px;
        }
        .strip-label{
            font-size:.66rem;color:#94a3b8;font-weight:500;
            text-transform:uppercase;letter-spacing:.08em;
        }
        .strip-icon{
            width:28px;height:28px;margin-bottom:10px;
            display:flex;align-items:center;justify-content:center;
        }
        .strip-icon svg{
            width:18px;height:18px;
            stroke:#94a3b8;fill:none;
            stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;
        }

        /* old hero CSS removed — keep dark mode compat */
        body.dark-mode .hero{background:#111827}
        body.dark-mode .hero-left{background:#111827}
        body.dark-mode .hero-left::after{background:linear-gradient(to bottom,transparent,#1f2937 20%,#1f2937 80%,transparent)}
        body.dark-mode .hero-heading h1{color:#f1f5f9}
        body.dark-mode .hero-heading .h-label{color:#64748b}
        body.dark-mode .hero-heading .h-sub{color:#64748b}
        body.dark-mode .hero-desc{color:#94a3b8}
        body.dark-mode .btn-primary-hero{background:#f1f5f9;color:#0f172a}
        body.dark-mode .btn-primary-hero:hover{background:#e2e8f0}
        body.dark-mode .btn-secondary-hero{background:transparent;border-color:#1f2937;color:#94a3b8}
        body.dark-mode .btn-secondary-hero:hover{border-color:#334155;color:#e2e8f0}
        body.dark-mode .hero-right::before{background:#111827}
        body.dark-mode .map-chip{background:rgba(17,24,39,.9);border-color:#1f2937}
        body.dark-mode .map-chip-text{color:#94a3b8}
        body.dark-mode .hero-stats-strip{background:#111827;border-color:#1f2937}
        body.dark-mode .strip-item{border-right-color:#1f2937}
        body.dark-mode .strip-item:hover{background:#1f2937}
        body.dark-mode .strip-num{color:#f1f5f9}
        body.dark-mode #heroMapPreview .leaflet-popup-content-wrapper{background:#1e293b;border-color:#334155;color:#f1f5f9}
        body.dark-mode #heroMapPreview .leaflet-popup-tip{background:#1e293b}
        body.dark-mode #heroMapPreview .leaflet-control-zoom a{background:#1e293b!important;border-color:#334155!important;color:#94a3b8!important}
        body.dark-mode #heroMapPreview .leaflet-control-zoom a:hover{background:#334155!important;color:#f1f5f9!important}

        /* Responsive */
        @media(max-width:1024px){
            .hero-split{grid-template-columns:48% 1fr}
            .hero-left-inner{padding:48px 40px 48px max(20px, calc((100vw - 1200px)/2 + 20px))}
        }
        @media(max-width:768px){
            .hero-split{grid-template-columns:1fr;min-height:auto}
            .hero-left-inner{padding:48px 20px 32px 20px}
            .hero-left::after{display:none}
            .hero-right{height:300px;position:relative}
            #heroMapPreview{position:absolute;inset:0}
            .hero-right::before{display:none}
            .stats-strip-inner{flex-wrap:wrap}
            .strip-item{flex:1 0 50%;border-right:none;border-bottom:1px solid #e2e8f0;padding:16px 20px}
            .strip-item:nth-child(odd){border-right:1px solid #e2e8f0}
            body.dark-mode .strip-item{border-color:#1f2937}
            body.dark-mode .strip-item:nth-child(odd){border-right-color:#1f2937}
        }
        @media(max-width:480px){
            .hero-heading h1{font-size:1.8rem}
            .strip-item{flex:1 0 100%;border-right:none!important}
        }

        /* ══════════════════════ SCROLL ANIMATION ══════════════════════ */
        .reveal{opacity:0;transform:translateY(28px);transition:opacity .55s cubic-bezier(.4,0,.2,1),transform .55s cubic-bezier(.4,0,.2,1)}
        .reveal.visible{opacity:1;transform:none}
        .reveal-left{opacity:0;transform:translateX(-28px);transition:opacity .55s cubic-bezier(.4,0,.2,1),transform .55s cubic-bezier(.4,0,.2,1)}
        .reveal-left.visible{opacity:1;transform:none}
        .reveal-right{opacity:0;transform:translateX(28px);transition:opacity .55s cubic-bezier(.4,0,.2,1),transform .55s cubic-bezier(.4,0,.2,1)}
        .reveal-right.visible{opacity:1;transform:none}
        .delay-1{transition-delay:.1s}.delay-2{transition-delay:.2s}.delay-3{transition-delay:.3s}.delay-4{transition-delay:.4s}

        /* ══════════════════════ STATS ══════════════════════ */
        .stats-section{padding:60px 0;background:var(--sur);border-bottom:1px solid var(--bdr);transition:background .3s}
        .stat-card{
            background:var(--sur);border-radius:var(--r);
            padding:24px;
            box-shadow:var(--sh2);
            border:1px solid var(--bdr);
            transition:transform .25s cubic-bezier(.4,0,.2,1),box-shadow .25s;
            position:relative;overflow:hidden;
        }
        .stat-card::after{
            content:'';position:absolute;inset:0;border-radius:var(--r);
            background:linear-gradient(135deg,rgba(var(--p-rgb),.03) 0%,transparent 100%);
            pointer-events:none;
        }
        .stat-card:hover{transform:translateY(-5px);box-shadow:var(--sh4)}
        .stat-top-bar{height:3px;background:linear-gradient(90deg,#1e293b,#334155);position:absolute;top:0;left:0;right:0;border-radius:var(--r) var(--r) 0 0}
        .stat-icon-wrap{
            width:52px;height:52px;border-radius:12px;
            background:rgba(var(--p-rgb),.08);
            display:flex;align-items:center;justify-content:center;
            margin-bottom:16px;transition:background .25s;
        }
        .stat-card:hover .stat-icon-wrap{background:rgba(var(--p-rgb),.14)}
        .stat-icon-wrap i{font-size:22px;color:var(--p)}
        .stat-value{font-size:2.2rem;font-weight:800;color:var(--txt);line-height:1;letter-spacing:-.03em;margin-bottom:4px}
        .stat-label{color:var(--muted);font-size:.78rem;font-weight:500;text-transform:uppercase;letter-spacing:.04em}

        /* ══════════════════════ FEATURES ══════════════════════ */
        .features-section{
            padding:88px 0;
            background:#f8fafc;
            background-image:
                linear-gradient(rgba(0,0,0,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,0,0,.04) 1px, transparent 1px);
            background-size:50px 50px;
            transition:background .3s;
        }
        body.dark-mode .features-section{
            background-color:var(--bg);
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
        }
        .section-eyebrow{color:var(--p);font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:10px;display:flex;align-items:center;gap:8px}
        .section-eyebrow::before{content:'';width:20px;height:2px;background:var(--p);border-radius:2px}
        .section-title{font-size:clamp(1.75rem,3vw,2.4rem);font-weight:800;color:var(--txt);line-height:1.2;margin-bottom:14px;letter-spacing:-.03em}
        .section-subtitle{color:var(--muted);font-size:.93rem;max-width:500px;line-height:1.75}
        .feature-card{
            background:var(--sur);border-radius:var(--r);padding:28px;
            border:1px solid var(--bdr);
            box-shadow:var(--sh1);
            transition:transform .25s cubic-bezier(.4,0,.2,1),box-shadow .25s,border-color .25s;
            cursor:pointer;height:100%;position:relative;overflow:hidden;
        }
        .feature-card::before{
            content:'';position:absolute;inset:0;
            background:linear-gradient(135deg,rgba(var(--p-rgb),.0) 0%,rgba(var(--p-rgb),.0) 100%);
            transition:background .3s;border-radius:var(--r);
        }
        .feature-card:hover{
            transform:translateY(-5px);
            box-shadow:var(--sh3);
            border-color:rgba(var(--p-rgb),.2);
        }
        .feature-card:hover::before{background:linear-gradient(135deg,rgba(var(--p-rgb),.03) 0%,rgba(100,116,139,.03) 100%)}
        .feature-icon-wrap{
            width:52px;height:52px;border-radius:12px;
            display:flex;align-items:center;justify-content:center;
            background:rgba(var(--p-rgb),.07);margin-bottom:16px;
            transition:all .25s;position:relative;z-index:1;
        }
        .feature-card:hover .feature-icon-wrap{background:linear-gradient(135deg,var(--p),var(--ac))}
        .feature-icon-wrap svg{width:22px;height:22px;stroke:var(--p);fill:none;stroke-width:1.6;stroke-linecap:round;stroke-linejoin:round;transition:stroke .25s}
        .feature-card:hover .feature-icon-wrap svg{stroke:#fff}
        .feature-card h4{font-size:.95rem;font-weight:700;color:var(--txt);margin-bottom:8px;position:relative;z-index:1}
        .feature-card p{color:var(--muted);font-size:.82rem;line-height:1.65;margin-bottom:0;position:relative;z-index:1}
        .feature-link{
            display:inline-flex;align-items:center;gap:5px;
            color:var(--p);font-size:.78rem;font-weight:600;
            margin-top:16px;opacity:0;transform:translateY(4px);
            transition:all .2s;position:relative;z-index:1;
        }
        .feature-card:hover .feature-link{opacity:1;transform:none}

        /* ══════════════════════ CTA ══════════════════════ */
        .cta-section{
            padding:88px 0;position:relative;overflow:hidden;
            background:#f8fafc;
            background-image:
                linear-gradient(rgba(0,0,0,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,0,0,.04) 1px, transparent 1px);
            background-size:50px 50px;
            border-top:1px solid #e2e8f0;
            border-bottom:1px solid #e2e8f0;
        }
        body.dark-mode .cta-section{
            background-color:var(--bg);
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
        }
        .cta-bg{
            position:absolute;inset:0;
            background:
                radial-gradient(ellipse at 20% 50%,rgba(37,99,235,.04) 0%,transparent 55%),
                radial-gradient(ellipse at 80% 50%,rgba(100,116,139,.03) 0%,transparent 55%);
        }
        .cta-grid{display:none}
        .cta-inner{position:relative;z-index:2}
        .cta-label{color:var(--p);font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:12px;display:flex;align-items:center;gap:8px}
        .cta-label::before{content:'';width:16px;height:2px;background:var(--p);border-radius:2px}
        .cta-section h2{font-size:clamp(1.8rem,3.5vw,2.6rem);font-weight:800;color:#0f172a;margin-bottom:14px;letter-spacing:-.03em;line-height:1.15}
        .cta-section p{color:#64748b;font-size:.95rem;margin-bottom:36px;max-width:520px;line-height:1.75}
        .btn-cta-white{
            display:inline-flex;align-items:center;gap:9px;
            background:var(--p);color:#fff;padding:12px 24px;border-radius:8px;
            font-weight:600;text-decoration:none;font-size:.88rem;
            box-shadow:0 2px 4px rgba(0,0,0,.08),0 4px 12px rgba(var(--p-rgb),.25);
            transition:all .2s;
        }
        .btn-cta-white:hover{background:var(--p2);transform:translateY(-1px);box-shadow:0 4px 8px rgba(0,0,0,.1),0 8px 20px rgba(var(--p-rgb),.3);color:#fff}
        .btn-cta-ghost{
            display:inline-flex;align-items:center;gap:9px;
            background:#fff;color:#475569;
            padding:11px 24px;border-radius:8px;font-weight:500;font-size:.88rem;
            text-decoration:none;border:1px solid #e2e8f0;
            transition:all .2s;box-shadow:0 1px 3px rgba(0,0,0,.06);
        }
        .btn-cta-ghost:hover{border-color:#cbd5e1;color:#334155;transform:translateY(-1px)}

        /* ══════════════════════ PROFILE ══════════════════════ */
        .profile-section{padding:88px 0;background:var(--sur);border-top:1px solid var(--bdr);transition:background .3s,border-color .3s}
        .profile-img-container{
            border-radius:20px;overflow:hidden;
            box-shadow:var(--sh4);border:1px solid var(--bdr);
            position:relative;
        }
        .profile-img-container img{width:100%;display:block;transition:transform .6s cubic-bezier(.4,0,.2,1)}
        .profile-img-container:hover img{transform:scale(1.04)}
        .profile-img-container::after{
            content:'';position:absolute;inset:0;
            background:linear-gradient(to bottom,transparent 60%,rgba(0,0,0,.2) 100%);
            pointer-events:none;
        }
        .profile-tag{
            display:inline-flex;align-items:center;gap:7px;
            background:rgba(var(--p-rgb),.08);color:var(--p);
            border-radius:50px;padding:5px 14px;font-size:.72rem;font-weight:600;
            margin-bottom:16px;border:1px solid rgba(var(--p-rgb),.15);
        }
        .profile-tag i{font-size:.65rem}
        .contact-box{
            background:var(--bg);border-radius:14px;padding:18px 20px;
            border:1px solid var(--bdr);margin-top:22px;
            box-shadow:var(--sh1);
        }
        .contact-row{display:flex;align-items:flex-start;gap:10px;color:var(--muted);font-size:.82rem;margin-bottom:9px;line-height:1.5}
        .contact-row:last-child{margin-bottom:0}
        .contact-row i{color:var(--p);width:14px;margin-top:2px;flex-shrink:0;font-size:.78rem}

        /* ══════════════════════ FOOTER ══════════════════════ */
        footer{
            background:#f8fafc;border-top:1px solid #e2e8f0;
            padding:24px 0;text-align:center;
        }
        footer p{color:#94a3b8;font-size:.8rem}
        footer strong{color:#64748b}

        /* ══════════════════════ MODALS ══════════════════════ */
        .m-overlay{
            display:none;position:fixed;inset:0;
            background:rgba(0,0,0,.55);backdrop-filter:blur(6px);
            z-index:9999;align-items:center;justify-content:center;
            padding:16px;
        }
        .m-box{
            background:var(--sur);border-radius:20px;padding:28px;
            max-width:460px;width:100%;
            box-shadow:0 25px 50px rgba(0,0,0,.25),0 10px 20px rgba(0,0,0,.12),0 0 0 1px rgba(0,0,0,.06);
            border:1px solid var(--bdr);
            animation:modalIn .22s cubic-bezier(.4,0,.2,1);
        }
        @keyframes modalIn{from{opacity:0;transform:scale(.96) translateY(16px)}to{opacity:1;transform:none}}
        .m-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid var(--bdr)}
        .m-head h3{font-size:1rem;font-weight:700;color:var(--txt);margin:0;display:flex;align-items:center;gap:9px}
        .m-head-icon{
            width:32px;height:32px;border-radius:8px;
            background:rgba(var(--p-rgb),.1);
            display:flex;align-items:center;justify-content:center;
            flex-shrink:0;
        }
        .m-head-icon i{font-size:.8rem;color:var(--p)}
        .m-close{
            background:none;border:none;color:var(--muted);cursor:pointer;
            padding:5px;border-radius:7px;line-height:1;font-size:18px;
            transition:all .15s;width:28px;height:28px;display:flex;align-items:center;justify-content:center;
        }
        .m-close:hover{background:var(--bdr);color:var(--txt)}
        .prog-row{margin-bottom:14px}
        .prog-label{display:flex;justify-content:space-between;margin-bottom:6px;font-size:.8rem}
        .prog-label span:first-child{color:var(--muted);font-weight:500;display:flex;align-items:center;gap:6px}
        .prog-label span:last-child{font-weight:700;color:var(--txt)}
        .prog-track{background:var(--bdr);height:7px;border-radius:4px;overflow:hidden}
        .prog-fill{height:100%;border-radius:4px;transition:width .7s cubic-bezier(.4,0,.2,1)}
        .total-banner{
            background:linear-gradient(135deg,var(--p),var(--ac));
            border-radius:14px;padding:18px;color:#fff;text-align:center;margin-bottom:20px;
        }
        .total-banner .tb-label{font-size:.72rem;opacity:.8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:4px}
        .total-banner .tb-num{font-size:2.2rem;font-weight:800;line-height:1;letter-spacing:-.03em}
        .total-banner .tb-sub{font-size:.68rem;opacity:.65;margin-top:4px}
        .export-link{
            display:flex;align-items:center;gap:14px;padding:14px 16px;
            background:linear-gradient(135deg,var(--p),var(--ac));
            color:#fff;border-radius:12px;text-decoration:none;font-weight:600;
            margin-bottom:14px;
            box-shadow:0 4px 12px rgba(var(--p-rgb),.3);
            transition:all .2s;
        }
        .export-link:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(var(--p-rgb),.4);color:#fff}
        .export-link-inner div:first-child{font-size:.88rem}
        .export-link-inner small{opacity:.8;font-weight:400;font-size:.74rem}
        .export-select{
            border:1.5px solid var(--bdr);border-radius:10px;
            padding:9px 12px;font-size:.84rem;
            background:var(--sur);color:var(--txt);width:100%;
            font-family:'Inter',sans-serif;cursor:pointer;outline:none;
            transition:border-color .15s;
        }
        .export-select:focus{border-color:var(--p);box-shadow:0 0 0 3px rgba(var(--p-rgb),.12)}

        /* Reduced motion */
        @media(prefers-reduced-motion:reduce){
            *{animation-duration:.01ms!important;transition-duration:.01ms!important}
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

<!-- ══════════════════════════════════════
     NAVBAR
══════════════════════════════════════ -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('logo-brebes.jpeg') }}" alt="Logo" style="width:38px;height:38px;object-fit:contain;margin-right:11px;border-radius:8px;box-shadow:var(--sh1)">
            <div>
                <span class="brand-title">PEMERINTAH KABUPATEN BREBES</span>
                <span class="brand-subtitle">DINAS PERINDUSTRIAN &amp; TENAGA KERJA</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border-color:var(--bdr)">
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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('map') }}">Peta</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('charts') }}">Grafik</a></li>
                    <li class="nav-item ms-1"><a class="nav-link btn-nav-pill" href="/admin/login"><i class="fas fa-lock" style="font-size:.72rem"></i>Admin</a></li>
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

<!-- ══════════════════════════════════════
     HERO — SPLIT EDITORIAL
══════════════════════════════════════ -->
<section class="hero">
    <div class="hero-split">

        <!-- LEFT: Editorial copy -->
        <div class="hero-left">
            <div class="hero-left-inner">

                <div class="hero-heading">
                    <span class="h-label">Sistem Informasi Geografis</span>
                    <h1>Data Sebaran<br>Pencari Kerja</h1>
                    <div class="h-sub">Dinas Perindustrian &amp; Tenaga Kerja · Kabupaten Brebes</div>
                </div>

                <p class="hero-desc">
                    Visualisasi interaktif sebaran pencari kerja di 17 kecamatan berdasarkan tingkat pendidikan, gender, dan distribusi geografis.
                </p>

                <div class="hero-cta" style="flex-direction:column;align-items:flex-start">
                    <a href="{{ route('map') }}" class="btn-primary-hero" style="width:220px;justify-content:center">
                        <i class="fas fa-map" style="font-size:.75rem"></i>Buka Peta Interaktif
                    </a>
                    <a href="{{ route('charts') }}" class="btn-secondary-hero" style="width:220px;justify-content:center">
                        <i class="fas fa-chart-bar" style="font-size:.75rem"></i>Analisis Grafik
                    </a>
                </div>

            </div>
        </div>

        <!-- RIGHT: Full-panel map -->
        <div class="hero-right">
            <div id="heroMapPreview"></div>
            <!-- Hover overlay dengan tombol expand -->
            <div class="map-hover-overlay">
                <a href="{{ route('map') }}" class="map-expand-btn">
                    <i class="fas fa-search-plus"></i>
                    Buka Peta Penuh
                </a>
            </div>
            <!-- Map identity chip -->
            <div class="map-chip">
                <div class="map-chip-dot"></div>
                <span class="map-chip-text">Peta Interaktif · 17 Kecamatan</span>
            </div>
        </div>

    </div>
</section>

<!-- ══════════════════════════════════════
     STATS STRIP (di bawah hero)
══════════════════════════════════════ -->
<div class="hero-stats-strip">
    <div class="stats-strip-inner">
        <div class="strip-item">
            <div class="strip-icon">
                <svg viewBox="0 0 24 24"><path d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 9m0 8V9m0 0L9 7"/></svg>
            </div>
            <div class="strip-num">17</div>
            <div class="strip-label">Kecamatan Tercakup</div>
        </div>
        <div class="strip-item">
            <div class="strip-icon">
                <svg viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div class="strip-num">15.000+</div>
            <div class="strip-label">Total Pencari Kerja</div>
        </div>
        <div class="strip-item">
            <div class="strip-icon">
                <svg viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
            </div>
            <div class="strip-num">4</div>
            <div class="strip-label">Jenjang Pendidikan</div>
        </div>
        <div class="strip-item">
            <div class="strip-icon">
                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="strip-num">2025</div>
            <div class="strip-label">Data Tahun</div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════
     FEATURES
══════════════════════════════════════ -->
<section class="features-section">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-6 reveal">
                <div class="section-eyebrow">Fitur Sistem</div>
                <h2 class="section-title">Platform analisis data<br>ketenagakerjaan terpadu</h2>
                <p class="section-subtitle">Semua alat yang dibutuhkan untuk memvisualisasikan, menganalisis, dan mengekspor data pencari kerja Kabupaten Brebes.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4 reveal delay-1">
                <div class="feature-card" onclick="window.location.href='{{ route('map') }}'">
                    <div class="feature-icon-wrap">
                        <svg viewBox="0 0 24 24"><path d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 9m0 8V9m0 0L9 7"/></svg>
                    </div>
                    <h4>Peta Interaktif</h4>
                    <p>Visualisasi sebaran per kecamatan pada peta digital dengan popup data lengkap dan ekspor langsung.</p>
                    <div class="feature-link"><i class="fas fa-arrow-right"></i>Buka Peta</div>
                </div>
            </div>
            <div class="col-md-4 reveal delay-2">
                <div class="feature-card" onclick="window.location.href='{{ route('charts') }}'">
                    <div class="feature-icon-wrap">
                        <svg viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h4>Visualisasi Grafik</h4>
                    <p>Bar chart, pie chart, dan tabel data detail per kecamatan dengan perbandingan gender dan pendidikan.</p>
                    <div class="feature-link"><i class="fas fa-arrow-right"></i>Buka Grafik</div>
                </div>
            </div>
            <div class="col-md-4 reveal delay-3">
                <div class="feature-card" onclick="showExportModal()">
                    <div class="feature-icon-wrap">
                        <svg viewBox="0 0 24 24"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h4>Ekspor Data</h4>
                    <p>Unduh data pencari kerja format CSV atau Excel per kecamatan maupun keseluruhan 17 kecamatan.</p>
                    <div class="feature-link"><i class="fas fa-arrow-right"></i>Ekspor</div>
                </div>
            </div>
            <div class="col-md-4 reveal delay-1">
                <div class="feature-card" onclick="showGenderData()">
                    <div class="feature-icon-wrap">
                        <svg viewBox="0 0 24 24"><circle cx="9" cy="7" r="3"/><path d="M3 20c0-3.314 2.686-6 6-6s6 2.686 6 6"/><path d="M16 3.13a4 4 0 010 7.75M21 20c0-2.9-1.955-5.355-4.65-6.185"/></svg>
                    </div>
                    <h4>Analisis Gender</h4>
                    <p>Distribusi pencari kerja berdasarkan gender dengan proporsi laki-laki dan perempuan dari 17 kecamatan.</p>
                    <div class="feature-link"><i class="fas fa-arrow-right"></i>Lihat Data</div>
                </div>
            </div>
            <div class="col-md-4 reveal delay-2">
                <div class="feature-card" onclick="showEducationData()">
                    <div class="feature-icon-wrap">
                        <svg viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/><path d="M12 14v7"/></svg>
                    </div>
                    <h4>Sebaran Pendidikan</h4>
                    <p>Segmentasi data per jenjang pendidikan: SD, SMP, SMA, dan S1 untuk analisis kompetensi tenaga kerja.</p>
                    <div class="feature-link"><i class="fas fa-arrow-right"></i>Lihat Data</div>
                </div>
            </div>
            <div class="col-md-4 reveal delay-3">
                <div class="feature-card" onclick="showLocationModal()">
                    <div class="feature-icon-wrap">
                        <svg viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h4>Lokasi Pengguna</h4>
                    <p>Deteksi posisi pengguna secara real-time dan tampilkan pada peta kecamatan Kabupaten Brebes.</p>
                    <div class="feature-link"><i class="fas fa-arrow-right"></i>Aktifkan</div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- ══════════════════════════════════════
     PROFIL DINPERINAKER
══════════════════════════════════════ -->
<section class="profile-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-5 reveal-left">
                <div class="profile-img-container">
                    <img src="{{ asset('images/kantor-dinperinaker.jpeg') }}" alt="Kantor Dinas Perindustrian dan Tenaga Kerja Kabupaten Brebes">
                </div>
            </div>
            <div class="col-md-7 reveal-right">
                <div class="profile-tag"><i class="fas fa-building"></i>Profil Instansi</div>
                <h3 style="font-size:1.5rem;font-weight:800;color:var(--txt);margin-bottom:14px;line-height:1.3;letter-spacing:-.025em">
                    Dinas Perindustrian dan Tenaga Kerja<br>Kabupaten Brebes
                </h3>
                <p style="color:var(--muted);line-height:1.8;margin-bottom:12px;font-size:.86rem;text-align:justify">
                    Dinas Perindustrian dan Tenaga Kerja (Dinperinaker) Kabupaten Brebes adalah perangkat daerah yang bertugas melaksanakan urusan pemerintahan di bidang perindustrian dan ketenagakerjaan. Seluruh data yang ditampilkan bersumber dari Dinperinaker Kabupaten Brebes sebagai instansi resmi yang berwenang.
                </p>
                <p style="color:var(--muted);line-height:1.8;margin-bottom:0;font-size:.86rem;text-align:justify">
                    Dinperinaker Brebes berkomitmen memberikan pelayanan terbaik di bidang perizinan industri, pembinaan usaha kecil dan menengah, serta penempatan tenaga kerja melalui Bursa Kerja Khusus (BKK).
                </p>
                <div class="contact-box">
                    <div class="contact-row"><i class="fas fa-map-marker-alt"></i>Jl. MT Haryono No.68, Saditan, Brebes, Jawa Tengah 52212</div>
                    <div class="contact-row"><i class="fas fa-phone"></i>(0283) 673023</div>
                    <div class="contact-row"><i class="fas fa-envelope"></i>dinperinakerbrebes@gmail.com</div>
                    <div class="contact-row"><i class="fas fa-mobile-alt"></i>Hotline: 085215036868</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     FOOTER
══════════════════════════════════════ -->
<footer>
    <div class="container">
        <p><i class="fas fa-database me-2" style="color:#334155"></i>Sumber Data: <strong>DINPERINAKER Kabupaten Brebes</strong> &nbsp;·&nbsp; © 2025 WebGIS Data Pencari Kerja</p>
    </div>
</footer>

<!-- ══════════════════════════════════════
     MODALS
══════════════════════════════════════ -->
<div id="genderModal" class="m-overlay">
    <div class="m-box">
        <div class="m-head">
            <h3><div class="m-head-icon"><i class="fas fa-venus-mars"></i></div>Distribusi Gender</h3>
            <button class="m-close" onclick="closeGenderModal()">&times;</button>
        </div>
        <div id="genderContent"><div class="text-center py-4"><div class="spinner-border text-primary" style="width:28px;height:28px;border-width:2px"></div></div></div>
    </div>
</div>

<div id="educationModal" class="m-overlay">
    <div class="m-box">
        <div class="m-head">
            <h3><div class="m-head-icon"><i class="fas fa-graduation-cap"></i></div>Sebaran Pendidikan</h3>
            <button class="m-close" onclick="closeEducationModal()">&times;</button>
        </div>
        <div id="educationContent"><div class="text-center py-4"><div class="spinner-border text-primary" style="width:28px;height:28px;border-width:2px"></div></div></div>
    </div>
</div>

<div id="exportModal" class="m-overlay">
    <div class="m-box">
        <div class="m-head">
            <h3><div class="m-head-icon"><i class="fas fa-download"></i></div>Ekspor Data</h3>
            <button class="m-close" onclick="closeExportModal()">&times;</button>
        </div>
        <p style="color:var(--muted);font-size:.82rem;margin-bottom:16px">Pilih format dan cakupan data yang ingin diunduh:</p>
        <a href="{{ route('export.all') }}" class="export-link">
            <i class="fas fa-file-export fa-lg"></i>
            <div class="export-link-inner">
                <div>Ekspor Semua Kecamatan</div>
                <small>17 kecamatan — format .CSV / Excel</small>
            </div>
        </a>
        <div style="color:var(--muted);font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px">Per Kecamatan</div>
        <select class="export-select" onchange="if(this.value) window.location.href='{{ url('export/district') }}/' + this.value">
            <option value="">— Pilih Kecamatan —</option>
            @foreach(['Banjarharjo','Bantarkawung','Brebes','Bulakamba','Bumiayu','Jatibarang','Kersana','Ketanggungan','Larangan','Losari','Paguyangan','Salem','Sirampog','Songgom','Tanjung','Tonjong','Wanasari'] as $k)
                <option value="{{ $k }}">{{ $k }}</option>
            @endforeach
        </select>
    </div>
</div>

<div id="locationModal" class="m-overlay">
    <div class="m-box">
        <div class="m-head">
            <h3><div class="m-head-icon"><i class="fas fa-location-dot"></i></div>Lokasi Pengguna</h3>
            <button class="m-close" onclick="closeLocationModal()">&times;</button>
        </div>
        <div style="background:rgba(var(--p-rgb),.06);border:1px solid rgba(var(--p-rgb),.14);border-radius:12px;padding:14px;margin-bottom:18px;display:flex;gap:10px">
            <i class="fas fa-info-circle" style="color:var(--p);margin-top:2px;flex-shrink:0"></i>
            <span style="color:var(--muted);font-size:.82rem;line-height:1.6">Lokasi hanya digunakan untuk tampilan peta dan tidak disimpan di server kami.</span>
        </div>
        <p style="color:var(--muted);font-size:.82rem;line-height:1.75;margin-bottom:20px">Izinkan akses lokasi untuk melihat posisi Anda secara real-time di peta kecamatan Brebes.</p>
        <button onclick="tryUserLocation()" style="width:100%;padding:12px;border:none;background:var(--p);color:#fff;border-radius:12px;font-weight:600;font-size:.88rem;cursor:pointer;transition:all .2s;font-family:'Inter',sans-serif;box-shadow:0 4px 12px rgba(var(--p-rgb),.35)" onmouseover="this.style.background='var(--p2)'" onmouseout="this.style.background='var(--p)'">
            <i class="fas fa-map-marker-alt me-2"></i>Aktifkan Lokasi &amp; Buka Peta
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const BASE_URL = '{{ rtrim(url('/'), '/') }}';

    // ── Dark Mode ──
    function applyDarkMode(d){
        document.body.classList.toggle('dark-mode',d);
        const ic=document.getElementById('toggleIcon');
        if(ic)ic.textContent=d?'☀️':'🌙';
    }
    function toggleDarkMode(){
        const d=!document.body.classList.contains('dark-mode');
        localStorage.setItem('darkMode',d);applyDarkMode(d);
    }
    document.addEventListener('DOMContentLoaded',()=>{
        applyDarkMode(localStorage.getItem('darkMode')==='true');
        initScrollReveal();
        initHeroMap();
    });

    // ── Hero Mini Map (Interactive) ──
    function initHeroMap(){
        const mapEl = document.getElementById('heroMapPreview');
        if(!mapEl) return;

        const heroMap = L.map('heroMapPreview', {
            center: [-6.95, 108.88],
            zoom: 10,
            zoomControl: true,
            attributionControl: false,
            scrollWheelZoom: true,
            dragging: true,
            doubleClickZoom: true,
            touchZoom: true,
        });

        // Zoom control — pojok kanan bawah
        heroMap.zoomControl.setPosition('bottomright');

        // Tile layer — Stadia Alidade Smooth (full white, no API key)
        L.tileLayer('https://tiles.stadiamaps.com/tiles/alidade_smooth/{z}/{x}/{y}{r}.png',{
            maxZoom:20,
            attribution:'© Stadia Maps | © OpenStreetMap',
        }).addTo(heroMap);

        const colors=['#3b82f6','#ef4444','#10b981','#f59e0b','#8b5cf6','#06b6d4',
                      '#f97316','#84cc16','#ec4899','#14b8a6','#a855f7','#f43f5e',
                      '#6366f1','#22c55e','#eab308','#64748b','#78716c'];

        // Loading indicator
        mapEl.insertAdjacentHTML('beforeend',
            '<div id="heroMapLoader" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(8,17,31,.7);z-index:1000;border-radius:12px;font-size:.8rem;color:#64748b;gap:8px;font-family:Inter,sans-serif"><i class="fas fa-spinner fa-spin"></i> Memuat peta...</div>'
        );

        fetch('{{ asset('data/brebes-districts.geojson') }}')
        .then(r => r.json())
        .then(data => {
            const loader = document.getElementById('heroMapLoader');
            if(loader) loader.remove();

            data.features.forEach((feature, i) => {
                const rawName = feature.properties.kecamatan || feature.properties.nama || 'Kecamatan';
                const name = rawName.replace('Kecamatan ','');
                const color = colors[i % colors.length];

                const layer = L.geoJSON(feature, {
                    style: {
                        color: '#1e293b', weight: 1, opacity: 0.5,
                        fillColor: color, fillOpacity: .25,
                    }
                });

                // Hover effect
                layer.on('mouseover', function(e) {
                    e.target.setStyle({ fillOpacity: .5, weight: 1.5, color: '#1e293b', opacity: .8 });
                    e.target.bringToFront();
                });
                layer.on('mouseout', function(e) {
                    e.target.setStyle({ fillOpacity: .25, weight: 1, color: '#1e293b', opacity: .5 });
                });

                // Click — fetch data dan tampilkan popup
                layer.on('click', function(e) {
                    const latlng = e.latlng;

                    // Loading popup dulu
                    const loadingPopup = L.popup({ maxWidth: 280, className:'hero-popup' })
                        .setLatLng(latlng)
                        .setContent(`
                            <div style="padding:14px 16px;font-family:'Inter',sans-serif">
                                <div style="font-weight:700;color:#e2e8f0;margin-bottom:8px;font-size:.88rem">
                                    <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:${color};margin-right:7px"></span>${name}
                                </div>
                                <div style="color:#475569;font-size:.78rem;display:flex;align-items:center;gap:6px">
                                    <i class="fas fa-spinner fa-spin"></i> Mengambil data...
                                </div>
                            </div>`)
                        .openOn(heroMap);

                    fetch(`${BASE_URL}/api/chart-data?district=${encodeURIComponent(name)}`)
                    .then(r => r.json())
                    .then(d => {
                        const levels = ['SD','SMP','SMA','S1'];
                        const levelColors = { SD:'#3b82f6', SMP:'#10b981', SMA:'#f59e0b', S1:'#ef4444' };
                        let totalSeeker = 0, totalM = 0, totalF = 0;
                        const rows = levels.map(lv => {
                            const it = d[lv] || {male:0,female:0,total:0};
                            totalSeeker += it.total; totalM += it.male; totalF += it.female;
                            return it;
                        });
                        const fmt = n => n.toLocaleString('id-ID');
                        const pM = totalSeeker > 0 ? ((totalM/totalSeeker)*100).toFixed(0) : 0;

                        const eduHtml = levels.map((lv, i) => {
                            const it = rows[i];
                            const pct = totalSeeker > 0 ? ((it.total/totalSeeker)*100).toFixed(0) : 0;
                            return `
                            <div style="margin-bottom:7px">
                                <div style="display:flex;justify-content:space-between;margin-bottom:3px">
                                    <span style="font-size:.7rem;color:#94a3b8;display:flex;align-items:center;gap:5px">
                                        <span style="width:6px;height:6px;border-radius:50%;background:${levelColors[lv]};display:inline-block;flex-shrink:0"></span>${lv}
                                    </span>
                                    <span style="font-size:.7rem;font-weight:600;color:#0f172a">${fmt(it.total)}</span>
                                </div>
                                <div style="background:#f1f5f9;height:3px;border-radius:2px;overflow:hidden">
                                    <div style="background:${levelColors[lv]};width:${pct}%;height:100%;border-radius:2px"></div>
                                </div>
                            </div>`;
                        }).join('');

                        loadingPopup.setContent(`
                            <div style="font-family:'Inter',sans-serif;min-width:230px">
                                <div style="background:linear-gradient(135deg,#eff6ff,#f0f9ff);padding:12px 14px;border-bottom:1px solid #e2e8f0">
                                    <div style="display:flex;align-items:center;gap:7px;margin-bottom:2px">
                                        <span style="width:8px;height:8px;border-radius:50%;background:${color};flex-shrink:0"></span>
                                        <span style="font-weight:700;color:#0f172a;font-size:.9rem">${name}</span>
                                    </div>
                                    <div style="font-size:.68rem;color:#94a3b8;padding-left:15px">Kabupaten Brebes</div>
                                </div>
                                <div style="padding:12px 14px">
                                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;margin-bottom:12px">
                                        <div style="text-align:center;background:#eff6ff;border-radius:7px;padding:8px 4px">
                                            <div style="font-size:.95rem;font-weight:800;color:#1e293b;line-height:1">${fmt(totalSeeker)}</div>
                                            <div style="font-size:.58rem;color:#94a3b8;margin-top:3px;text-transform:uppercase;letter-spacing:.04em">Total</div>
                                        </div>
                                        <div style="text-align:center;background:#f0fdf4;border-radius:7px;padding:8px 4px">
                                            <div style="font-size:.95rem;font-weight:800;color:#16a34a;line-height:1">${fmt(totalM)}</div>
                                            <div style="font-size:.58rem;color:#94a3b8;margin-top:3px;text-transform:uppercase;letter-spacing:.04em">L</div>
                                        </div>
                                        <div style="text-align:center;background:#fff1f2;border-radius:7px;padding:8px 4px">
                                            <div style="font-size:.95rem;font-weight:800;color:#e11d48;line-height:1">${fmt(totalF)}</div>
                                            <div style="font-size:.58rem;color:#94a3b8;margin-top:3px;text-transform:uppercase;letter-spacing:.04em">P</div>
                                        </div>
                                    </div>
                                    <div style="font-size:.68rem;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px">Per Jenjang Pendidikan</div>
                                    ${eduHtml}
                                    <div style="margin-top:10px;padding-top:10px;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;align-items:center">
                                        <span style="font-size:.68rem;color:#475569">${pM}% perempuan</span>
                                        <a href="{{ route('map') }}" style="font-size:.7rem;color:#1e293b;text-decoration:none;font-weight:600;display:flex;align-items:center;gap:4px">
                                            Lihat di peta <i class="fas fa-arrow-right" style="font-size:.6rem"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>`);
                    })
                    .catch(() => {
                        loadingPopup.setContent(`
                            <div style="padding:14px;font-family:'Inter',sans-serif;color:#94a3b8;font-size:.8rem">
                                <strong style="color:#e2e8f0">${name}</strong><br>
                                <span style="color:#475569">Gagal memuat data</span>
                            </div>`);
                    });
                });

                layer.addTo(heroMap);
            });
        })
        .catch(() => {
            const loader = document.getElementById('heroMapLoader');
            if(loader) loader.remove();
        });
    }

    // ── Scroll Reveal ──
    function initScrollReveal(){
        const els=document.querySelectorAll('.reveal,.reveal-left,.reveal-right');
        const obs=new IntersectionObserver(entries=>{
            entries.forEach(e=>{
                if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target)}
            });
        },{threshold:.12,rootMargin:'0px 0px -40px 0px'});
        els.forEach(el=>obs.observe(el));
    }

    // ── Logout ──
    function confirmLogout(e){
        e.preventDefault();
        Swal.fire({
            title:'Apakah Anda yakin?',text:'Anda akan keluar dari sistem!',icon:'warning',
            showCancelButton:true,confirmButtonColor:'#2563eb',cancelButtonColor:'#ef4444',
            confirmButtonText:'Ya, Logout!',cancelButtonText:'Batal',
            borderRadius:'16px',
        }).then(r=>{if(r.isConfirmed)document.getElementById('logout-form').submit()});
    }

    // ── Modals ──
    const openM=id=>{const el=document.getElementById(id);el.style.display='flex'};
    const closeM=id=>{document.getElementById(id).style.display='none'};
    function closeGenderModal(){closeM('genderModal')}
    function closeEducationModal(){closeM('educationModal')}
    function closeExportModal(){closeM('exportModal')}
    function closeLocationModal(){closeM('locationModal')}
    function showExportModal(){openM('exportModal')}
    function showLocationModal(){openM('locationModal')}
    window.onclick=e=>{
        ['genderModal','educationModal','exportModal','locationModal'].forEach(id=>{
            const el=document.getElementById(id);if(e.target===el)el.style.display='none';
        });
    };
    function tryUserLocation(){closeLocationModal();localStorage.setItem('showUserLocation','true');window.location.href='{{ route('map') }}'}

    // ── Gender Data ──
    async function showGenderData(){
        openM('genderModal');
        document.getElementById('genderContent').innerHTML='<div class="text-center py-4"><div class="spinner-border text-primary" style="width:28px;height:28px;border-width:2px"></div></div>';
        try{
            const dists=['Brebes','Bumiayu','Tanjung','Larangan','Kersana','Jatibarang','Songgom','Wanasari','Bulakamba','Losari','Banjarharjo','Ketanggungan','Tonjong','Sirampog','Paguyangan','Bantarkawung','Salem'];
            let m=0,f=0;
            for(const d of dists){
                const r=await fetch(`${BASE_URL}/api/chart-data?district=${encodeURIComponent(d)}`);
                const dt=await r.json();
                ['SD','SMP','SMA','S1'].forEach(l=>{const it=dt[l]||{male:0,female:0};m+=it.male;f+=it.female});
            }
            const t=m+f,fmt=n=>n.toLocaleString('id-ID'),pm=((m/t)*100).toFixed(1),pf=((f/t)*100).toFixed(1);
            document.getElementById('genderContent').innerHTML=`
                <div class="total-banner">
                    <div class="tb-label">Total Pencari Kerja</div>
                    <div class="tb-num">${fmt(t)}</div>
                    <div class="tb-sub">17 Kecamatan Kabupaten Brebes</div>
                </div>
                <div class="prog-row">
                    <div class="prog-label">
                        <span><i class="fas fa-mars" style="color:#1e293b;width:14px"></i>Laki-laki</span>
                        <span>${fmt(m)} &nbsp;(${pm}%)</span>
                    </div>
                    <div class="prog-track"><div class="prog-fill" style="background:#3b82f6;width:${pm}%"></div></div>
                </div>
                <div class="prog-row">
                    <div class="prog-label">
                        <span><i class="fas fa-venus" style="color:#f43f5e;width:14px"></i>Perempuan</span>
                        <span>${fmt(f)} &nbsp;(${pf}%)</span>
                    </div>
                    <div class="prog-track"><div class="prog-fill" style="background:#f43f5e;width:${pf}%"></div></div>
                </div>`;
        }catch(e){document.getElementById('genderContent').innerHTML='<div class="alert alert-danger">Gagal memuat data</div>'}
    }

    // ── Education Data ──
    async function showEducationData(){
        openM('educationModal');
        document.getElementById('educationContent').innerHTML='<div class="text-center py-4"><div class="spinner-border text-primary" style="width:28px;height:28px;border-width:2px"></div></div>';
        try{
            const dists=['Brebes','Bumiayu','Tanjung','Larangan','Kersana','Jatibarang','Songgom','Wanasari','Bulakamba','Losari','Banjarharjo','Ketanggungan','Tonjong','Sirampog','Paguyangan','Bantarkawung','Salem'];
            const lvls=[{code:'SD',label:'SD / Sederajat',color:'#3b82f6'},{code:'SMP',label:'SMP / Sederajat',color:'#10b981'},{code:'SMA',label:'SMA / Sederajat',color:'#f59e0b'},{code:'S1',label:'S1 / Sarjana',color:'#ef4444'}];
            let tot={SD:0,SMP:0,SMA:0,S1:0};
            for(const d of dists){
                const r=await fetch(`${BASE_URL}/api/chart-data?district=${encodeURIComponent(d)}`);
                const dt=await r.json();
                lvls.forEach(l=>{tot[l.code]+=(dt[l.code]||{total:0}).total});
            }
            const all=Object.values(tot).reduce((a,b)=>a+b,0),fmt=n=>n.toLocaleString('id-ID');
            let h=`<div class="total-banner"><div class="tb-label">Total Pencari Kerja</div><div class="tb-num">${fmt(all)}</div><div class="tb-sub">17 Kecamatan</div></div>`;
            lvls.forEach(l=>{
                const p=all>0?((tot[l.code]/all)*100).toFixed(1):0;
                h+=`<div class="prog-row">
                    <div class="prog-label"><span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:${l.color};margin-right:7px"></span>${l.label}</span><span>${fmt(tot[l.code])} (${p}%)</span></div>
                    <div class="prog-track"><div class="prog-fill" style="background:${l.color};width:${p}%"></div></div>
                </div>`;
            });
            document.getElementById('educationContent').innerHTML=h;
        }catch(e){document.getElementById('educationContent').innerHTML='<div class="alert alert-danger">Gagal memuat data</div>'}
    }
</script>
</body>
</html>
