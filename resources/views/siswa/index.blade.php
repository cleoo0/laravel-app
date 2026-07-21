<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2. Route Groups Controller - Daftar Siswa</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; margin: 0; padding: 40px; }
        .card { max-width: 700px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 5px solid #059669; }
        .badge { background: #d1fae5; color: #065f46; padding: 6px 14px; border-radius: 20px; font-weight: 600; font-size: 0.85rem; display: inline-block; margin-bottom: 15px; }
        h1 { color: #1e293b; margin-top: 0; }
        p { color: #475569; }
        .route-code { background: #1e293b; color: #6ee7b7; padding: 12px 16px; border-radius: 8px; font-family: monospace; font-size: 0.85rem; margin: 15px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; color: #334155; font-weight: 600; }
        .btn { display: inline-block; padding: 5px 12px; background: #059669; color: white; text-decoration: none; border-radius: 6px; font-size: 0.83rem; }
        .btn:hover { background: #047857; }
        .nav-links { margin-top: 25px; text-align: center; }
        .nav-links a { color: #059669; text-decoration: none; font-weight: 500; margin: 0 8px; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">Praktik 2: Route Groups Controller</span>
        <h1>Daftar Siswa</h1>
        <p>Route dikelompokkan menggunakan <code>Route::controller(SiswaController::class)->group(...)</code></p>

        <div class="route-code">
            Route::controller(SiswaController::class)->group(function () {<br>
            &nbsp;&nbsp;Route::get('/siswa', 'index');<br>
            &nbsp;&nbsp;Route::get('/siswa/{id}', 'detail');<br>
            });
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswaList as $siswa)
                <tr>
                    <td>{{ $siswa['id'] }}</td>
                    <td>{{ $siswa['nama'] }}</td>
                    <td>{{ $siswa['nis'] }}</td>
                    <td>{{ $siswa['jurusan'] }}</td>
                    <td><a href="{{ url('/siswa/' . $siswa['id']) }}" class="btn">Detail →</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="nav-links">
            <a href="{{ url('/profil') }}">← Basic Routing</a>
            <a href="{{ url('/admin/dashboard') }}">Prefix Route →</a>
        </div>
    </div>
</body>
</html>
