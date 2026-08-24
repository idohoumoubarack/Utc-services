<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuccessStoryResource\Pages;
use App\Models\SuccessStory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SuccessStoryResource extends Resource
{
    protected static ?string $model = SuccessStory::class;
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationGroup = 'UTC-ACADEMY';
    protected static ?string $navigationLabel = 'Réussites & Parcours';
    protected static ?int $navigationSort = 6;
    protected static ?string $recordTitleAttribute = 'first_name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Identité du lauréat')
                ->schema([
                    Forms\Components\FileUpload::make('photo')
                        ->label('Photo')
                        ->image()
                        ->disk('public')
                        ->directory('success_stories')
                        ->visibility('public')
                        ->maxSize(1024)
                        ->circleCropper()
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('first_name')
                        ->label('Prénom')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('last_name')
                        ->label('Nom')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('promo_year')
                        ->label('Année de promotion')
                        ->required()
                        ->placeholder('Ex: 2023')
                        ->maxLength(20),
                ])->columns(2),

            Forms\Components\Section::make('Situation actuelle')
                ->schema([
                    Forms\Components\TextInput::make('program_completed')
                        ->label('Formation suivie à l\'UTC')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('current_role')
                        ->label('Poste actuel')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Ex: Développeur Fullstack'),

                    Forms\Components\TextInput::make('current_company')
                        ->label('Entreprise actuelle')
                        ->maxLength(255)
                        ->placeholder('Ex: Freelance, MTN, Startup XYZ'),

                    Forms\Components\TextInput::make('linkedin')
                        ->label('Profil LinkedIn')
                        ->url()
                        ->prefix('https://linkedin.com/in/')
                        ->maxLength(255),
                ])->columns(2),

            Forms\Components\Section::make('Le Parcours')
                ->schema([
                    Forms\Components\Textarea::make('story')
                        ->label('Récit du parcours')
                        ->required()
                        ->rows(6)
                        ->maxLength(2000)
                        ->helperText('Racontez comment la formation a changé leur trajectoire (max 2000 caractères).')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Visibilité')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')
                        ->default(true),

                    Forms\Components\Toggle::make('is_featured')
                        ->label('Mettre en avant')
                        ->helperText('Apparaîtra en priorité sur la page d\'accueil'),

                    Forms\Components\TextInput::make('sort_order')
                        ->label('Ordre d\'affichage')
                        ->numeric()
                        ->default(0),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo_url') // ✅ Utilise l'accessor
                    ->label('Photo')
                    ->circular()
                    ->size(50)
                    ->defaultImageUrl(fn (SuccessStory $record) => $record->getImageUrl('photo', 'avatar')),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nom complet')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('promo_year')
                    ->label('Promo')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('current_role')
                    ->label('Poste actuel')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('current_company')
                    ->label('Entreprise')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Vedette')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Actif'),
                Tables\Filters\TernaryFilter::make('is_featured')->label('En vedette'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuccessStories::route('/'),
            'create' => Pages\CreateSuccessStory::route('/create'),
            'edit' => Pages\EditSuccessStory::route('/{record}/edit'),
        ];
    }

     public static function mutateFormDataBeforeFill(array $data): array
{
    // Force l'URL complète pour éviter les problèmes de résolution
    if (!empty($data['photo']) && !str_starts_with($data['photo'], 'http')) {
        $data['photo'] = asset('storage/' . ltrim($data['photo'], '/'));
    }

    return $data;
}
}
