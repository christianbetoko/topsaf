@props(['title' => null])
{{-- Derniers témoignages publiés, sans doublon ; masqués s’il y en a moins de deux --}}
@php($quotes = \App\Models\Temoignage::where('is_active', true)->latest()->take(12)->get()->unique(fn ($quote) => trim($quote->content))->take(3))
@if ($title && $quotes->count() > 1)
    <section class="section">
        <div class="wrap">
            <div class="section-head section-head-row"><h2>{{ $title }}</h2><a class="btn btn-line" href="{{ route('testimolnials') }}">Tous les témoignages</a></div>
            <div class="quotes" data-count="{{ $quotes->count() }}">
                @foreach ($quotes as $quote)
                    <figure class="quote reveal"><blockquote>« {{ \Illuminate\Support\Str::limit(trim($quote->content), 260) }} »</blockquote><figcaption class="who">@if ($quote->image)<img src="{{ asset('storage/' . $quote->image) }}" alt="" loading="lazy">@else<x-badge-icon name="user" />@endif<div><strong>{{ $quote->name }}</strong><span>{{ collect([$quote->job, $quote->company])->filter()->implode(', ') }}</span></div></figcaption></figure>
                @endforeach
            </div>
        </div>
    </section>
@endif
