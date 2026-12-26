<?php

namespace Tests;

use App\Models\Conference;
use App\Models\Formation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/** Base en mémoire et e-mails interceptés : un test ne touche ni aux vraies données ni aux vraies boîtes. */
abstract class SiteTestCase extends TestCase
{
    protected Formation $formation;

    protected Conference $conference;

    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'mail.default' => 'array', 'mail.from.address' => 'equipe@example.test']);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');
        $this->artisan('migrate', ['--force' => true]);

        $this->formation = Formation::forceCreate(['title' => 'Motivation', 'slug' => 'motivation', 'code' => 'M1', 'location' => 'Kinshasa', 'instructor' => 'Équipe', 'duration' => '2 jours', 'price' => '10', 'start_date' => '2027-02-01', 'end_date' => '2027-02-02', 'image' => 'x.jpg', 'video_url' => '', 'description' => '<p>Programme</p>', 'is_active' => true]);
        $this->conference = Conference::forceCreate(['title' => 'BBS', 'slug' => 'bbs', 'image' => 'x.jpg', 'video_url' => '', 'location' => 'Goma', 'price' => '10', '_date' => '2027-03-01', 'description' => '<p>Rencontre</p>', 'is_active' => true]);
    }

    /** @return array<int, array{to: string, subject: string, html: string, text: string, reply: ?string}> */
    protected function mails(): array
    {
        return Mail::getSymfonyTransport()->messages()->map(function ($sent) {
            $mail = $sent->getOriginalMessage();

            return ['to' => $mail->getTo()[0]->getAddress(), 'subject' => $mail->getSubject(), 'html' => (string) $mail->getHtmlBody(), 'text' => (string) $mail->getTextBody(), 'reply' => ($mail->getReplyTo()[0] ?? null)?->getAddress()];
        })->values()->all();
    }
}
