<?php

namespace Tests\Feature;

use App\Filament\Resources\AddressResource\Pages\CreateAddress;
use App\Filament\Resources\AddressResource\Pages\ListAddresses;
use App\Filament\Resources\ConferenceResource\Pages\CreateConference;
use App\Filament\Resources\ContactInfoResource\Pages\CreateContactInfo;
use App\Filament\Resources\EnterpriseResource\Pages\CreateEnterprise;
use App\Filament\Resources\EnterpriseResource\Pages\EditEnterprise;
use App\Filament\Resources\EventResource\Pages\CreateEvent;
use App\Filament\Resources\EventResource\Pages\EditEvent;
use App\Filament\Resources\FormationResource\Pages\CreateFormation;
use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Livewire\Contact;
use App\Livewire\InscriptionConference;
use App\Livewire\InscriptionFormation;
use App\Models\Address;
use App\Models\Conference;
use App\Models\ContactInfo;
use App\Models\ContactMessage;
use App\Models\Enterprise;
use App\Models\Event;
use App\Models\Formation;
use App\Models\InscriptionConference as ConferencePerson;
use App\Models\InscriptionFormation as FormationPerson;
use App\Models\Product;
use App\Models\User;
use App\Support\WhatsApp;
use Livewire\Livewire;
use OpenSpout\Reader\XLSX\Reader;
use Tests\SiteTestCase;

/** Les 14 modifications demandées par TOPSAF en décembre 2026. */
class ContentOptionsTest extends SiteTestCase
{
    private function admin(): void
    {
        $this->actingAs(User::factory()->create());
    }

    public function test_several_addresses_are_active_without_gps(): void
    {
        $this->admin();
        foreach (['Limete', 'Gombe'] as $name) {
            Livewire::test(CreateAddress::class)->fillForm(['name' => $name, 'city' => 'Kinshasa', 'address' => 'Avenue Test', 'whatsapp' => '0999873169'])->call('create')->assertHasNoFormErrors();
        }
        $this->assertSame(2, Address::where('is_active', true)->count());
        Livewire::test(ListAddresses::class)->callTableBulkAction('desactiver', Address::all());
        $this->assertSame(0, Address::where('is_active', true)->count());
        Livewire::test(ListAddresses::class)->callTableBulkAction('activer', Address::all());
        $this->get('/nos-adresses')->assertOk()->assertSee('Limete')->assertSee('Gombe')->assertSee('https://wa.me/243999873169', false);
    }

