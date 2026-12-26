@props(['title'])
<div class="empty">
    <h2>{{ $title }}</h2>
    <p>{{ $slot }}</p>
    <a class="btn btn-line" href="{{ route('contact') }}">Nous écrire</a>
</div>
