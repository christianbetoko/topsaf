<?php

namespace Tests\Feature;

use App\Models\Album;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\SiteTestCase;

class PagesTest extends SiteTestCase
{
    private const PAGES = ['/', '/apropos', '/historique', '/contact', '/temoignages', '/nos-adresses', '/formations', '/conferences', '/evenements', '/actualites', '/formation/motivation', '/conference/bbs', '/produits', '/inscription-formation/motivation', '/inscription-conference/bbs', '/galerie-photos', '/galerie-videos', '/faq', '/conditions-utilisation', '/politique-confidentialite'];

    public function test_every_page_opens_in_french_and_english(): void
    {
        foreach (self::PAGES as $page) {
            $this->get('http://localhost'.$page)->assertOk()->assertSee('<html lang="fr">', false)->assertDontSee('class="credit"', false);
            $this->get('http://localhost'.rtrim('/en'.$page, '/'))->assertOk()->assertSee('<html lang="en">', false)->assertSee('Terms of use');
        }
    }

    public function test_unknown_pages_show_the_site_error_page(): void
    {
        $this->get('/rien')->assertNotFound()->assertSee('Page introuvable');
        $this->get('/en/nothing')->assertNotFound()->assertSee('Page not found');
        $this->get('/galerie-photos/rien')->assertNotFound();
    }

    public function test_the_terms_name_the_webmaster(): void
    {
        $this->get('/conditions-utilisation')->assertSee('conçu et réalisé par')->assertSee('Christian Betoko');
    }

    public function test_an_album_shows_all_its_photos(): void
    {
        Storage::fake('public');
        $photos = array_map(fn ($n) => UploadedFile::fake()->image("$n.jpg", 1200, 800)->store('albums', 'public'), range(1, 4));
        Album::create(['title' => 'BBS Goma', 'photos' => $photos]);
        $second = Album::create(['title' => 'BBS Goma', 'photos' => $photos]);
        Album::create(['title' => 'Brouillon', 'photos' => $photos, 'is_active' => false]);

        $this->assertSame('bbs-goma-2', $second->slug);
        $this->get('/galerie-photos')->assertSee('BBS Goma')->assertSee('4 photos')->assertDontSee('Brouillon');
        $page = $this->get('/galerie-photos/bbs-goma')->assertOk()->getContent();
        $this->assertSame(4, substr_count($page, 'data-zoom='));
        $this->get('/galerie-photos/brouillon')->assertNotFound();
    }
}
