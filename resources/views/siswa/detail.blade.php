<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4. Route with Parameters - Detail Siswa</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; margin: 0; padding: 40px; }
        .card { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #d97706; }
        .badge { background: #fef3c7; color: #92400e; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; display: inline-block; margin-bottom: 15px; }
        h1 { color: #1e293b; margin-top: 0; }
        p { color: #475569; }
        .route-code { background: #1e293b; color: #fcd34d; padding: 12px 16px; border-radius: 8px; font-family: monospace; font-size: 0.9rem; margin: 15px 0; }
        .param-highlight { font-size: 1.1rem; font-weight: bold; color: #d97706; background: #fffbeb; padding: 14px; border-left: 4px solid #d97706; border-radius: 0 8px 8px 0; margin: 20px 0; }
        .nav-links { margin-top: 25px; text-align: center; }
        .nav-links a { color: #d97706; text-decoration: none; font-weight: 500; margin: 0 8px; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">Praktik 4: Route with Parameters</span>
        <h1>{{ $nama }}</h1>

        <div class="route-code">Route::get('/siswa/{id}', 'detail');</div>

        <div class="param-highlight">
            Parameter dari URL: <code>{id}</code> = <strong>{{ $id }}</strong>
        </div>

        <p>{{ $keterangan }}</p>

        <div class="nav-links">
            <a href="{{ url('/siswa') }}">← Kembali ke Daftar</a>
            <a href="{{ url('/siswa/1') }}">ID = 1</a>
            <a href="{{ url('/siswa/2') }}">ID = 2</a>
            <a href="{{ url('/siswa/3') }}">ID = 3</a>
        </div>
    </div>
</body>
</html>
