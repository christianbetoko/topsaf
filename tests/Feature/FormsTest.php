<?php

namespace Tests\Feature;

use App\Livewire\Components\Footer;
use App\Livewire\Contact;
use App\Livewire\Desinscription;
use App\Livewire\InscriptionConference;
use App\Livewire\InscriptionFormation;
use App\Models\ContactMessage;
use App\Models\InscriptionConference as ConferencePerson;
use App\Models\InscriptionFormation as FormationPerson;
use App\Models\NewletterSubscriber;
use App\Models\Newsletter;
use App\Support\Emails;
use Livewire\Livewire;
use Tests\SiteTestCase;

class FormsTest extends SiteTestCase
{
    private const PERSON = ['prenom' => 'Awa', 'nom' => 'Mbala', 'sexe' => 'Féminin', 'telephone' => '+243 800 000 000', 'email' => 'awa@example.test', 'adresse' => '1, avenue Test'];

    private function contact(array $with = [])
    {
        return Livewire::test(Contact::class)->fill([...['name' => 'Awa', 'email' => 'awa@example.test', 'subject' => 'Produit', 'message' => 'Bonjour à tous'], ...$with])->call('submitForm');
    }

    public function test_contact_saves_and_sends_two_mails(): void
    {
        $this->contact()->assertHasNoErrors()->assertSet('message', '');

        $this->assertSame(1, ContactMessage::count());
        [$visitor, $team] = $this->mails();
        $this->assertSame(['awa@example.test', 'equipe@example.test'], [$visitor['to'], $visitor['reply']]);
        $this->assertSame(['equipe@example.test', 'awa@example.test'], [$team['to'], $team['reply']]);
        $this->assertStringContainsString('Bonjour à tous', $team['html']);
        $this->assertStringContainsString('Bonjour à tous', $team['text']);
    }

    public function test_contact_rejects_invalid_data(): void
    {
        $this->contact(['name' => '', 'email' => 'pas-un-email', 'message' => str_repeat('a', 5001)])->assertHasErrors(['name', 'email', 'message']);
        $this->assertSame(0, ContactMessage::count());
        $this->assertSame([], $this->mails());
    }

    public function test_html_in_a_message_is_escaped(): void
    {
        $this->contact(['name' => '<b>Awa</b>', 'message' => '<script>alert(1)</script>']);
        foreach ($this->mails() as $mail) {
            $this->assertStringNotContainsString('<script>alert', $mail['html']);
            $this->assertStringNotContainsString('<b>Awa', $mail['html']);
        }
    }

    public function test_line_breaks_cannot_add_mail_headers(): void
    {
        $this->contact(['subject' => "Produit\r\nBcc: autre@example.test", 'name' => "Awa\r\nBcc: autre@example.test"]);
        foreach ($this->mails() as $mail) {
            $this->assertStringNotContainsString("\n", $mail['subject']);
            $this->assertContains($mail['to'], ['awa@example.test', 'equipe@example.test']);
        }
    }

    public function test_a_robot_leaves_no_trace(): void
    {
        $this->contact(['website' => 'http://spam.test']);
        Livewire::test(Footer::class)->fill(['email' => 'robot@example.test', 'website' => 'x'])->call('subscribe');
        Livewire::test(InscriptionFormation::class, ['slug' => 'motivation'])->fill([...self::PERSON, 'website' => 'x'])->call('submitForm');

        $this->assertSame([0, 0, 0], [ContactMessage::count(), NewletterSubscriber::count(), FormationPerson::count()]);
        $this->assertSame([], $this->mails());
    }

    public function test_repeated_messages_are_limited(): void
    {
        foreach (range(1, 5) as $try) {
            $this->contact();
        }
        $this->assertSame(3, ContactMessage::count());
    }

    public function test_registrations_are_saved_and_not_duplicated(): void
    {
        foreach ([[InscriptionFormation::class, 'motivation', FormationPerson::class], [InscriptionConference::class, 'bbs', ConferencePerson::class]] as [$form, $slug, $model]) {
            Livewire::test($form, ['slug' => $slug])->fill(self::PERSON)->call('submitForm')->assertHasNoErrors();
            $this->assertSame(1, $model::count());
            Livewire::test($form, ['slug' => $slug])->fill(self::PERSON)->call('submitForm')->assertHasErrors(['email', 'telephone']);
            $this->assertSame(1, $model::count());
        }
        $this->assertCount(4, $this->mails());
    }

    public function test_registration_rejects_an_unknown_answer(): void
    {
        Livewire::test(InscriptionFormation::class, ['slug' => 'motivation'])->fill([...self::PERSON, 'sexe' => 'Autre', 'date_naissance' => now()->addYear()->toDateString()])->call('submitForm')->assertHasErrors(['sexe', 'date_naissance']);
    }

    public function test_newsletter_subscribe_receive_and_leave(): void
    {
        Livewire::test(Footer::class)->set('email', 'awa@example.test')->call('subscribe')->assertHasNoErrors();
        $subscriber = NewletterSubscriber::sole();
        $this->assertCount(2, $this->mails());

        $letter = Newsletter::create(['subject' => 'Nos dates', 'body' => '<p>Rendez-vous</p>']);
        $this->assertSame(1, Emails::deliver($letter)['sent']);
        $this->assertSame(0, Emails::deliver($letter)['sent'], 'Un abonné ne reçoit jamais deux fois la même lettre');

        $this->get('/newsletter/desinscription/'.$subscriber->id)->assertForbidden();
        $this->get($subscriber->leaveUrl())->assertOk();
        $this->assertSame(1, NewletterSubscriber::count(), 'Ouvrir le lien ne suffit pas à désinscrire');
        Livewire::test(Desinscription::class, ['subscriber' => $subscriber->id])->call('leave');
        $this->assertSame(0, NewletterSubscriber::count());
    }

    public function test_an_english_visitor_gets_english_mail_and_the_team_french(): void
    {
        app()->setLocale('en');
        $this->contact();
        [$visitor, $team] = $this->mails();
        $this->assertStringContainsString('We have received your message', $visitor['subject'].$visitor['html']);
        $this->assertStringContainsString('Hello Awa', $visitor['text']);
        $this->assertStringContainsString('Nouveau message', $team['subject']);
    }
}