    public function test_empty_content_is_accepted_and_opens(): void
    {
        $this->admin();
        foreach ([CreateConference::class => Conference::class, CreateEvent::class => Event::class, CreateFormation::class => Formation::class, CreateProduct::class => Product::class] as $page => $model) {
            foreach ([1, 2] as $time) {
                Livewire::test($page)->call('create')->assertHasNoFormErrors();
            }
            [$second, $first] = $model::orderByDesc('id')->take(2)->get()->all();
            $this->assertNotSame($first->slug, $second->slug);
            $route = [Conference::class => 'conference', Event::class => 'evenement', Formation::class => 'formation', Product::class => 'produit'][$model];
            $this->get(route($route, $second->slug))->assertOk();
        }
        foreach (['/', '/conferences', '/evenements', '/formations', '/produits'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_event_dates_show_a_countdown_or_past(): void
    {
        $this->travelTo('2026-12-26 12:00');
        $this->admin();
        $make = fn (string $title, ?string $date) => Livewire::test(CreateEvent::class)->fillForm(['title' => $title, 'start_date' => $date, 'location' => 'Limete', 'video_url' => ''])->call('create')->assertHasNoFormErrors();
        $make('Gala', '2026-12-29');
        $make('Ancienne sortie', '2025-06-01');
        $make('Sans date', null);
        $this->get('/evenement/gala')->assertSee('Jour J-3')->assertSee('29 décembre 2026')->assertSee('Limete');
        $this->get('/evenement/ancienne-sortie')->assertSee('Déjà passé');
        $this->get('/evenements')->assertSeeInOrder(['Gala', 'Ancienne sortie'])->assertSee('Sans date');
        $this->assertNull(Event::firstWhere('slug', 'sans-date')->countdown());

        // Minuit à Kinshasa arrive une heure avant minuit UTC
        $this->travelTo('2026-12-28 23:30');
        $this->assertStringContainsString('aujourd', Event::firstWhere('slug', 'gala')->countdown());
    }

    public function test_a_past_conference_stays_visible_without_registration(): void
    {
        $this->conference->update(['_date' => now()->subDays(5)]);
        $this->get('/conferences')->assertSee('Déjà passé');
        $this->get('/conference/bbs')->assertSee('Déjà passé')->assertDontSee('inscription-conference');
        Livewire::test(InscriptionConference::class, ['slug' => 'bbs'])->assertRedirect(route('conference', 'bbs'));
    }

    public function test_long_enterprise_texts_are_saved_and_shown(): void
    {
        $this->admin();
        $long = trim(str_repeat('Une phrase longue. ', 100));
        Livewire::test(CreateEnterprise::class)->fillForm(['name' => 'TOPSAF', 'slogan' => 'Santé pour tous', 'about' => $long, 'mission' => $long, 'vision' => 'Notre horizon', 'description' => '<p>Présentation détaillée</p><script>alert(1)</script>', 'historique' => '<p>Depuis le début</p>'])->call('create')->assertHasNoFormErrors();
        Livewire::test(EditEnterprise::class, ['record' => Enterprise::first()->getKey()])->fillForm(['vision' => 'Horizon 2030'])->call('save')->assertHasNoFormErrors();
        $this->get('/apropos')->assertSee($long)->assertSee('Horizon 2030')->assertSee('Présentation détaillée')->assertSee('Santé pour tous')->assertDontSee('<script>alert(1)', false);
        $this->get('/historique')->assertSee('Depuis le début');
        $this->get('/')->assertSee('Horizon 2030')->assertSee('Santé pour tous');
    }

    public function test_general_contacts_are_separate_from_address_contacts(): void
    {
        $this->admin();
        Livewire::test(CreateContactInfo::class)->fillForm(['name' => 'Extension Goma', 'whatsapp' => '+243 811 111 111', 'is_general' => false])->call('create')->assertHasNoFormErrors();
        Livewire::test(CreateContactInfo::class)->fillForm(['name' => 'Direction', 'whatsapp' => '0999 873 169', 'is_general' => true])->call('create')->assertHasNoFormErrors();
        $this->get('/contact')->assertSeeInOrder(['Direction', '+243 999 873 169', 'Contacts par adresse', 'Extension Goma'])->assertSee('https://wa.me/243999873169', false)->assertSee('https://wa.me/243811111111', false);
        $this->assertStringStartsWith('https://wa.me/243999873169', WhatsApp::house());
        ContactInfo::query()->update(['is_active' => false]);
        $this->get('/contact')->assertOk()->assertDontSee('wa.me', false);
    }

    public function test_whatsapp_numbers_are_understood(): void
    {
        foreach (['+243 999 873 169', '00243999873169', '0999873169', '999 873 169', 'Contact : +243 999 873 169 / 081'] as $text) {
            $this->assertSame('243999873169', WhatsApp::digits($text), $text);
        }
        $this->assertNull(WhatsApp::digits('Avenue 12, n° 45'));
    }

    public function test_a_message_needs_whatsapp_or_email(): void
    {
        $form = ['name' => 'Awa', 'subject' => 'Produit', 'message' => 'Bonjour'];
        Livewire::test(Contact::class)->fill($form)->call('submitForm')->assertHasErrors(['whatsapp', 'email']);
        Livewire::test(Contact::class)->fill([...$form, 'whatsapp' => '0999873169'])->call('submitForm')->assertHasNoErrors();
        $this->assertSame('0999873169', ContactMessage::sole()->whatsapp);
        $this->assertSame(['equipe@example.test'], array_column($this->mails(), 'to'));
    }

    public function test_registration_works_without_email_or_formation_and_keeps_the_sponsor(): void
    {
        $person = ['prenom' => 'Awa', 'nom' => 'Mbala', 'sexe' => 'Féminin', 'telephone' => '0800000001', 'adresse' => 'Limete', 'nom_parrain' => 'Kasa', 'postnom_parrain' => 'Lelo', 'whatsapp_parrain' => '0999873169'];
        $this->get('/inscription-formation')->assertOk()->assertSee('Contact WhatsApp')->assertSee('Code parrain');
        Livewire::test(InscriptionFormation::class)->fill([...$person, 'code_parrain' => 'P7'])->call('submitForm')->assertHasNoErrors();
        $saved = FormationPerson::sole();
        $this->assertSame([null, null, 'P7', 'Kasa Lelo', '0999873169'], [$saved->email, $saved->formation_id, $saved->code_parrain, $saved->sponsor(), $saved->whatsapp_parrain]);
        $this->assertStringContainsString('Kasa Lelo', $this->mails()[0]['html']);

        Livewire::test(InscriptionFormation::class, ['slug' => 'motivation'])->fill([...$person, 'telephone' => '0800000002'])->call('submitForm')->assertHasNoErrors();
        $this->assertSame($this->formation->id, FormationPerson::latest('id')->first()->formation_id);
        Livewire::test(InscriptionConference::class, ['slug' => 'bbs'])->fill($person)->call('submitForm')->assertHasNoErrors();
        $this->assertSame('Kasa Lelo', ConferencePerson::sole()->sponsor());
    }

    public function test_excel_lists_open_and_never_run_formulas(): void
    {
        $this->get(route('filament.admin.export-excel', 'messages'))->assertRedirect();
        $this->admin();
        ContactMessage::create(['name' => '=1+1', 'whatsapp' => '+243999873169', 'subject' => 'Produit', 'message' => 'Bonjour']);
        foreach (array_keys(\App\Support\Exports::all()) as $type) {
            $file = $this->get(route('filament.admin.export-excel', $type))->assertOk()->baseResponse->getFile()->getPathname();
            if ($type !== 'messages') {
                continue;
            }
            $this->assertStringNotContainsString('<f>', file_get_contents('zip://'.$file.'#xl/worksheets/sheet1.xml'));
            $reader = new Reader;
            $reader->open($file);
            foreach ($reader->getSheetIterator() as $sheet) {
                $rows = array_map(fn ($row) => $row->toArray(), iterator_to_array($sheet->getRowIterator(), false));
            }
            $reader->close();
            $this->assertSame(['Nom', 'Contact WhatsApp'], array_slice($rows[0], 0, 2));
            $this->assertSame(['=1+1', '+243999873169'], array_slice($rows[1], 0, 2));
        }
    }

    public function test_real_statistics_count_visitors_once(): void
    {
        $this->get('/faq');
        $this->get('/faq');
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.9'])->get('/contact');
        $this->assertSame([3, 2], [\App\Support\Figures::total('visites'), \App\Support\Figures::total('visiteurs')]);
        $this->assertSame(['/faq' => 2, '/contact' => 1], \App\Support\Figures::topPages(30)->all());
        $this->admin();
        $this->get('/faq');
        $this->assertSame(3, \App\Support\Figures::total('visites'));
        $this->get('/admin/statistiques-du-site?periode=30')->assertOk()->assertSee('Pages les plus vues')->assertSee('/faq');
    }

    public function test_the_phone_preview_follows_the_form(): void
    {
        $this->admin();
        $event = Event::create(['title' => 'Gala', 'description' => "Ligne 1\nLigne 2"]);
        Livewire::test(EditEvent::class, ['record' => $event->getKey()])->fillForm(['title' => 'Grand gala', 'description' => '<p>Texte neuf</p><script>alert(1)</script>'])
            ->assertSee('Aperçu sur téléphone')->assertSee('Grand gala')->assertSee('Texte neuf')->assertDontSee('&lt;script&gt;alert(1)', false);
    }

    /** L'envoi sur GitHub met le code en ligne avant la migration : le site doit rester ouvert. */
    public function test_public_pages_work_before_the_migration(): void
    {
        ContactInfo::create(['phone' => '+243 999 873 169']);
        Address::create(['name' => 'Limete', 'city' => 'Kinshasa', 'address' => 'Avenue Test', 'is_active' => true]);
        $event = Event::create(['title' => 'Gala']);
        (require database_path('migrations/2026_12_27_100000_make_content_fields_optional_and_add_contacts.php'))->down();
        foreach (['/', '/apropos', '/historique', '/contact', '/nos-adresses', '/conferences', '/conference/bbs', '/evenements', '/evenement/'.$event->slug, '/formations', '/formation/motivation', '/inscription-formation', '/inscription-conference/bbs', '/produits'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
