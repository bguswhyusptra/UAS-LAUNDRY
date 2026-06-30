{{-- resources/views/auth/login.blade.php --}}
{{-- SOAL 03: Form login dengan validasi dari database --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login – Kuchex Laundry</title>
    <style>
        :root { --brand: #0f766e; --danger: #dc2626; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh; display: grid; place-items: center;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            background: linear-gradient(160deg, #f8f2ea, #e7efe9);
            padding: 20px;
        }
        .login-box {
            width: min(420px, 100%);
            background: rgba(255,255,255,.95);
            border: 1px solid #e6ddd2;
            border-radius: 22px;
            padding: 36px 32px;
            box-shadow: 0 18px 40px rgba(17,24,39,.13);
        }
        .logo { text-align: center; margin-bottom: 28px; }
        .logo-icon { font-size: 3rem; }
        .logo h1 { font-size: 1.6rem; font-weight: 800; letter-spacing: -.03em; color: #1f2a2e; margin-top: 6px; }
        .logo p { color: #617177; font-size: .85rem; margin-top: 4px; }
        .form-group { display: grid; gap: 6px; margin-bottom: 16px; }
        .form-label { font-size: .85rem; font-weight: 700; color: #36454a; }
        .form-control {
            width: 100%; border: 1px solid #d8d0c7; border-radius: 12px;
            background: rgba(255,255,255,.6); padding: 11px 14px;
            font-size: .9rem; color: #1f2a2e; font-family: inherit; outline: none;
        }
        .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(15,118,110,.12); }
        .is-invalid { border-color: var(--danger) !important; }
        .invalid-feedback { color: var(--danger); font-size: .8rem; font-weight: 600; margin-top: 4px; display: block; }
        .btn-submit {
            width: 100%; background: var(--brand); color: #fff;
            border: none; border-radius: 12px; padding: 13px;
            font-size: 1rem; font-weight: 800; cursor: pointer; margin-top: 8px;
            transition: opacity .15s;
        }
        .btn-submit:hover { opacity: .88; }
        .remember { display: flex; align-items: center; gap: 8px; font-size: .85rem; color: #617177; margin-bottom: 16px; }
        .alert-error {
            background: #fee2e2; color: #7f1d1d;
            border: 1px solid #fecaca; border-radius: 10px;
            padding: 11px 14px; font-size: .875rem; font-weight: 600; margin-bottom: 18px;
        }
    </style>
</head>
<body>
<div class="login-box">
    <div class="logo">
        <div class="logo-icon">🧺</div>
        <h1>Kuchex Laundry</h1>
        <p>Masuk ke panel pengelolaan</p>
    </div>

    {{-- Error global dari AuthController --}}
    @if($errors->has('email'))
        <div class="alert-error">{{ $errors->first('email') }}</div>
    @endif

    {{-- SOAL 03: Form login dengan validasi --}}
    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                value="{{ old('email') }}"
                placeholder="admin@kuchex.com"
                autofocus
            />
            @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                placeholder="••••••••"
            />
            @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <label class="remember">
            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            Ingat saya
        </label>

        <button type="submit" class="btn-submit">Masuk</button>
    </form>
</div>
</body>
</html>
