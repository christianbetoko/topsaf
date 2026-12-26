<?php

namespace App\Livewire\Concerns;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\WithPagination;

/** Activités à venir affichées en entier, activités passées page par page. */
trait SplitsSchedule
{
    use WithPagination;

    public function paginationView(): string
    {
        return 'partials.pagination';
    }

    protected function pageOf(Collection $items, int $size = 6): LengthAwarePaginator
    {
        return new LengthAwarePaginator($items->forPage($this->getPage(), $size)->values(), $items->count(), $size, $this->getPage(), ['path' => LengthAwarePaginator::resolveCurrentPath()]);
    }
}
