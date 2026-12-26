<?php

namespace App\Support;

use App\Models\Address;
use App\Models\CategoryProduct;
use App\Models\Conference;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Formation;
use App\Models\InscriptionConference;
use App\Models\InscriptionFormation;
use App\Models\NewletterSubscriber;
use App\Models\Product;
use App\Models\SiteVisit;
use App\Models\Temoignage;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Chiffres du tableau de bord et du rapport PDF : une seule source, donc les mêmes résultats partout. */
class Figures
{
    public const PERIODS = [7 => '7 derniers jours', 30 => '30 derniers jours', 90 => '3 derniers mois', 365 => '12 derniers mois'];

    /** Demandes reçues par le site : [titre, modèle]. */
    private const RECEIVED = [
        'messages' => ContactMessage::class,
        'formations' => InscriptionFormation::class,
        'conferences' => InscriptionConference::class,
        'abonnes' => NewletterSubscriber::class,
    ];

    public static function days(mixed $value): int
    {
        return array_key_exists((int) $value, self::PERIODS) ? (int) $value : 30;
    }

    /** Total de la période et de la période précédente, de même durée. @return array{0: int, 1: int} */
    public static function compare(string $what, int $days): array
    {
        $count = fn (int $from, int $to) => $what === 'visites'
            ? (int) SiteVisit::whereDate('visit_date', '>=', self::day($from))->whereDate('visit_date', '<=', self::day($to))->sum('visits')
            : self::RECEIVED[$what]::whereBetween('created_at', [self::day($from), self::day($to)->endOfDay()])->count();

        return [$count($days - 1, 0), $count(2 * $days - 1, $days)];
    }

    /** Une valeur par jour, ou par mois sur un an. @return Collection<string, int> */
    public static function series(string $what, int $days): Collection
    {
        $byMonth = $days > 92;
        $from = $byMonth ? self::day(0)->startOfMonth()->subMonths(11) : self::day($days - 1);
        $label = fn ($date) => CarbonImmutable::parse($date)->locale('fr')->isoFormat($byMonth ? 'MMM YYYY' : 'D MMM');

        $series = collect();
        for ($date = $from; $date <= self::day(0); $date = $byMonth ? $date->addMonth() : $date->addDay()) {
            $series[$label($date)] = 0;
        }
        $rows = $what === 'visites'
            ? SiteVisit::whereDate('visit_date', '>=', $from)->get(['visit_date', 'visits'])->map(fn ($row) => [$row->visit_date, (int) $row->visits])
            : self::RECEIVED[$what]::where('created_at', '>=', $from)->toBase()->pluck('created_at')->map(fn ($date) => [$date, 1]);
        foreach ($rows as [$date, $value]) {
            if ($series->has($label($date))) {
                $series[$label($date)] += $value;
            }
        }

        return $series;
    }

    /** @return Collection<string, int> */
    public static function productsByCategory(): Collection
    {
        return CategoryProduct::withCount(['products' => fn ($query) => $query->where('is_active', true)])->get()
            ->mapWithKeys(fn ($category) => [$category->name => $category->products_count])->filter()->sortDesc();
    }

    /** @return Collection<string, int> */
    public static function addressesByCity(int $limit = 10): Collection
    {
        return Address::where('is_active', true)->get()->countBy(fn (Address $address) => $address->cityName() ?: 'Autres localités')->sortDesc()->take($limit);
    }

    /** Inscrits par formation et par conférence. @return Collection<string, int> */
    public static function registrationsByActivity(int $limit = 10): Collection
    {
        return Formation::withCount('inscriptions')->get()->mapWithKeys(fn ($item) => ['Formation : '.trim($item->title) => $item->inscriptions_count])
            ->union(Conference::withCount('inscriptions')->get()->mapWithKeys(fn ($item) => ['Conférence : '.trim($item->title) => $item->inscriptions_count]))
            ->filter()->sortDesc()->take($limit);
    }

    /** Ce qui est en ligne. @return array<string, int> */
    public static function published(): array
    {
        $active = fn (string $model) => $model::where('is_active', true)->count();

        return [
            'Produits' => $active(Product::class),
            'Produits en rupture' => Product::where('is_active', true)->where('stock', '<=', 0)->count(),
            'Formations' => $active(Formation::class),
            'Conférences' => $active(Conference::class),
            'Événements' => $active(Event::class),
            'Témoignages' => $active(Temoignage::class),
            'Adresses' => $active(Address::class),
            'Albums photos' => Gallery::albums()->count(),
        ];
    }

    private static function day(int $ago): CarbonImmutable
    {
        return CarbonImmutable::today()->subDays($ago);
    }
}
