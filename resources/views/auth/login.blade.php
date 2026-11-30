<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PT Cahaya Mas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top, #1f2229 0%, #0d0f12 100%);
            color: #f1f3f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background-color: #161920;
            border: 1px solid rgba(212, 175, 55, 0.35);
            border-radius: 14px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
            width: 100%;
            max-width: 420px;
        }
        .brand-gold {
            color: #d4af37;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .form-control {
            background-color: #0f1116;
            border: 1px solid #2c313c;
            color: #f8f9fa;
        }
        .form-control:focus {
            background-color: #0f1116;
            border-color: #d4af37;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.2);
        }
        .btn-gold {
            background-color: #d4af37;
            color: #111;
            font-weight: 600;
            border: none;
        }
        .btn-gold:hover {
            background-color: #e5c158;
            color: #000;
        }
    </style>
</head>
<body>
    <div class="login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <h4 class="brand-gold mb-1">PT CAHAYA MAS</h4>
            <p class="text-secondary small mb-0">Administrator Portal Login</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small text-secondary">Email Administrator</label>
                <input type="email" name="email" value="{{ old('email', 'admin@cahayamas.co.id') }}" class="form-control @error('email') is-invalid @enderror" placeholder="admin@cahayamas.co.id">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label small text-secondary">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-gold w-100 py-2 mb-3">Masuk ke Dashboard</button>
            <div class="text-center">
                <a href="{{ url('/') }}" class="text-secondary text-decoration-none small">&larr; Kembali ke Website Utama</a>
            </div>
        </form>
    </div>
</body>
</html>