@if ($paginator->hasPages())
    <nav class="pages" aria-label="Pages">
        @if ($paginator->onFirstPage())<span class="off">Précédent</span>@else<button type="button" wire:click="previousPage('{{ $paginator->getPageName() }}')">Précédent</button>@endif
        @foreach (range(1, $paginator->lastPage()) as $page)
            @if ($page === $paginator->currentPage())<span aria-current="page">{{ $page }}</span>@else<button type="button" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" aria-label="Page {{ $page }}">{{ $page }}</button>@endif
        @endforeach
        @if ($paginator->hasMorePages())<button type="button" wire:click="nextPage('{{ $paginator->getPageName() }}')">Suivant</button>@else<span class="off">Suivant</span>@endif
    </nav>
@endif
