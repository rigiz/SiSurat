<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>403 — Akses Ditolak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(150deg, #E3F2FD, #BBDEFB);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .box {
            background: white;
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            max-width: 400px;
            border: 0.5px solid #BBDEFB;
            box-shadow: 0 4px 24px #BBDEFB88;
        }
    </style>
</head>

<body>
    <div class="box">
        <i class="bi bi-shield-lock-fill"
            style="font-size:48px;color:#BBDEFB;display:block;margin-bottom:16px;"></i>
        <div style="font-size:18px;font-weight:600;color:#0D47A1;margin-bottom:8px;">
            Akses Ditolak
        </div>
        <div style="font-size:13px;color:#90CAF9;margin-bottom:24px;">
            Anda tidak memiliki izin untuk mengakses halaman ini.
        </div>
        <a href="{{ url('/dashboard') }}"
            style="background:#2196F3;color:white;border-radius:8px;
              padding:8px 20px;font-size:13px;text-decoration:none;font-weight:500;">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</body>

</html>