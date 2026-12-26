<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource;
use App\Filament\Resources\PageResource\Pages\CreatePage;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PageResource\Pages\ListPages;
use App\Models\Page;
use App\Models\User;
use App\Support\PageCatalog;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\SiteTestCase;

class PageContentTest extends SiteTestCase
{
    private function signIn(): void
    {
        $this->actingAs(User::forceCreate(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('secret-test')]));
    }

    private function edit(string $key)
    {
        return Livewire::test(EditPage::class, ['record' => Page::firstWhere('key', $key)->id]);
    }

    public function test_pages_require_a_login(): void
    {
        $this->get(PageResource::getUrl())->assertRedirect('/admin/login');
    }

    public function test_every_page_has_a_form_that_opens_and_saves_without_changing_the_site(): void
    {
        $this->signIn();
        Livewire::test(ListPages::class)->assertOk()->assertCanSeeTableRecords(Page::all());
        $this->assertSameSize(PageCatalog::all(), Page::all());
        $before = $this->get('/produits')->getContent();
        foreach (array_keys(PageCatalog::all()) as $key) {
            $this->edit($key)->assertOk()->call('save')->assertHasNoFormErrors();
        }
        $text = fn ($html) => preg_replace('/\s+/u', ' ', strip_tags(preg_replace('~<(script|style).*?</\1>~s', '', str_replace('<', ' <', $html))));
        $this->assertSame($text($before), $text($this->get('/produits')->getContent()));
        $this->get('/faq')->assertOk()->assertSee('Que veut dire BBS ?');
    }

    public function test_texts_edited_in_the_admin_appear_on_the_site(): void
    {
        $this->signIn();
        $this->edit('formations')->fillForm([
            'title' => 'Nos programmes', 'lead' => 'Il y a {adresses} lieux.',
            'content.themes_title' => null,
            'content.why_html' => '<p>Bonjour <a href="/contact">écrivez</a><script>alert(1)</script></p>',
            'blocks' => [['type' => 'text', 'data' => ['title' => 'Section neuve', 'html' => '<p>Texte neuf</p>', 'place' => 'after', 'tone' => 'tint', 'button' => 'Aller', 'url' => '/produits']]],
            'english.title' => 'Our programmes',
        ])->call('save')->assertHasNoFormErrors();

        $this->get('/formations')->assertSee('Nos programmes')->assertSee('Il y a 0 lieux.')->assertSee('Section neuve')->assertSee('Texte neuf')
            ->assertDontSee('Ce que vous allez apprendre')->assertDontSee('alert(1)', false)->assertSee('S’inscrire en trois étapes')->assertSee('<title>Nos programmes - TOP SANTÉ FUKANG</title>', false);
        $this->get('/en/formations')->assertSee('Our programmes')->assertSee('/en/contact">écrivez', false);
    }

    public function test_a_page_created_in_the_admin_is_online_and_in_the_menu(): void
    {
        $this->signIn();
        Livewire::test(CreatePage::class)->fillForm(['title' => 'Nos partenaires', 'menu' => 'about', 'in_footer' => true, 'is_active' => true, 'blocks' => [
            ['type' => 'cards', 'data' => ['title' => 'Avec nous', 'look' => 'panel', 'place' => 'after', 'tone' => 'plain', 'items' => [['icon' => 'heart', 'title' => 'Un hôpital', 'url' => '/contact']]]],
            ['type' => 'faq', 'data' => ['title' => 'Questions', 'place' => 'before', 'tone' => 'plain', 'items' => [['title' => 'Qui ?', 'html' => '<p>Vous.</p>']]]],
            ['type' => 'steps', 'data' => ['title' => 'Étapes', 'place' => 'after', 'tone' => 'plain', 'items' => [['icon' => 'pen', 'title' => 'Écrire']]]],
            ['type' => 'video', 'data' => ['title' => 'Film', 'video' => 'https://youtu.be/dQw4w9WgXcQ', 'place' => 'after', 'tone' => 'plain']],
            ['type' => 'quote', 'data' => ['text' => 'Merci', 'author' => 'Awa', 'place' => 'after', 'tone' => 'plain']],
        ]])->call('create')->assertHasNoFormErrors();

        $page = Page::firstWhere('slug', 'nos-partenaires');
        $this->get('/page/nos-partenaires')->assertOk()->assertSee('Un hôpital')->assertSee('Vous.')->assertSee('« Merci »')->assertSee('dQw4w9WgXcQ')->assertSee('<title>Nos partenaires', false);
        $this->assertSame(2, substr_count($this->get('/contact')->getContent(), '/page/nos-partenaires"'));
        $page->update(['is_active' => false]);
        $this->get('/page/nos-partenaires')->assertNotFound();
        $this->get('/contact')->assertDontSee('/page/nos-partenaires');
    }

    public function test_unsafe_links_are_refused(): void
    {
        $this->signIn();
        $this->edit('about')->fillForm(['blocks' => [['type' => 'text', 'data' => ['html' => '<p>x</p>', 'place' => 'after', 'tone' => 'plain', 'button' => 'Clic', 'url' => 'javascript:alert(1)']]]])
            ->call('save')->assertHasFormErrors();
    }

    public function test_original_pages_cannot_be_deleted(): void
    {
        Page::firstWhere('key', 'home')->delete();
        $this->assertNotNull(Page::firstWhere('key', 'home'));
    }

    public function test_the_site_works_before_the_migration(): void
    {
        Schema::drop('pages');
        foreach (['/', '/apropos', '/faq', '/conditions-utilisation', '/en/produits'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
