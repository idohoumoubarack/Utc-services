<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'UTC-ACADEMY';
    protected static ?string $navigationLabel = 'Témoignages';
    protected static ?int $navigationSort = 7;
    protected static ?string $recordTitleAttribute = 'author_name';

    public static function getNavigationBadge(): ?string
    {
        $pending = static::getModel()::where('is_verified', false)->where('is_active', true)->count();
        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Auteur du témoignage')
                ->schema([
                    Forms\Components\FileUpload::make('photo')
                        ->label('Photo de l\'auteur')
                        ->image()
                        ->disk('public')
                        ->directory('testimonials')
                        ->visibility('public')
                        ->maxSize(1024)
                        ->circleCropper()
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('author_name')
                        ->label('Nom complet')
                        ->required()
                        ->maxLength(150)
                        ->placeholder('Ex: Marie Dossou'),

                    Forms\Components\TextInput::make('author_role')
                        ->label('Rôle / Statut')
                        ->required()
                        ->maxLength(100)
                        ->placeholder('Ex: Parent d\'élève, Étudiant Promo 2023, DRH'),

                    Forms\Components\TextInput::make('author_company')
                        ->label('Entreprise / Établissement')
                        ->maxLength(150)
                        ->placeholder('Ex: Lycée Béhanzin, Orange Bénin'),

                    Forms\Components\TextInput::make('author_email')
                        ->label('Email de contact')
                        ->email()
                        ->maxLength(255)
                        ->helperText('Pour suivi interne uniquement, non affiché publiquement'),
                ])->columns(2),

            Forms\Components\Section::make('Contenu du témoignage')
                ->schema([
                    Forms\Components\Textarea::make('message')
                        ->label('Message')
                        ->required()
                        ->rows(5)
                        ->maxLength(800)
                        ->helperText('Maximum 800 caractères. Soyez authentique et concret.')
                        ->columnSpanFull(),

                    Forms\Components\Rating::make('rating')
                        ->label('Note')
                        ->required()
                        ->default(5)
                        ->helperText('Note de satisfaction sur 5 étoiles'),

                    Forms\Components\Select::make('source')
                        ->label('Source du témoignage')
                        ->options([
                            'website' => 'Site web',
                            'google' => 'Google',
                            'facebook' => 'Facebook',
                            'email' => 'Email',
                            'event' => 'Événement',
                            'autre' => 'Autre',
                        ])
                        ->default('website')
                        ->required(),

                    Forms\Components\DatePicker::make('testimonial_date')
                        ->label('Date du témoignage')
                        ->default(now())
                        ->native(false),

                    Forms\Components\Select::make('program_id')
                        ->label('Formation concernée')
                        ->relationship('program', 'title')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->helperText('Optionnel : liez ce témoignage à une formation spécifique'),
                ])->columns(2),

            Forms\Components\Section::make('Statut & Visibilité')
                ->schema([
                    Forms\Components\Toggle::make('is_verified')
                        ->label('Vérifié par l\'équipe')
                        ->default(false)
                        ->helperText('Cochez après avoir vérifié l\'authenticité du témoignage'),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')
                        ->default(true)
                        ->helperText('Visible sur le site public'),

                    Forms\Components\Toggle::make('is_featured')
                        ->label('Mettre en avant')
                        ->helperText('Apparaîtra dans le carrousel principal'),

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
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Photo')
                    ->circular()
                    ->size(45)
                    ->disk('public')
                    ->defaultImageUrl(fn (Testimonial $record) => $record->photo_url),

                Tables\Columns\TextColumn::make('author_name')
                    ->label('Auteur')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('author_role')
                    ->label('Rôle')
                    ->searchable()
                    ->limit(25),

                Tables\Columns\TextColumn::make('rating')
                    ->label('Note')
                    ->sortable()
                    ->formatStateUsing(fn (int $state): string => str_repeat('★', $state) . str_repeat('☆', 5 - $state))
                    ->color(fn (int $state): string => match (true) {
                        $state >= 4 => 'success',
                        $state >= 3 => 'warning',
                        default => 'danger',
                    }),

                Tables\Columns\TextColumn::make('message')
                    ->label('Aperçu')
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('source')
                    ->label('Source')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'google' => 'danger',
                        'facebook' => 'info',
                        'website' => 'primary',
                        'event' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (Testimonial $record): string => $record->source_label),

                Tables\Columns\IconColumn::make('is_verified')
                    ->label('Vérifié')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Vedette')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('testimonial_date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('source')
                    ->label('Source')
                    ->options([
                        'website' => 'Site web',
                        'google' => 'Google',
                        'facebook' => 'Facebook',
                        'email' => 'Email',
                        'event' => 'Événement',
                        'autre' => 'Autre',
                    ]),
                Tables\Filters\SelectFilter::make('rating')
                    ->label('Note minimum')
                    ->options([
                        5 => '5 étoiles',
                        4 => '4 étoiles et +',
                        3 => '3 étoiles et +',
                    ])
                    ->query(function ($query, $state) {
                        return $query->where('rating', '>=', $state);
                    }),
                Tables\Filters\SelectFilter::make('program_id')
                    ->label('Formation')
                    ->relationship('program', 'title'),
                Tables\Filters\TernaryFilter::make('is_verified')
                    ->label('Vérifié'),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('En vedette'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),

                // Action rapide : Vérifier
                Tables\Actions\Action::make('verify')
                    ->label('Vérifier')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Vérifier ce témoignage ?')
                    ->modalDescription('Le témoignage sera marqué comme authentique.')
                    ->visible(fn (Testimonial $record): bool => !$record->is_verified)
                    ->action(function (Testimonial $record) {
                        $record->update(['is_verified' => true]);
                        \Filament\Notifications\Notification::make()
                            ->title('Témoignage vérifié')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('verify_selected')
                        ->label('Vérifier la sélection')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function (\Illuminate\Database\Eloquent\Collection $records) {
                            $records->each->update(['is_verified' => true]);
                            \Filament\Notifications\Notification::make()
                                ->title($records->count() . ' témoignage(s) vérifié(s)')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'view' => Pages\ViewTestimonial::route('/{record}'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['author_name', 'author_role', 'author_company', 'message'];
    }
}
