@props(['item', 'route', 'icon', 'image' => null, 'level' => 'h2'])
{{-- Événement ou conférence : échéance sur la photo, puis date et lieu --}}
@php($photos = is_array($item->images) ? count(array_filter($item->images)) : 0)
<x-card :level="$level" :title="$item->title" :url="route($route, $item->slug)" :image="$image" :icon="$icon" :tag="$item->countdown() ?? ($photos > 1 ? $photos . ' photos' : null)" :class="$item->isPast() ? 'is-past' : ''">
    <x-facts :rows="['calendar' => $item->dateLabel(), 'pin' => $item->location, 'tag' => $item->price]" />
    @if ($text = \App\Support\PageContent::excerpt($item->description))<p>{{ $text }}</p>@endif
    {{ $slot }}
</x-card>
