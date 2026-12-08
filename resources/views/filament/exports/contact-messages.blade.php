<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Messages de contact - TOP SANTÉ FUKANG</title>
    <style>
        @page {
            margin: 32px 38px 42px;
        }

        body {
            color: #23383e;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.55;
        }

        .header {
            border-bottom: 3px solid #087c78;
            margin-bottom: 22px;
            padding-bottom: 14px;
        }

        .brand {
            color: #087c78;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .title {
            color: #173b46;
            font-size: 22px;
            font-weight: bold;
            margin: 12px 0 3px;
        }

        .meta {
            color: #64777c;
            font-size: 10px;
        }

        .message {
            border: 1px solid #dce7e4;
            border-left: 4px solid #087c78;
            margin-bottom: 14px;
            padding: 12px 14px;
        }

        .message-subject {
            color: #173b46;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .message-details {
            color: #52676d;
            font-size: 10px;
            margin-bottom: 10px;
        }

        .message-details span {
            margin-right: 12px;
        }

        .message-body {
            border-top: 1px solid #edf2f0;
            padding-top: 9px;
            white-space: pre-wrap;
            overflow-wrap: break-word;
        }

        .empty {
            background: #f3f8f6;
            color: #52676d;
            padding: 18px;
            text-align: center;
        }

        .footer {
            border-top: 1px solid #dce7e4;
            bottom: -24px;
            color: #64777c;
            font-size: 9px;
            left: 0;
            padding-top: 7px;
            position: fixed;
            right: 0;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="brand">TOP SANTÉ FUKANG</div>
        <div class="title">Messages de contact</div>
        <div class="meta">
            {{ $messages->count() }} message(s) · Exporté le {{ $generatedAt->format('d/m/Y à H:i') }}
        </div>
    </header>

    @forelse ($messages as $message)
        <article class="message">
            <div class="message-subject">{{ $message->subject }}</div>
            <div class="message-details">
                <span><strong>De :</strong> {{ $message->name }}</span>
                <span><strong>Email :</strong> {{ $message->email }}</span>
                <span><strong>Reçu le :</strong> {{ $message->created_at->format('d/m/Y à H:i') }}</span>
            </div>
            <div class="message-body">{{ $message->message }}</div>
        </article>
    @empty
        <div class="empty">Aucun message de contact à exporter.</div>
    @endforelse

    <footer class="footer">Document confidentiel · TOP SANTÉ FUKANG</footer>
</body>
</html>
