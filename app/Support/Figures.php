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
use App\Models\PageView;
use App\Models\Product;
use App\Models\SiteVisit;
use App\Models\Temoignage;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Chiffres du tableau de bord et du rapport PDF : une seule source, donc les mêmes résultats partout. */
class Figures
{
    public const PERIODS = [7 => '7 derniers jours', 30 => '30 derniers jours', 90 => '3 derniers mois', 365 => '12 derniers mois'];

    /** Chiffres comptés par le site. */
    public const MEASURED = [
        'visites' => 'Pages vues',
        'visiteurs' => 'Visiteurs (un par jour)',
        'formations' => 'Inscriptions aux formations',
        'conferences' => 'Inscriptions aux conférences',
        'messages' => 'Messages reçus',
        'abonnes' => 'Abonnés à la newsletter',
    ];

    /** Sources possibles d'un chiffre affiché sur le site. */
    public const SOURCES = self::MEASURED + ['produits' => 'Produits en ligne', 'adresses' => 'Adresses actives', 'evenements' => 'Événements en ligne'];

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
        $visits = self::visitColumn($what);
        $count = fn (int $from, int $to) => $visits
            ? (int) SiteVisit::whereDate('visit_date', '>=', self::day($from))->whereDate('visit_date', '<=', self::day($to))->sum($visits)
            : self::RECEIVED[$what]::whereBetween('created_at', [self::day($from), self::day($to)->endOfDay()])->count();

        return [$count($days - 1, 0), $count(2 * $days - 1, $days)];
    }

    private static function visitColumn(string $what): ?string
    {
        return ['visites' => 'visits', 'visiteurs' => 'visitors'][$what] ?? null;
    }

    /** Total depuis le début. */
    public static function total(string $what): int
    {
        return match ($what) {
            'visites', 'visiteurs' => (int) SiteVisit::sum(self::visitColumn($what)),
            'produits' => Product::where('is_active', true)->count(),
            'adresses' => Address::where('is_active', true)->count(),
            'evenements' => Event::where('is_active', true)->count(),
            default => isset(self::RECEIVED[$what]) ? self::RECEIVED[$what]::count() : 0,
        };
    }

    /** Pages les plus vues de la période. @return Collection<string, int> */
    public static function topPages(int $days, int $limit = 10): Collection
    {
        return PageView::query()->where('visit_date', '>=', self::day($days - 1)->toDateString())->groupBy('path')
            ->selectRaw('path, sum(views) as total')->orderByDesc('total')->limit($limit)->toBase()->get()
            ->mapWithKeys(fn ($row) => [$row->path === '/' ? 'Accueil' : $row->path => (int) $row->total]);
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
        $visits = self::visitColumn($what);
        $rows = $visits
            ? SiteVisit::whereDate('visit_date', '>=', $from)->get(['visit_date', $visits])->map(fn ($row) => [$row->visit_date, (int) $row->{$visits}])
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
