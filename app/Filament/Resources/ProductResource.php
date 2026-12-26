<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Filament\Support\Fields;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $pluralModelLabel = 'Produits';

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Catalogue';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'Produit';

    public static function form(Form $form): Form
    {
        return $form->columns(3)->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make('Le produit')->icon('heroicon-o-shopping-bag')->description('Tous les champs sont facultatifs : le site n’affiche que ceux que vous remplissez.')->columns(2)->schema([
                    Fields::title(Product::untitled(), 'name', 'Nom du produit'),
                    Forms\Components\Select::make('category_product_id')->label('Catégorie')->relationship('category', 'name')->searchable()->preload(),
                    Fields::rich('description', 'Description', 'product'),
                ]),
                Forms\Components\Section::make('Prix et stock')->icon('heroicon-o-currency-dollar')->columns(3)->schema([
                    Forms\Components\TextInput::make('price')->label('Prix')->numeric()->minValue(0)->live(onBlur: true),
                    Forms\Components\Select::make('devise')->label('Devise')->options(['USD' => 'USD', 'CDF' => 'CDF'])->default('USD')->live(),
                    Forms\Components\TextInput::make('stock')->label('Quantité en stock')->integer()->minValue(0)->helperText('Vide : rien n’est affiché. 0 : « Rupture de stock ».'),
                ]),
                Forms\Components\Section::make('Photos')->icon('heroicon-o-photo')->schema([
                    Forms\Components\FileUpload::make('images')->label('Photos')->multiple()->image()->reorderable()->appendFiles()->panelLayout('grid')->directory('products')->live(),
                ]),
                Forms\Components\Section::make('Réglages')->icon('heroicon-o-cog-6-tooth')->columns(2)->schema([
                    Forms\Components\Toggle::make('is_active')->label('Visible sur le site')->default(true)->inline(false),
                    Fields::slug(),
                ]),
            ]),
            Fields::previewColumn('product'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('images')
                    ->circular()
                    ->stacked()
                    ->limit(2),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                // Affichage de la catégorie dans la table
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Catégorie')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Prix')
                    ->formatStateUsing(fn ($record) => $record->priceLabel())
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Visible'),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([
                // Filtre par catégorie
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Filtrer par catégorie'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
