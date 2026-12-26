<?php

namespace App\Support;

use App\Models\Address;
use App\Models\ContactMessage;
use App\Models\InscriptionConference;
use App\Models\InscriptionFormation;
use App\Models\NewletterSubscriber;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;

/** Listes téléchargeables en Excel et en PDF. Une liste datée peut être limitée à une période. */
class Exports
{
    /** @return array<string, array{title: string, dated: bool, wide: bool, query: Builder, columns: array<string, \Closure>}> */
    public static function all(): array
    {
        $person = [
            'Nom' => fn ($row) => trim($row->prenom.' '.$row->nom.' '.$row->postnom),
            'Sexe' => fn ($row) => $row->sexe,
            'Contact WhatsApp' => fn ($row) => $row->telephone,
            'E-mail' => fn ($row) => $row->email,
            'Adresse' => fn ($row) => $row->adresse,
        ];
        $sponsor = [
            'Parrain' => fn ($row) => $row->sponsor(),
            'Code parrain' => fn ($row) => $row->code_parrain,
            'WhatsApp du parrain' => fn ($row) => $row->whatsapp_parrain,
        ];
        $received = ['Reçu le' => fn ($row) => $row->created_at?->format('d/m/Y')];

        return [
            'messages' => ['title' => 'Messages de contact', 'dated' => true, 'wide' => false, 'query' => ContactMessage::latest(), 'columns' => [
                'Nom' => fn ($row) => $row->name, 'Contact WhatsApp' => fn ($row) => $row->whatsapp, 'E-mail' => fn ($row) => $row->email, 'Objet' => fn ($row) => $row->subject,
                'Message' => fn ($row) => $row->message, 'Reçu le' => fn ($row) => $row->created_at?->format('d/m/Y H:i')]],
            'inscriptions-formations' => ['title' => 'Inscriptions aux formations', 'dated' => true, 'wide' => true, 'query' => InscriptionFormation::with('formation')->latest(), 'columns' => [...$person,
                'Naissance' => fn ($row) => $row->date_naissance ? date('d/m/Y', strtotime($row->date_naissance)) : '',
                'Formation' => fn ($row) => $row->formation?->title ?? 'Non précisée', ...$sponsor, ...$received]],
            'inscriptions-conferences' => ['title' => 'Inscriptions aux conférences', 'dated' => true, 'wide' => true, 'query' => InscriptionConference::with('conference')->latest(), 'columns' => [...$person,
                'Conférence' => fn ($row) => $row->conference?->title, ...$sponsor, ...$received]],
            'abonnes' => ['title' => 'Abonnés à la newsletter', 'dated' => true, 'wide' => false, 'query' => NewletterSubscriber::latest(), 'columns' => ['E-mail' => fn ($row) => $row->email, 'Inscrit le' => fn ($row) => $row->created_at?->format('d/m/Y')]],
            'produits' => ['title' => 'Produits', 'dated' => false, 'wide' => false, 'query' => Product::with('category')->orderBy('name'), 'columns' => [
                'Produit' => fn ($row) => $row->name, 'Catégorie' => fn ($row) => $row->category?->name, 'Prix' => fn ($row) => filled($row->price) ? $row->priceLabel() : '', 'Stock' => fn ($row) => $row->stock, 'En ligne' => fn ($row) => $row->is_active ? 'Oui' : 'Non']],
            'adresses' => ['title' => 'Adresses', 'dated' => false, 'wide' => true, 'query' => Address::orderBy('city')->orderBy('name'), 'columns' => [
                'Ville' => fn ($row) => $row->cityName(), 'Lieu' => fn ($row) => $row->name, 'Adresse' => fn ($row) => $row->address, 'Personne à contacter' => fn ($row) => $row->contact_name, 'WhatsApp' => fn ($row) => WhatsApp::pretty($row->whatsappNumber()), 'En ligne' => fn ($row) => $row->is_active ? 'Oui' : 'Non']],
        ];
    }

    /** Lignes d'une liste, limitées à la période demandée. @return array{0: Collection, 1: string} */
    public static function rows(array $export, Request $request): array
    {
        $dates = $export['dated'] ? Validator::make($request->only('du', 'au'), ['du' => 'nullable|date_format:Y-m-d', 'au' => 'nullable|date_format:Y-m-d'])->valid() : [];
        $rows = $export['query']
            ->when($dates['du'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($dates['au'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
            ->get();
        $period = collect(['du' => $dates['du'] ?? null, 'au' => $dates['au'] ?? null])->filter()->map(fn ($date, $word) => $word.' '.date('d/m/Y', strtotime($date)))->implode(' ');

        return [$rows, $period];
    }

    /** Boutons « Excel » et « PDF » d'une liste de l'administration. @return Action[] */
    public static function buttons(string $type): array
    {
        return [self::button($type, 'excel'), self::button($type, 'pdf')];
    }

    private static function button(string $type, string $format): Action
    {
        $route = $format === 'excel' ? 'filament.admin.export-excel' : 'filament.admin.export';
        $action = Action::make($format.'-'.$type)->label($format === 'excel' ? 'Télécharger en Excel' : 'Télécharger en PDF')
            ->icon($format === 'excel' ? 'heroicon-o-table-cells' : 'heroicon-o-document-arrow-down')->color($format === 'excel' ? 'success' : 'gray');
        if (! self::all()[$type]['dated']) {
            return $action->url(route($route, $type));
        }

        return $action->modalHeading('Télécharger : '.self::all()[$type]['title'])
            ->modalDescription('Laissez les dates vides pour tout télécharger.')
            ->modalSubmitActionLabel('Télécharger')->modalWidth('md')
            ->form([DatePicker::make('du')->label('Du'), DatePicker::make('au')->label('Au')->afterOrEqual('du')])
            ->action(fn (array $data, $livewire) => $livewire->redirect(route($route, ['type' => $type, ...array_filter($data)])));
    }
}
