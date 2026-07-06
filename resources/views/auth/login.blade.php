<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Inventory Gudang</title>
    <meta name="description" content="Login ke Sistem Informasi Persediaan Barang">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
</head>
<body>
<div id="page-login">
    <div class="login-card">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-boxes" style="font-size:26px;"></i></div>
            <h2>Inventory Gudang</h2>
            <p>Sistem Informasi Persediaan Barang</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       required autofocus>
                @error('email')
                    <div style="color:#fc8181;font-size:12px;margin-top:5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="••••••••" required>
                @error('password')
                    <div style="color:#fc8181;font-size:12px;margin-top:5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember_me" name="remember" style="width:15px;height:15px;cursor:pointer;">
                <label for="remember_me" style="cursor:pointer;margin:0;">Ingat saya</label>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem
            </button>

            @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
                <div class="login-error">
                    {{ $errors->first() }}
                </div>
            @endif
        </form>

        <div style="text-align:center;margin-top:20px;color:rgba(160,174,192,0.6);font-size:11px;">
            &copy; {{ date('Y') }} Inventory Gudang · Sistem Persediaan Barang
        </div>
    </div>

    {{-- Floating Info Akun Penguji --}}
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 10000; background: rgba(20,20,40,0.85); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.12); border-radius: 10px; padding: 12px 16px; width: 280px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); color: #cbd5e0; font-family: 'Inter', sans-serif; font-size: 12px;">
        <div style="font-weight: 700; color: #fff; margin-bottom: 6px;">Akun Penguji:</div>
        <div style="margin-bottom: 4px;">
            <strong>1. Pemilik Toko:</strong><br>
            Email: <code style="background:rgba(0,0,0,0.3); color:#fff; padding:1px 4px; border-radius:3px; font-size:11px;">pemiliktoko@gmail.com</code>
        </div>
        <div style="margin-bottom: 4px;">
            <strong>2. Admin Gudang:</strong><br>
            Email: <code style="background:rgba(0,0,0,0.3); color:#fff; padding:1px 4px; border-radius:3px; font-size:11px;">admin@gmail.com</code>
        </div>
        <div style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed rgba(255,255,255,0.15); font-size: 11px;">
            Password kedua akun: <code style="background:rgba(0,0,0,0.3); color:#fff; padding:1px 4px; border-radius:3px;">password</code>
        </div>
    </div>
</div>
</body>
</html>
