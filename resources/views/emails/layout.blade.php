{{-- Mise en page commune des e-mails : tableaux et styles en ligne, pour Gmail, Outlook et mobiles --}}
@php
    $contactInfo = \App\Models\ContactInfo::general();
    $logo = isset($message) ? $message->embed(public_path('assets/img/logo-mail.png')) : asset('assets/img/logo-mail.png');
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title }}</title>
    <style>
        body { margin: 0; padding: 0; }
        @media only screen and (max-width: 620px) {
            .card { width: 100% !important; }
            .pad { padding-left: 22px !important; padding-right: 22px !important; }
            .title { font-size: 23px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background:#edf4fb; font-family:Arial, Helvetica, sans-serif; color:#41506b;">
<div style="display:none; max-height:0; overflow:hidden; opacity:0;">@yield('preheader')</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#edf4fb;"><tr><td align="center" style="padding:28px 12px;">
    <table role="presentation" class="card" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; background:#ffffff; border-radius:16px; overflow:hidden;">
        <tr><td class="pad" style="padding:22px 36px;"><img src="{{ $logo }}" width="72" alt="Top Santé Fukang" style="display:block; width:72px; height:auto; border:0;"></td></tr>
        <tr><td class="pad" bgcolor="#0846a8" style="background:#0846a8; padding:30px 36px;"><h1 class="title" style="margin:0; font-size:27px; line-height:1.25; font-weight:bold; color:#ffffff;">{{ $title }}</h1></td></tr>
        <tr><td height="5" bgcolor="#10bf6b" style="height:5px; line-height:5px; font-size:0; background:#10bf6b;">&nbsp;</td></tr>
        @hasSection('photo')<tr><td>@yield('photo')</td></tr>@endif
        <tr><td class="pad" style="padding:30px 36px 32px; font-size:16px; line-height:1.6; color:#41506b;">
            @yield('content')
            <p style="margin:26px 0 0;">Cordialement,<br><strong style="color:#0a1f44;">L’équipe Top Santé Fukang</strong></p>
        </td></tr>
        <tr><td class="pad" bgcolor="#0a1f44" style="background:#0a1f44; padding:22px 36px; font-size:14px; line-height:1.7; color:#c3d3ec;">
            <strong style="color:#ffffff;">TOP SANTÉ FUKANG</strong>
            @if ($contactInfo?->phone)<br><a href="tel:{{ preg_replace('/[^+\d]/', '', $contactInfo->phone) }}" style="color:#ffffff; text-decoration:none;">{{ $contactInfo->phone }}</a>@endif
            <br><a href="mailto:{{ \App\Support\Emails::inbox() }}" style="color:#ffffff; text-decoration:none;">{{ \App\Support\Emails::inbox() }}</a>
            <br><a href="{{ url('/') }}" style="color:#ffffff; text-decoration:none;">{{ \Illuminate\Support\Str::after(url('/'), '://') }}</a>
        </td></tr>
    </table>
    <div style="max-width:560px; padding:16px 10px 0; font-size:13px; line-height:1.6; color:#56647e;">@yield('reason')@if ($leaveUrl)<br><a href="{{ $leaveUrl }}" style="color:#0846a8; font-weight:bold;">Me désinscrire</a>@endif</div>
</td></tr></table>
</body>
</html>
