<?php

namespace App\Support;

use App\Models\Album;
use App\Models\Conference;
use App\Models\Event;
use App\Models\Formation;
use App\Models\HistoryPhoto;
use App\Models\Slide;
use App\Models\Temoignage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/** Photos et vidéos déjà publiées sur le site : tout ajout dans l'administration apparaît ici. */
class Gallery
{
    /**
     * Albums créés dans l'administration, puis ceux tirés des événements, de l'historique et des autres pages.
     *
     * @return Collection<string, array{slug: string, title: string, description: ?string, date: ?\Carbon\Carbon, photos: Collection}>
     */
    public static function albums(): Collection
    {
        $albums = collect();
        $add = function (string $slug, string $title, iterable $photos, ?string $description = null, $date = null) use ($albums) {
            $photos = collect($photos)->unique('image')->filter(fn ($photo) => self::isPhoto((string) $photo['image']))->values();
            while ($albums->has($slug)) {
                $slug .= '-2';
            }
            if ($photos->isNotEmpty()) {
                $albums->put($slug, compact('slug', 'title', 'description', 'date', 'photos'));
            }
        };

        // La table n'existe pas tant que la migration n'a pas été lancée
        if (Schema::hasTable('albums')) {
            foreach (Album::where('is_active', true)->orderByDesc('taken_on')->latest()->get() as $album) {
                $add($album->slug, $album->title, array_map(fn ($image) => ['image' => $image, 'title' => $album->title], (array) $album->photos), $album->description, $album->taken_on);
            }
        }
        foreach (Event::where('is_active', true)->latest()->get() as $event) {
            $add('evenement-'.$event->slug, $event->title, array_map(fn ($image) => ['image' => $image, 'title' => $event->title], array_filter((array) $event->images)));
        }
        $list = fn ($items) => $items->map(fn ($item) => ['image' => $item->image, 'title' => trim($item->title)]);
        $add('notre-histoire', 'Notre histoire', $list(HistoryPhoto::where('is_active', true)->whereNotNull('image')->latest()->get()), 'Les étapes de notre parcours.');
        $add('formations-et-conferences', 'Formations et conférences', $list(Formation::where('is_active', true)->whereNotNull('image')->latest()->get())
            ->concat($list(Conference::where('is_active', true)->whereNotNull('image')->latest('_date')->get()))
            ->concat($list(Slide::where('is_active', true)->whereNotNull('image')->latest()->get())));

        return $albums;
    }

    /** Toutes les photos, sans doublon. */
    public static function photos(): Collection
    {
        return self::albums()->flatMap(fn ($album) => $album['photos'])->unique('image')->values();
    }

    /** @return Collection<int, array{id: ?string, url: string, title: string, album: string}> */
    public static function videos(): Collection
    {
        $sources = [
            'Événements' => Event::where('is_active', true)->whereNotNull('video_url')->latest()->get(),
            'Conférences' => Conference::where('is_active', true)->whereNotNull('video_url')->latest('_date')->get(),
            'Formations' => Formation::where('is_active', true)->whereNotNull('video_url')->latest()->get(),
            'Témoignages' => Temoignage::where('is_active', true)->whereNotNull('youtube_url')->latest()->get(),
            'À la une' => Slide::where('is_active', true)->whereNotNull('video_url')->latest()->get(),
        ];
        $videos = collect();
        foreach ($sources as $album => $items) {
            foreach ($items as $item) {
                $url = trim((string) ($item->video_url ?? $item->youtube_url));
                $videos->push(['id' => self::youtubeId($url), 'url' => $url, 'title' => trim((string) ($item->title ?? $item->name)), 'album' => $album]);
            }
        }

        return $videos->filter(fn ($video) => $video['url'] !== '')->unique(fn ($video) => $video['id'] ?: $video['url'])->values();
    }

    public static function youtubeId(string $url): ?string
    {
        $found = preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~i', $url, $m)
            || preg_match('/^([A-Za-z0-9_-]{11})$/', trim($url), $m);

        return $found ? $m[1] : null;
    }

    /** Écarte les logos et les fichiers absents : une photo est assez grande et n'est pas un carré de petite taille. */
    private static function isPhoto(string $path): bool
    {
        return Cache::remember('photo:'.$path, now()->addDay(), function () use ($path) {
            $disk = Storage::disk('public');
            [$width, $height] = $disk->exists($path) ? (@getimagesize($disk->path($path)) ?: [0, 0]) : [0, 0];

            return min($width, $height) >= 1000 || ($width >= 640 && $width !== $height);
        });
    }
}
