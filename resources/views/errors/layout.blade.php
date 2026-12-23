<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $code ?? 'Error' }} | {{ config('app.name', 'Monitoring Pelatihan Kerja') }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #0c0d10; color: #f3f4f6; margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .card { max-width: 480px; width: 100%; background: #14161b; border: 1px solid #262933; border-top: 3px solid #e11d48; border-radius: 16px; padding: 28px; box-sizing: border-box; }
        .code { font-family: ui-monospace, SFMono-Regular, monospace; font-size: 12px; font-weight: 700; color: #fb7185; letter-spacing: 0.08em; text-transform: uppercase; }
        h1 { font-size: 22px; margin: 8px 0 10px; line-height: 1.3; }
        p { font-size: 14px; color: #9ca3af; line-height: 1.6; margin: 0 0 22px; }
        a { display: inline-block; padding: 10px 16px; border-radius: 10px; background: #e11d48; color: #fff; text-decoration: none; font-size: 13px; font-weight: 600; }
    </style>
</head>
<body>
    <main class="card">
        <div class="code">Kode {{ $code ?? '500' }}</div>
        <h1>{{ $title ?? 'Terjadi Kesalahan' }}</h1>
        <p>{{ $message ?? 'Permintaan tidak dapat diproses saat ini. Silakan kembali ke beranda aplikasi.' }}</p>
        <a href="{{ url('/') }}">Kembali ke Beranda</a>
    </main>
</body>
</html>
