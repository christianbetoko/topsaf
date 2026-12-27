@props(['article', 'level' => 'h2'])
<x-card :level="$level" :title="$article->title" :url="route('actualite', $article->slug)" :image="$article->image" icon="news" :tag="$article->category?->name">
    <p class="card-date"><time datetime="{{ $article->published_at->toDateString() }}">{{ $article->dateLabel() }}</time></p>
    @if ($text = $article->summary())<p>{{ $text }}</p>@endif
</x-card>
