<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Actualités - TOP SANTÉ FUKANG')]
class Actualites extends Component
{
    use WithPagination;

    #[Url]
    public $categorie = '';

    public function paginationView(): string
    {
        return 'partials.pagination';
    }

    public function setCategory(string $slug): void
    {
        $this->categorie = $slug;
        $this->resetPage();
    }

    public function render()
    {
        $slug = is_string($this->categorie) ? $this->categorie : '';
        $ready = Article::ready();

        return view('livewire.actualites', [
            'current' => $slug,
            'categories' => $ready ? ArticleCategory::whereHas('articles', fn ($query) => $query->online())->orderBy('name')->get() : collect(),
            'articles' => $ready
                ? Article::online()->with('category')->when($slug !== '', fn ($query) => $query->whereRelation('category', 'slug', $slug))
                    ->orderByDesc('is_featured')->latest('published_at')->latest('id')->paginate(10)
                : new LengthAwarePaginator([], 0, 10),
        ]);
    }
}
