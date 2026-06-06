<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — Cacam Furniture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrap {
            width: 100%;
            max-width: 400px;
            padding: 24px;
        }
        .login-brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .brand-icon {
            width: 48px; height: 48px;
            background: #0f172a;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 14px;
        }
        .brand-name {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .brand-sub {
            font-size: 13px;
            color: #64748b;
            margin-top: 3px;
        }
        .login-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }
        .login-card h5 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .login-card p {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 24px;
        }
        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control {
            font-size: 13.5px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 14px;
            color: #0f172a;
            transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus {
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15,23,42,.08);
            outline: none;
        }
        .btn-login {
            width: 100%;
            background: #0f172a;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s;
            margin-top: 8px;
        }
        .btn-login:hover { background: #1e293b; }
        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 8px;
            font-size: 13px;
            padding: 10px 14px;
            margin-bottom: 18px;
        }
        .footer-note {
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-brand">
            <div class="brand-icon">🪑</div>
            <div class="brand-name">Cacam Furniture</div>
            <div class="brand-sub">Sistem Manajemen</div>
        </div>

        <div class="login-card">
            <h5>Selamat datang</h5>
            <p>Masuk untuk melanjutkan</p>

            @if($errors->any())
            <div class="alert-danger">
                Email atau password salah.
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email') }}" required autofocus
                        placeholder="email@contoh.com">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control"
                        required placeholder="••••••••">
                </div>
                <div class="mb-3 form-check" style="margin-top:4px;">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label" style="font-size:13px; color:#64748b;">
                        Ingat saya
                    </label>
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>
        </div>

        <div class="footer-note">Cacam Furniture &copy; {{ date('Y') }}</div>
    </div>
</body>
</html>
