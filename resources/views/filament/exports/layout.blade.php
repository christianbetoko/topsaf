{{-- Présentation commune des PDF, aux couleurs du logo --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }} - TOP SANTÉ FUKANG</title>
    <style>
        @page { margin: 34px 38px 54px; }
        body { margin: 0; color: #2b3a55; font-family: DejaVu Sans, sans-serif; font-size: 10px; line-height: 1.5; }
        .head { width: 100%; margin-bottom: 20px; border-bottom: 3px solid #00bf62; }
        .head td { padding: 0 0 12px; vertical-align: middle; }
        .head h1 { margin: 0; color: #0348ad; font-size: 20px; line-height: 1.2; }
        .head p { margin: 3px 0 0; color: #56647e; }
        h2 { margin: 22px 0 8px; color: #0a1f44; font-size: 13px; page-break-after: avoid; }
        .list { width: 100%; border-collapse: collapse; }
        .list th { padding: 7px 8px; background: #0348ad; color: #fff; font-size: 9px; text-align: left; }
        .list td { padding: 7px 8px; border-bottom: 1px solid #d7e2f0; vertical-align: top; word-wrap: break-word; }
        .list tr:nth-child(even) td { background: #f4f8fd; }
        .list .num { text-align: right; white-space: nowrap; }
        .empty { padding: 20px; background: #edf4fb; text-align: center; }
        .foot { position: fixed; bottom: -34px; left: 0; right: 0; padding-top: 7px; border-top: 1px solid #d7e2f0; color: #56647e; font-size: 8px; }
        .foot .page { float: right; }
        .foot .page:after { content: "Page " counter(page); }
    </style>
    @yield('css')
</head>
<body>
    <div class="foot"><span class="page"></span>TOP SANTÉ FUKANG. Document confidentiel, réservé à l’équipe.</div>
    <table class="head"><tr>
        <td width="62"><img src="{{ public_path('assets/img/topsaf-pdf.jpg') }}" width="48" alt=""></td>
        <td><h1>{{ $title }}</h1><p>@yield('summary') Exporté le {{ $generatedAt->format('d/m/Y à H:i') }}.</p></td>
        <td width="70" style="text-align:right"><img src="{{ public_path('assets/img/fukang-pdf.jpg') }}" width="60" alt=""></td>
    </tr></table>
    @yield('body')
</body>
</html>
