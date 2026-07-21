<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1. Basic Routing - Profil</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; margin: 0; padding: 40px; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #2563eb; }
        .badge { background: #dbeafe; color: #1e40af; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; display: inline-block; margin-bottom: 15px; }
        h1 { color: #1e293b; margin-top: 0; }
        .info-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-top: 20px; }
        .info-box p { margin: 6px 0; color: #334155; }
        .route-code { background: #1e293b; color: #7dd3fc; padding: 12px 16px; border-radius: 8px; font-family: monospace; font-size: 0.9rem; margin-top: 20px; }
        .nav-links { margin-top: 25px; text-align: center; }
        .nav-links a { color: #2563eb; text-decoration: none; font-weight: 500; margin: 0 8px; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">Praktik 1: Basic Routing</span>
        <h1>Halaman Profil</h1>
        <p>Route langsung memanggil method di Controller tanpa grouping apapun.</p>

        <div class="route-code">Route::get('/profil', [ProfilController::class, 'index']);</div>

        <div class="info-box">
            <p><strong>Nama:</strong> {{ $nama }}</p>
            <p><strong>Kelas:</strong> {{ $kelas }}</p>
            <p><strong>Status:</strong> <span style="color:#16a34a;font-weight:bold;">{{ $status }}</span></p>
        </div>

        <div class="nav-links">
            <a href="{{ url('/siswa') }}">Route Group →</a>
            <a href="{{ url('/admin/dashboard') }}">Prefix Route →</a>
            <a href="{{ url('/siswa/1') }}">Route Parameter →</a>
        </div>
    </div>
</body>
</html>
