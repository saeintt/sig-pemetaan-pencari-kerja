<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — WebGIS Brebes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{
            font-family:'Inter',sans-serif;min-height:100vh;
            background:#f1f5f9;
            display:flex;align-items:center;justify-content:center;
            padding:20px;position:relative;overflow:hidden;
        }
        /* Background layers */
        .bg-mesh{
            position:absolute;inset:0;
            background:rgba(30,41,59,.03);
        }
        .bg-grid{
            position:absolute;inset:0;
            background-image:
                linear-gradient(rgba(0,0,0,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(0,0,0,.04) 1px,transparent 1px);
            background-size:50px 50px;
        }
        /* Login card */
        .login-wrap{position:relative;z-index:10;width:100%;max-width:420px}
        .login-card{
            background:#fff;
            
            -webkit-
            border-radius:22px;
            padding:40px 36px;
            border:1px solid #e2e8f0;
            box-shadow:0 4px 6px rgba(0,0,0,.04),0 10px 24px rgba(0,0,0,.08);
            animation:cardIn .5s cubic-bezier(.4,0,.2,1);
        }
        @keyframes cardIn{from{opacity:0;transform:translateY(24px) scale(.97)}to{opacity:1;transform:none}}
        @keyframes shake{0%,100%{transform:translateX(0)}20%,60%{transform:translateX(-6px)}40%,80%{transform:translateX(6px)}}
        .shake{animation:shake .4s cubic-bezier(.4,0,.2,1)}
        /* Header */
        .login-header{text-align:center;margin-bottom:32px}
        .logo-wrap{
            width:60px;height:60px;border-radius:14px;overflow:hidden;
            margin:0 auto 16px;
            box-shadow:0 4px 12px rgba(0,0,0,.3),0 0 0 1px rgba(255,255,255,.08);
        }
        .logo-wrap img{width:100%;height:100%;object-fit:contain;padding:4px;background:rgba(255,255,255,.05)}
        .login-title{font-size:1.3rem;font-weight:800;color:#0f172a;margin-bottom:4px;letter-spacing:-.02em}
        .login-subtitle{font-size:.8rem;color:#64748b;font-weight:400}
        /* Divider */
        .login-divider{display:flex;align-items:center;gap:10px;margin:0 0 24px}
        .login-divider hr{flex:1;border:none;border-top:1px solid #e2e8f0}
        .login-divider span{font-size:.7rem;color:#94a3b8;white-space:nowrap;text-transform:uppercase;letter-spacing:.06em}
        /* Alert */
        .login-alert{
            background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);
            border-radius:10px;padding:12px 14px;margin-bottom:22px;
            display:flex;align-items:flex-start;gap:10px;
        }
        .login-alert i{color:#f87171;font-size:.85rem;margin-top:1px;flex-shrink:0}
        .login-alert span{color:#fca5a5;font-size:.82rem;line-height:1.5}
        /* Form */
        .field{margin-bottom:18px}
        .field-label{
            font-size:.74rem;font-weight:600;color:#64748b;
            text-transform:uppercase;letter-spacing:.06em;
            margin-bottom:7px;display:flex;align-items:center;gap:7px;
        }
        .field-label i{font-size:.65rem;color:#3b82f6}
        .field-input{
            width:100%;padding:11px 14px;
            background:#f8fafc;
            border:1.5px solid #e2e8f0;
            border-radius:11px;
            color:#0f172a;font-size:.9rem;font-family:'Inter',sans-serif;
            outline:none;transition:all .2s;
        }
        .field-input::placeholder{color:#94a3b8}
        .field-input:focus{
            border-color:#1e293b;
            background:#fff;
            box-shadow:0 0 0 3px rgba(30,41,59,.1);
        }
        /* Submit btn */
        .btn-submit{
            width:100%;padding:12px;
            background:#1e293b;
            color:#fff;border:none;border-radius:11px;
            font-size:.9rem;font-weight:600;font-family:'Inter',sans-serif;
            cursor:pointer;transition:all .2s;
            box-shadow:0 4px 12px rgba(0,0,0,.2);
            margin-top:4px;
        }
        .btn-submit:hover{background:#0f172a;transform:translateY(-1px);box-shadow:0 6px 18px rgba(0,0,0,.25)}
        .btn-submit:active{transform:none}
        .btn-submit i{margin-right:8px;font-size:.82rem}
        /* Footer */
        .login-footer{
            text-align:center;margin-top:28px;padding-top:20px;
            border-top:1px solid rgba(255,255,255,.06);
        }
        .login-footer p{font-size:.72rem;color:#94a3b8}
        .login-footer a{color:#1e293b;text-decoration:none;font-weight:500}
        .login-footer a:hover{color:#0f172a}
        /* Back link */
        .back-link{
            display:inline-flex;align-items:center;gap:7px;
            color:#64748b;font-size:.78rem;text-decoration:none;
            margin-bottom:20px;transition:color .15s;
            font-weight:500;
        }
        .back-link:hover{color:#334155}
        .back-link i{font-size:.7rem}
    </style>
</head>
<body>
    <div class="bg-mesh"></div>
    <div class="bg-grid"></div>

    <div class="login-wrap">
        <a href="/" class="back-link"><i class="fas fa-arrow-left"></i>Kembali ke Beranda</a>

        <div class="login-card" id="loginCard">
            <div class="login-header">
                <div class="logo-wrap">
                    <img src="{{ asset('logo-brebes.jpeg') }}" alt="Logo Brebes">
                </div>
                <div class="login-title">Admin Panel</div>
                <div class="login-subtitle">WebGIS Data Pencari Kerja · Kabupaten Brebes</div>
            </div>

            <div class="login-divider">
                <hr><span>masuk dengan akun admin</span><hr>
            </div>

            @if(session('error'))
                <div class="login-alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" id="loginForm">
                @csrf
                <div class="field">
                    <div class="field-label"><i class="fas fa-envelope"></i>Alamat Email</div>
                    <input type="email" name="email" class="field-input" value="{{ old('email') }}" placeholder="admin@brebes.go.id" required autofocus autocomplete="email">
                </div>
                <div class="field">
                    <div class="field-label"><i class="fas fa-lock"></i>Kata Sandi</div>
                    <input type="password" name="password" class="field-input" placeholder="Masukkan password" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-sign-in-alt"></i>Masuk ke Dashboard
                </button>
            </form>

            <div class="login-footer">
                <p>Sistem terbatas untuk administrator yang berwenang.<br>Hubungi pengelola sistem untuk akses.</p>
            </div>
        </div>
    </div>

    <script>
        @if(session('error') || $errors->any())
            document.getElementById('loginCard').classList.add('shake');
            setTimeout(()=>document.getElementById('loginCard').classList.remove('shake'),400);
        @endif

        document.getElementById('loginForm')?.addEventListener('submit',function(){
            const btn=document.getElementById('submitBtn');
            btn.innerHTML='<i class="fas fa-spinner fa-spin" style="margin-right:8px"></i>Memproses...';
            btn.disabled=true;
        });
    </script>
</body>
</html>
