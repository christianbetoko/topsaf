<?php

namespace App\Filament\Support;

use App\Support\PageContent;
use App\Support\PhonePreview;
use App\Support\WhatsApp;
use Closure;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\HtmlString;

/** Champs communs aux formulaires de contenu : tout est facultatif, avec modèle de texte et aperçu téléphone. */
class Fields
{
    /** Modèles de texte proposés dans les descriptions. */
    private const TEMPLATES = [
        'article' => '<p>L’essentiel en une ou deux phrases : qui, quoi, où et quand.</p><h3>Ce qui s’est passé</h3><p>Racontez les faits dans l’ordre.</p><h3>À retenir</h3><ul><li>Premier point</li><li>Deuxième point</li></ul><h3>Et ensuite ?</h3><p>La prochaine étape ou la personne à contacter.</p>',
        'event' => '<h3>En bref</h3><p>Présentez la rencontre en deux ou trois phrases.</p><h3>Au programme</h3><ul><li>Accueil des participants</li><li>Interventions</li><li>Remise des prix</li></ul><h3>Infos pratiques</h3><p>Accès, tenue, personne à contacter.</p>',
        'conference' => '<h3>En bref</h3><p>Le thème de la conférence et son objectif.</p><h3>Au programme</h3><ul><li>Accueil</li><li>Intervenants</li><li>Questions et échanges</li></ul><h3>Pour qui ?</h3><p>Les personnes concernées.</p>',
        'formation' => '<h3>Objectif</h3><p>Ce que les participants sauront faire à la fin.</p><h3>Programme</h3><ul><li>Premier thème</li><li>Deuxième thème</li><li>Mise en pratique</li></ul><h3>Pour qui ?</h3><p>Niveau demandé et matériel à apporter.</p>',
        'product' => '<h3>Présentation</h3><p>À quoi sert ce produit, en une ou deux phrases.</p><h3>Composition</h3><ul><li>Ingrédient principal</li></ul><h3>Mode d’emploi</h3><p>Dose et moment de la prise.</p><h3>Précautions</h3><p>Demandez l’avis d’un soignant en cas de grossesse, de maladie ou de traitement.</p>',
    ];

    public static function title(string $default, string $name = 'title', string $label = 'Titre'): TextInput
    {
        return TextInput::make($name)->label($label)->maxLength(255)->live(onBlur: true)->helperText('Facultatif. Laissé vide, le site affiche « '.$default.' ».');
    }

    /** Adresse de la page : créée par le site si le champ reste vide. */
    public static function slug(): TextInput
    {
        return TextInput::make('slug')->label('Adresse de la page (URL)')->maxLength(170)->placeholder('Créée automatiquement')
            ->helperText('Facultatif. Laissez vide : le site la crée d’après le titre.')->dehydrateStateUsing(fn (?string $state) => trim((string) $state));
    }

    /** Un lien collé sans « https:// » est accepté et complété. */
    public static function web(string $name, string $label, string $example = 'https://www.youtube.com/watch?v=…'): TextInput
    {
        $complete = fn (?string $state) => blank($state) ? null : (preg_match('~^(https?:)?/~i', trim($state)) ? trim($state) : 'https://'.trim($state));

        return TextInput::make($name)->label($label)->placeholder($example)->maxLength(255)->helperText('Facultatif.')
            ->dehydrateStateUsing($complete)
            ->rule(fn (): Closure => function (string $attribute, $value, Closure $fail) use ($complete) {
                if (filled($value) && ! str_starts_with($complete($value), '/') && ! filter_var($complete($value), FILTER_VALIDATE_URL)) {
                    $fail('Ce lien n’est pas valide. Copiez l’adresse complète de la page.');
                }
            });
    }

    public static function whatsapp(string $name = 'whatsapp', string $label = 'Contact WhatsApp'): TextInput
    {
        return TextInput::make($name)->label($label)->tel()->placeholder('+243 …')->maxLength(30)
            ->rule(fn (): Closure => function (string $attribute, $value, Closure $fail) {
                if (filled($value) && ! WhatsApp::digits($value)) {
                    $fail('Indiquez un numéro complet, par exemple +243 999 873 169.');
                }
            });
    }

    /** Texte mis en forme, à hauteur limitée : le contenu défile dans son cadre. */
    public static function rich(string $name, string $label, ?string $template = null): RichEditor
    {
        $editor = RichEditor::make($name)->label($label)->columnSpanFull()->maxLength(60000)
            ->toolbarButtons(['bold', 'italic', 'underline', 'h2', 'h3', 'bulletList', 'orderedList', 'blockquote', 'link', 'undo', 'redo'])
            ->extraInputAttributes(['style' => 'min-height: 12rem; max-height: 26rem; overflow-y: auto;'])
            ->live(debounce: 900)
            // Les anciens textes simples gardent leurs retours à la ligne
            ->formatStateUsing(fn (?string $state) => blank($state) ? null : PageContent::markup($state));

        return $template ? $editor->hintAction(
            Action::make('modele')->label('Insérer un modèle')->icon('heroicon-m-sparkles')
                ->action(fn (Set $set, ?string $state) => $set($name, (blank(strip_tags((string) $state)) ? '' : $state).self::TEMPLATES[$template]))
        ) : $editor;
    }

    /** Dates et lieu d'un événement ou d'une conférence. */
    public static function schedule(string $start): Section
    {
        return Section::make('Date et lieu')->icon('heroicon-o-calendar-days')
            ->description('Facultatif. Le site affiche « Jour J-3 », « En cours » ou « Déjà passé » selon la date. Une date passée est acceptée.')
            ->columns(2)->schema([
                DatePicker::make($start)->label('Date')->live(onBlur: true),
                DatePicker::make('end_date')->label('Date de fin')->live(onBlur: true)->helperText('Seulement si l’activité dure plusieurs jours.')
                    ->rule(fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get, $start) {
                        if (filled($value) && filled($get($start)) && strtotime($value) < strtotime($get($start))) {
                            $fail('La date de fin doit suivre la date de début.');
                        }
                    }),
                TimePicker::make('start_time')->label('Heure de début')->seconds(false)->live(onBlur: true),
                TextInput::make('location')->label('Lieu')->placeholder('Ex : Échangeur de Limete, Kinshasa')->maxLength(255)->live(onBlur: true),
            ]);
    }

    /** Colonne de droite : l'aperçu reste à l'écran pendant qu'on descend dans le formulaire. */
    public static function previewColumn(string $type): Group
    {
        return Group::make()->columnSpan(['lg' => 1])->extraAttributes(['style' => 'position: sticky; top: 5rem;'])->schema([self::preview($type)]);
    }

    /** Écran de téléphone mis à jour pendant la saisie, avant même d'enregistrer. */
    private static function preview(string $type): Section
    {
        return Section::make('Aperçu sur téléphone')->icon('heroicon-o-device-phone-mobile')
            ->description('Se met à jour pendant la saisie. Faites défiler l’écran.')
            ->schema([
                Placeholder::make('apercu')->hiddenLabel()->content(fn (Get $get): HtmlString => PhonePreview::draw($type, $get)),
            ]);
    }
}
