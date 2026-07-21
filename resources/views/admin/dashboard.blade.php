<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3. Prefix Route - Admin Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; margin: 0; padding: 40px; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #7c3aed; }
        .badge { background: #ede9fe; color: #5b21b6; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; display: inline-block; margin-bottom: 15px; }
        h1 { color: #1e293b; margin-top: 0; }
        p { color: #475569; }
        .route-code { background: #1e293b; color: #c4b5fd; padding: 12px 16px; border-radius: 8px; font-family: monospace; font-size: 0.85rem; margin: 15px 0; }
        .info-box { background: #f5f3ff; border: 1px solid #ddd6fe; border-radius: 8px; padding: 15px; margin-top: 15px; color: #5b21b6; }
        .nav-links { margin-top: 25px; text-align: center; }
        .nav-links a { color: #7c3aed; text-decoration: none; font-weight: 500; margin: 0 8px; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">Praktik 3: Prefix Route</span>
        <h1>{{ $title }}</h1>

        <div class="route-code">
            Route::prefix('admin')->group(function () {<br>
            &nbsp;&nbsp;Route::get('/dashboard', [AdminController::class, 'dashboard']);<br>
            &nbsp;&nbsp;Route::get('/laporan', [AdminController::class, 'laporan']);<br>
            });
        </div>

        <div class="info-box">
            <p><strong>URL Aktif:</strong> <code>/admin/dashboard</code></p>
            <p>{{ $info }}</p>
        </div>

        <div class="nav-links">
            <a href="{{ url('/profil') }}">← Basic Routing</a>
            <a href="{{ url('/admin/laporan') }}">Ke /admin/laporan →</a>
        </div>
    </div>
</body>
</html>
