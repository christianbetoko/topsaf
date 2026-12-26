<?php

namespace App\Support;

use App\Mail\SiteMail;
use App\Models\ContactMessage;
use App\Models\InscriptionConference;
use App\Models\InscriptionFormation;
use App\Models\NewletterSubscriber;
use App\Models\Newsletter;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Envois immédiats, sans file d'attente ni tâche cron.
 * Chaque action d'un visiteur donne un accusé au visiteur et un avis à l'équipe.
 */
class Emails
{
    /** Durée maximale d'un envoi de newsletter, en secondes ; le reste part avec « Reprendre l'envoi ». */
    private const BUDGET = 40;

    public static function send(string $to, SiteMail $mail): bool
    {
        try {
            Mail::to($to)->send($mail);

            return true;
        } catch (\Throwable $e) {
            Log::error('E-mail non envoyé ('.$mail->page.') : '.$e->getMessage());

            return false;
        }
    }

    /** Boîte de l'équipe : l'adresse d'envoi du site. */
    public static function inbox(): string
    {
        return config('mail.from.address');
    }

    public static function contact(ContactMessage $contact): void
    {
        $contact->email && self::send($contact->email, new SiteMail('contact-visitor', 'Nous avons bien reçu votre message', ['contact' => $contact], self::house()));
        self::send(self::inbox(), new SiteMail('contact-team', 'Nouveau message : '.$contact->subject, ['contact' => $contact], $contact->email ? new Address($contact->email, $contact->name) : self::house()));
    }

    /** @param  array<string, ?string>  $activity  Lignes à afficher sur la formation ou la conférence */
    public static function registration(InscriptionFormation|InscriptionConference $person, string $activityTitle, array $activity, string $url): void
    {
        $data = ['person' => $person, 'activityTitle' => $activityTitle, 'activity' => $activity, 'activityUrl' => $url];
        $person->email && self::send($person->email, new SiteMail('registration-visitor', 'Votre inscription est enregistrée', $data, self::house()));
        self::send(self::inbox(), new SiteMail('registration-team', 'Nouvelle inscription : '.$activityTitle, $data, $person->email ? new Address($person->email, trim($person->prenom.' '.$person->nom)) : self::house()));
    }

    public static function welcome(NewletterSubscriber $subscriber): void
    {
        self::send($subscriber->email, new SiteMail('newsletter-welcome', 'Bienvenue parmi nos abonnés', [], self::house(), $subscriber->leaveUrl()));
        self::send(self::inbox(), new SiteMail('newsletter-team', 'Nouvel abonné à la newsletter', ['subscriber' => $subscriber], new Address($subscriber->email)));
    }

    /** Sans abonné : essai envoyé à l'auteur. */
    public static function letter(Newsletter $letter, ?NewletterSubscriber $subscriber = null): SiteMail
    {
        return new SiteMail('newsletter-letter', $letter->subject, ['letter' => $letter], self::house(), $subscriber?->leaveUrl());
    }

    /**
     * Un abonné après l'autre, chaque envoi noté : reprendre n'écrit jamais deux fois à la même personne.
     *
     * @return array{sent: int, failed: int, left: int}
     */
    public static function deliver(Newsletter $letter): array
    {
        $lock = Cache::lock('newsletter-'.$letter->id, 180);
        if (! $lock->get()) {
            return ['sent' => 0, 'failed' => 0, 'left' => $letter->remaining()->count()];
        }

        $sent = $failed = $inARow = 0;
        try {
            ignore_user_abort(true);
            $until = microtime(true) + self::BUDGET;
            foreach ($letter->remaining()->orderBy('id')->get() as $subscriber) {
                // Trois refus de suite : le serveur d'e-mail est en panne, inutile d'insister
                if ($inARow >= 3 || microtime(true) > $until) {
                    break;
                }
                if (! self::send($subscriber->email, self::letter($letter, $subscriber))) {
                    $failed++;
                    $inARow++;

                    continue;
                }
                $inARow = 0;
                $sent++;
                DB::table('newsletter_deliveries')->insert(['newsletter_id' => $letter->id, 'subscriber_id' => $subscriber->id, 'sent_at' => now()]);
                $letter->sent_at || $letter->update(['sent_at' => now()]);
            }
        } finally {
            $lock->release();
        }

        return ['sent' => $sent, 'failed' => $failed, 'left' => $letter->remaining()->count()];
    }

    private static function house(): Address
    {
        return new Address(self::inbox(), 'Top Santé Fukang');
    }
}
