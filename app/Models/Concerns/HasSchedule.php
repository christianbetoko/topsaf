<?php

namespace App\Models\Concerns;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Date d'une activité : « J-3 », « Aujourd'hui », « En cours » ou « Déjà passé ». La date reste facultative. */
trait HasSchedule
{
    public static function startField(): string
    {
        return 'start_date';
    }

    /** Le jour change à minuit à Kinshasa, pas à l'heure du serveur. */
    private static function now(): CarbonImmutable
    {
        return CarbonImmutable::parse(CarbonImmutable::now('Africa/Kinshasa')->toDateString());
    }

    private function dayOf(string $field): ?CarbonImmutable
    {
        return filled($this->{$field}) ? CarbonImmutable::parse(CarbonImmutable::parse($this->{$field})->toDateString()) : null;
    }

    public function startsOn(): ?CarbonImmutable
    {
        return $this->dayOf(static::startField());
    }

    public function endsOn(): ?CarbonImmutable
    {
        return $this->dayOf('end_date') ?? $this->startsOn();
    }

    public function isPast(): bool
    {
        return (bool) $this->endsOn()?->lt(self::now());
    }

    public function countdown(): ?string
    {
        $start = $this->startsOn();
        $today = self::now();

        return match (true) {
            $this->isPast() => 'Déjà passé',
            $start === null => null,
            $start->eq($today) => 'Jour J : aujourd’hui',
            $start->lt($today) => 'En cours',
            default => 'Jour J-'.(int) $today->diffInDays($start),
        };
    }

    /** « 12 octobre 2026 », « 12 – 14 octobre 2026 à 14:00 » */
    public function dateLabel(): ?string
    {
        $start = $this->startsOn();
        if (! $start) {
            return null;
        }
        $end = $this->endsOn();
        $label = $start->translatedFormat('j F Y');
        if ($end->gt($start)) {
            $label = $start->translatedFormat($start->isSameMonth($end) ? 'j' : ($start->year === $end->year ? 'j F' : 'j F Y')).' – '.$end->translatedFormat('j F Y');
        }

        return $label.($this->start_time ? ', '.$this->start_time : '');
    }

    /** À venir (la plus proche d'abord, puis sans date) et passées (la plus récente d'abord). @return array{0: Collection, 1: Collection} */
    public static function schedule(bool $undatedIsComing = true): array
    {
        $past = fn (self $item) => $item->isPast() || (! $undatedIsComing && ! $item->startsOn());
        [$done, $coming] = static::where('is_active', true)->latest()->get()->partition($past);

        return [
            $coming->sortBy(fn (self $item) => $item->startsOn()?->timestamp ?? PHP_INT_MAX)->values(),
            $done->sortByDesc(fn (self $item) => $item->startsOn()?->timestamp ?? $item->created_at?->timestamp ?? 0)->values(),
        ];
    }
}
