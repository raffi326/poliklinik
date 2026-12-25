<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { font-size: 11px; color: #1e293b; margin: 0; }
        .kop { border-bottom: 2px solid #2d4499; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { margin: 0; font-size: 18px; color: #2d4499; }
        .kop p { margin: 2px 0 0; font-size: 10px; color: #64748b; }
        h2 { font-size: 14px; margin: 0 0 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #2d4499; color: #fff; text-align: left; padding: 6px 8px; font-size: 10px; text-transform: uppercase; }
        td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tr:nth-child(even) td { background: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .empty { text-align: center; color: #94a3b8; padding: 20px; }
        .footer { margin-top: 14px; font-size: 9px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Poliklinik</h1>
        <p>Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <h2>{{ $judul }}</h2>

    @yield('content')

    <div class="footer">Total data: {{ $total }}</div>
</body>
</html>
