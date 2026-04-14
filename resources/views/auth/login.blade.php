<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập — Salon Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="dark-theme">
    <div class="auth-wrapper">
        <div class="auth-card card">
            <div class="auth-logo">✂ Salon Management</div>
            
            @if($errors->any())
            <div style="background:rgba(239,68,68,0.1); border:1px solid var(--danger); border-radius:10px; padding:14px; margin-bottom:20px; color:var(--danger);">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@admin.com">
                </div>
                <div class="form-group">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-block" style="margin-top:8px;">Đăng Nhập</button>
            </form>
        </div>
    </div>
</body>
</html>
