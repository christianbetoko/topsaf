@extends('emails.layout')
@section('preheader', \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $letter->body)))), 110))
@section('reason', 'Vous recevez cet e-mail car vous êtes inscrit à la newsletter de Top Santé Fukang.')
@if ($letter->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($letter->image))
    @section('photo')<img src="{{ isset($message) ? $message->embed(\Illuminate\Support\Facades\Storage::disk('public')->path($letter->image)) : asset('storage/' . $letter->image) }}" alt="" width="600" style="display:block; width:100%; height:auto; border:0;">@endsection
@endif
@section('content')
    {!! $letter->html() !!}
    <x-mail.button :url="route('home')">Voir le site</x-mail.button>
@endsection
