<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Actualite extends Component
{
    #[Locked]
    public $slug;

    public function mount($slug): void
    {
        $this->slug = $slug;
    }

    public function render()
    {
        abort_unless(Article::ready(), 404);
        $article = Article::online()->with('category')->where('slug', $this->slug)->firstOrFail();
        // Même catégorie d'abord, puis les plus récentes
        $related = Article::online()->with('category')->whereKeyNot($article->id)->latest('published_at')->take(12)->get()
            ->sortBy(fn (Article $other) => $article->article_category_id && $other->article_category_id === $article->article_category_id ? 0 : 1)->take(3);

        return view('livewire.actualite', compact('article', 'related'))
            ->title(trim($article->title).' - TOP SANTÉ FUKANG')
            ->layoutData(array_filter([
                'description' => $article->summary(155),
                'image' => $article->image ? asset('storage/'.$article->image) : null,
            ]));
    }
}
