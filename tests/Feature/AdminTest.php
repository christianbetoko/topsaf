<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\AlbumResource\Pages\CreateAlbum;
use App\Filament\Widgets;
use App\Models\Album;
use App\Models\ContactMessage;
use App\Models\InscriptionFormation;
use App\Models\SiteVisit;
use App\Models\User;
use App\Support\Exports;
use App\Support\Figures;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\SiteTestCase;

class AdminTest extends SiteTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        SiteVisit::forceCreate(['visit_date' => today()->toDateString(), 'visits' => 12]);
        SiteVisit::forceCreate(['visit_date' => today()->subDays(35)->toDateString(), 'visits' => 5]);
        ContactMessage::forceCreate(['name' => 'Awa', 'email' => 'awa@example.test', 'subject' => 'Produit', 'message' => 'Bonjour', 'created_at' => now()->subDays(2)]);
        ContactMessage::forceCreate(['name' => 'Jean', 'email' => 'jean@example.test', 'subject' => 'Ancien', 'message' => 'Bonjour', 'created_at' => now()->subDays(100)]);
        InscriptionFormation::forceCreate(['prenom' => 'Awa', 'nom' => 'Mbala', 'postnom' => '', 'sexe' => 'Féminin', 'email' => 'awa@example.test', 'telephone' => '+243', 'adresse' => 'Test', 'formation_id' => $this->formation->id]);
    }

    private function signIn(): void
    {
        $this->actingAs(User::forceCreate(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => bcrypt('secret-test')]));
    }

    public function test_the_admin_and_the_exports_require_a_login(): void
    {
        foreach (['/admin', '/admin/exports/messages', '/admin/exports/rapport', '/admin/contact-messages/export-pdf'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
    }

    public function test_figures_follow_the_period(): void
    {
        $this->assertSame([12, 5], Figures::compare('visites', 30));
        $this->assertSame([1, 0], Figures::compare('messages', 30));
        $this->assertSame(2, Figures::series('messages', 365)->sum());
        $this->assertCount(30, Figures::series('visites', 30));
        $this->assertCount(12, Figures::series('visites', 365));
        $this->assertSame(17, Figures::series('visites', 90)->sum());
    }

    public function test_the_dashboard_and_its_widgets_render(): void
    {
        $this->signIn();
        $this->get('/admin')->assertOk()->assertSee('Tableau de bord');
        Livewire::test(Dashboard::class)->assertOk();
        foreach ([Widgets\AdminStatsOverview::class, Widgets\PublishedOverview::class, Widgets\VisitsChart::class, Widgets\RequestsChart::class, Widgets\CategoriesChart::class, Widgets\CitiesChart::class, Widgets\ActivitiesChart::class, Widgets\LatestMessages::class, Widgets\LatestRegistrations::class] as $widget) {
            foreach ([30, 365] as $days) {
                Livewire::test($widget, ['filters' => ['periode' => $days]])->assertOk();
            }
        }
    }

    public function test_every_list_downloads_as_pdf(): void
    {
        $this->signIn();
        foreach (array_keys(Exports::all()) as $type) {
            $response = $this->get('/admin/exports/'.$type)->assertOk();
            $this->assertStringStartsWith('%PDF-', $response->getContent(), $type);
        }
        $this->assertStringStartsWith('%PDF-', $this->get('/admin/exports/rapport?periode=365')->assertOk()->getContent());
        $this->get('/admin/exports/messages?du=2020-01-01&au=pas-une-date')->assertOk();
        $this->get('/admin/exports/users')->assertNotFound();
    }

    public function test_an_album_is_created_with_several_photos(): void
    {
        $this->signIn();
        Storage::fake('public');
        Livewire::test(CreateAlbum::class)
            ->fillForm(['title' => 'BBS Kinshasa', 'photos' => [UploadedFile::fake()->image('a.jpg', 1200, 800), UploadedFile::fake()->image('b.jpg', 1200, 800)]])
            ->call('create')->assertHasNoFormErrors();
        $this->assertCount(2, Album::sole()->photos);

        Livewire::test(CreateAlbum::class)->fillForm(['title' => 'Fichier dangereux', 'photos' => [UploadedFile::fake()->create('page.php', 5, 'text/x-php')]])->call('create')->assertHasFormErrors();
        $this->assertSame(1, Album::count());
    }
}
