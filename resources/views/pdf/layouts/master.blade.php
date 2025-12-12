<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; }
        header { display:flex; justify-content:space-between; align-items:center; margin-bottom: 10px; }
        .title { font-size: 18px; font-weight: bold; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #999; padding:6px; }
        th { background:#eee; }
        .small { font-size: 11px; color:#666; }
        .highlight { background: #ffecec; }
        footer { margin-top: 10px; font-size: 11px; color:#666; }
    </style>
</head>
<body>
    <header>
        <div class="title">{{ $title ?? 'Report' }}</div>
        <div style="text-align: right;">
            <div class="small">Generated: {{ $generatedAt ?? now() }}</div>
            @if(isset($generatedBy))
            <div class="small">Dicetak oleh: {{ $generatedBy }}</div>
            @endif
        </div>
    </header>
    <main>
        @yield('content')
    </main>
    <footer>
        @yield('footer')
    </footer>
</body>
</html>

