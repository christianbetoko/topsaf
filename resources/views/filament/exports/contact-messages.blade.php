@extends('filament.exports.layout')
@section('css')
    <style>
        .message { margin-bottom: 14px; padding: 12px 14px; border: 1px solid #d7e2f0; border-radius: 8px; }
        .message h2 { margin: 0 0 4px; }
        .message .who { margin: 0 0 9px; color: #56647e; font-size: 9px; }
        .message .text { white-space: pre-wrap; overflow-wrap: break-word; }
    </style>
@endsection
@section('summary'){{ $messages->count() }} {{ $messages->count() > 1 ? 'messages' : 'message' }}{{ $period ? ', '.$period : '' }}.@endsection
@section('body')
    @forelse ($messages as $message)
        <div class="message">
            <h2>{{ $message->subject }}</h2>
            <p class="who">{{ collect([$message->name, $message->email, $message->whatsapp ? 'WhatsApp ' . $message->whatsapp : null])->filter()->implode(', ') }}, le {{ $message->created_at?->format('d/m/Y à H:i') }}</p>
            <div class="text">{{ $message->message }}</div>
        </div>
    @empty
        <p class="empty">Aucun message de contact à exporter.</p>
    @endforelse
@endsection
