<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Pengelolaan Surat</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(150deg, #E3F2FD 0%, #BBDEFB 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .login-card {
            width: 340px;
            border: 0.5px solid #BBDEFB;
            border-radius: 16px;
            box-shadow: 0 4px 24px #BBDEFB88;
        }

        .logo-box {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2196F3, #0D47A1);
        }

        .app-title {
            font-size: 16px;
            font-weight: 600;
            color: #0D47A1;
        }

        .app-sub {
            font-size: 12px;
            color: #90CAF9;
        }

        .form-label {
            font-size: 11px;
            font-weight: 600;
            color: #1565C0;
        }

        .form-control {
            border: 0.5px solid #90CAF9;
            border-radius: 8px;
            font-size: 12px;
            color: #0D47A1;
            padding: 7px 10px;
        }

        .form-control:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 3px #E3F2FD;
        }

        .form-control::placeholder {
            color: #90CAF9;
        }

        .btn-masuk {
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            padding: 9px;
            width: 100%;
            transition: background .15s;
        }

        .btn-masuk:hover {
            background: #1976D2;
            color: white;
        }

        .lihat-pw {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 11px;
            color: #90CAF9;
            cursor: pointer;
            user-select: none;
            background: none;
            border: none;
            padding: 0;
        }

        .forgot {
            font-size: 11px;
            color: #90CAF9;
        }
    </style>
</head>

<body>

    <div class="card login-card p-4">

        {{-- Logo & Judul --}}
        <div class="text-center mb-4">
            <div class="logo-box d-flex align-items-center justify-content-center mx-auto mb-3">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="white">
                    <path d="M20 4H4C2.9 4 2 4.9 2 6v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                </svg>
            </div>
            <div class="app-title">Sistem Pengelolaan Surat</div>
            <div class="app-sub mt-1">PT Citra Wahana Nusantara</div>
        </div>

        {{-- Alert Error --}}
        @if ($errors->any())
        <div class="alert py-2 px-3 mb-3"
            style="background:#FFEBEE;color:#C62828;border:0.5px solid #FFCDD2;border-radius:8px;font-size:12px;">
            <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
        </div>
        @endif

        {{-- Alert Session Success --}}
        @if (session('success'))
        <div class="alert py-2 px-3 mb-3"
            style="background:#E8F5E9;color:#2E7D32;border:0.5px solid #C8E6C9;border-radius:8px;font-size:12px;">
            <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
        </div>
        @endif

        {{-- Form Login --}}
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="nama@perusahaan.com"
                    required autofocus>
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="position-relative">
                    <input
                        type="password"
                        name="password"
                        id="pwInput"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••"
                        style="padding-right: 46px;"
                        required>
                    <button type="button" class="lihat-pw" onclick="togglePw()">Lihat</button>
                </div>
            </div>

            {{-- Tombol Login --}}
            <button type="submit" class="btn-masuk">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
            </button>

        </form>

        <div class="text-center mt-3 forgot">
            Lupa password? Hubungi administrator
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePw() {
            const input = document.getElementById('pwInput');
            const btn = document.querySelector('.lihat-pw');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Sembunyikan';
            } else {
                input.type = 'password';
                btn.textContent = 'Lihat';
            }
        }
    </script>
</body>

</html>