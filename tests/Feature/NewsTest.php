<?php

namespace Tests\Feature;

use App\Filament\Resources\ArticleCategoryResource\Pages\CreateArticleCategory;
use App\Filament\Resources\ArticleCategoryResource\Pages\EditArticleCategory;
use App\Filament\Resources\ArticleCategoryResource\Pages\ListArticleCategories;
use App\Filament\Resources\ArticleResource\Pages\CreateArticle;
use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Filament\Resources\ArticleResource\Pages\ListArticles;
use App\Filament\Resources\SlideResource\Pages\CreateSlide;
use App\Filament\Resources\SlideResource\Pages\ListSlides;
use App\Livewire\Actualites;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Slide;
use App\Models\User;
use Livewire\Livewire;
use Tests\SiteTestCase;

/** Actualités, catégories et grand slider de l'accueil. */
class NewsTest extends SiteTestCase
{
    public function test_news_and_categories_are_managed_in_the_admin(): void
    {
        $this->actingAs(User::factory()->create());
        Livewire::test(CreateArticleCategory::class)->fillForm(['name' => 'Partenariats'])->call('create')->assertHasNoFormErrors();
        $category = ArticleCategory::firstWhere('slug', 'partenariats');
        Livewire::test(CreateArticle::class)->assertSee('Aperçu sur téléphone')->fillForm(['title' => 'Nouvelle antenne', 'article_category_id' => $category->id, 'content' => '<p>Ouverture à Goma</p><script>alert(1)</script>'])->call('create')->assertHasNoFormErrors();
        // Tout est facultatif, et deux titres identiques gardent deux adresses
        Livewire::test(CreateArticle::class)->call('create')->assertHasNoFormErrors();
        Livewire::test(CreateArticle::class)->call('create')->assertHasNoFormErrors();
        $this->assertSame(['nouvelle-antenne', 'actualite', 'actualite-2'], Article::orderBy('id')->pluck('slug')->all());

        $this->get('/actualite/nouvelle-antenne')->assertOk()->assertSee('Ouverture à Goma')->assertSee('Partenariats')->assertDontSee('<script>alert(1)', false);
        $this->get('/actualite/actualite')->assertOk();
        $this->get('/')->assertSee('Les dernières nouvelles')->assertSee('Nouvelle antenne');

        Livewire::test(EditArticle::class, ['record' => Article::first()->id])->fillForm(['title' => 'Antenne de Goma'])->call('save')->assertHasNoFormErrors();
        $this->assertSame('nouvelle-antenne', Article::first()->slug);
        Livewire::test(ListArticles::class)->assertOk()->assertCanSeeTableRecords(Article::all());
        Livewire::test(ListArticleCategories::class)->assertOk();
        Livewire::test(EditArticleCategory::class, ['record' => $category->id])->callAction('delete');
        $this->assertNull(Article::first()->article_category_id);
        $this->get('/en/actualite/nouvelle-antenne')->assertOk()->assertSee('All news');
    }

    public function test_drafts_and_scheduled_news_stay_hidden(): void
    {
        Article::create(['title' => 'Brouillon secret', 'is_active' => false]);
        $later = Article::create(['title' => 'Annonce programmee', 'published_at' => now()->addDay()]);
        foreach (['/actualites', '/'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('Brouillon secret')->assertDontSee('Annonce programmee');
        }
        $this->get('/actualite/brouillon-secret')->assertNotFound();
        $this->get('/actualite/'.$later->slug)->assertNotFound();
        $this->travel(2)->days();
        $this->get('/actualite/'.$later->slug)->assertOk();
    }

    public function test_news_are_filtered_and_featured_first(): void
    {
        $health = ArticleCategory::firstWhere('slug', 'sante');
        Article::create(['title' => 'Bien boire', 'article_category_id' => $health->id, 'published_at' => now()->subDays(3), 'is_featured' => true]);
        Article::create(['title' => 'Rencontre du mois', 'published_at' => now()->subDay()]);
        $this->get('/actualites')->assertSeeInOrder(['Bien boire', 'Rencontre du mois'])->assertDontSee('Vie de l’association');
        Livewire::test(Actualites::class)->call('setCategory', 'sante')->assertSee('Bien boire')->assertDontSee('Rencontre du mois');
        $this->get('/actualites?categorie=sante')->assertSee('Bien boire')->assertDontSee('Rencontre du mois');
        $this->get('/actualites?categorie[]=x')->assertOk();
        $this->get('/actualites?categorie=inconnue')->assertOk()->assertSee('Aucune actualité dans cette catégorie');
    }

    public function test_the_slider_follows_the_chosen_order(): void
    {
        $this->get('/')->assertOk()->assertSee('data-slider', false)->assertDontSee('data-pause', false);
        $this->actingAs(User::factory()->create());
        foreach (['Premiere', 'Deuxieme'] as $title) {
            Slide::create(['title' => $title, 'image' => $title.'.jpg', 'is_active' => true, 'url' => '/formations']);
        }
        Livewire::test(CreateSlide::class)->call('create')->assertHasNoFormErrors();
        Slide::create(['title' => 'Cachee', 'image' => 'c.jpg', 'is_active' => false]);
        $this->get('/')->assertSeeInOrder(['entreprendre.', 'Deuxieme', 'Premiere'])->assertDontSee('Cachee')->assertSee('data-pause', false);
        [$first, $second] = Slide::orderBy('id')->take(2)->get()->all();
        Livewire::test(ListSlides::class)->call('reorderTable', [(string) $first->id, (string) $second->id]);
        $this->get('/')->assertSeeInOrder(['Premiere', 'Deuxieme']);
        $this->assertSame(1, substr_count($this->get('/')->getContent(), '<h1'));
    }

    public function test_the_site_works_before_the_migration(): void
    {
        Slide::create(['title' => 'BBS', 'image' => 'b.jpg', 'is_active' => true]);
        (require database_path('migrations/2026_12_27_140000_create_articles_and_order_slides.php'))->down();
        $this->get('/')->assertOk()->assertSee('BBS');
        $this->get('/actualites')->assertOk()->assertSee('Aucune actualité publiée');
        $this->get('/actualite/x')->assertNotFound();
    }
}
