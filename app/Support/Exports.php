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

/** Listes téléchargeables en PDF. Une liste datée peut être limitée à une période. */
class Exports
{
    /** @return array<string, array{title: string, dated: bool, wide: bool, query: Builder, columns: array<string, \Closure>}> */
    public static function all(): array
    {
        $person = [
            'Nom' => fn ($row) => trim($row->prenom.' '.$row->nom.' '.$row->postnom),
            'Sexe' => fn ($row) => $row->sexe,
            'Téléphone' => fn ($row) => $row->telephone,
            'E-mail' => fn ($row) => $row->email,
            'Adresse' => fn ($row) => $row->adresse,
        ];
        $received = ['Reçu le' => fn ($row) => $row->created_at?->format('d/m/Y')];

        return [
            'messages' => ['title' => 'Messages de contact', 'dated' => true, 'wide' => false, 'query' => ContactMessage::latest(), 'columns' => []],
            'inscriptions-formations' => ['title' => 'Inscriptions aux formations', 'dated' => true, 'wide' => true, 'query' => InscriptionFormation::with('formation')->latest(), 'columns' => [...$person,
                'Naissance' => fn ($row) => $row->date_naissance ? date('d/m/Y', strtotime($row->date_naissance)) : '',
                'Formation' => fn ($row) => $row->formation?->title, ...$received]],
            'inscriptions-conferences' => ['title' => 'Inscriptions aux conférences', 'dated' => true, 'wide' => true, 'query' => InscriptionConference::with('conference')->latest(), 'columns' => [...$person,
                'Parrain' => fn ($row) => $row->code_parrain,
                'Conférence' => fn ($row) => $row->conference?->title, ...$received]],
            'abonnes' => ['title' => 'Abonnés à la newsletter', 'dated' => true, 'wide' => false, 'query' => NewletterSubscriber::latest(), 'columns' => ['E-mail' => fn ($row) => $row->email, 'Inscrit le' => fn ($row) => $row->created_at?->format('d/m/Y')]],
            'produits' => ['title' => 'Produits', 'dated' => false, 'wide' => false, 'query' => Product::with('category')->orderBy('name'), 'columns' => [
                'Produit' => fn ($row) => $row->name, 'Catégorie' => fn ($row) => $row->category?->name, 'Prix' => fn ($row) => $row->priceLabel(), 'Stock' => fn ($row) => $row->stock, 'En ligne' => fn ($row) => $row->is_active ? 'Oui' : 'Non']],
            'adresses' => ['title' => 'Adresses', 'dated' => false, 'wide' => true, 'query' => Address::orderBy('city')->orderBy('name'), 'columns' => [
                'Ville' => fn ($row) => $row->cityName(), 'Lieu' => fn ($row) => $row->name, 'Adresse' => fn ($row) => $row->address, 'En ligne' => fn ($row) => $row->is_active ? 'Oui' : 'Non']],
        ];
    }

    /** Bouton « Télécharger en PDF » d'une liste de l'administration. */
    public static function button(string $type): Action
    {
        $action = Action::make('pdf-'.$type)->label('Télécharger en PDF')->icon('heroicon-o-document-arrow-down')->color('gray');
        if (! self::all()[$type]['dated']) {
            return $action->url(route('filament.admin.export', $type));
        }

        return $action->modalHeading('Télécharger : '.self::all()[$type]['title'])
            ->modalDescription('Laissez les dates vides pour tout télécharger.')
            ->modalSubmitActionLabel('Télécharger')->modalWidth('md')
            ->form([DatePicker::make('du')->label('Du'), DatePicker::make('au')->label('Au')->afterOrEqual('du')])
            ->action(fn (array $data, $livewire) => $livewire->redirect(route('filament.admin.export', ['type' => $type, ...array_filter($data)])));
    }
}
