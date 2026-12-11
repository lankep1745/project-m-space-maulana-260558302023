<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Akses Ditolak | M-Space</title>
    <style>
        body { margin: 0; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; background: #F8F7FC; color: #0F172A; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .card { max-width: 460px; width: 100%; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 24px; padding: 36px 28px; text-align: center; box-shadow: 0 10px 25px -10px rgba(15, 23, 42, 0.08); }
        .badge { display: inline-block; padding: 6px 14px; border-radius: 9999px; background: #FFF1F2; color: #E11D48; font-size: 12px; font-weight: 700; }
        h1 { margin: 16px 0 8px; font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
        p { margin: 0 0 24px; font-size: 14px; line-height: 1.6; color: #64748B; }
        .btn { display: inline-block; padding: 12px 24px; border-radius: 12px; background: #7C3AED; color: #FFFFFF; text-decoration: none; font-size: 13px; font-weight: 700; }
    </style>
</head>
<body>
    <main class="card">
        <span class="badge">403 • Akses Dibatasi</span>
        <h1>Anda Tidak Memiliki Izin</h1>
        <p>Halaman atau tindakan ini hanya dapat diakses oleh pemilik akun yang berwenang atau administrator M-Space.</p>
        <a href="{{ url('/dashboard') }}" class="btn">Kembali ke Dashboard</a>
    </main>
</body>
</html>
