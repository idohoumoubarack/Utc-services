<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MentorResource\Pages;
use App\Models\Mentor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MentorResource extends Resource
{
    protected static ?string $model = Mentor::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'UTC-ACADEMY';
    protected static ?string $navigationLabel = 'Mentors';
    protected static ?int $navigationSort = 5;
    protected static ?string $recordTitleAttribute = 'first_name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations personnelles')
                ->schema([
                    Forms\Components\FileUpload::make('photo')
    ->label('Photo professionnelle')
    ->image()
    ->disk('public')
    ->directory('mentors')
    ->visibility('public')
    ->maxSize(1024) // ⬅️ RÉDUIT à 1 Mo (au lieu de 2 Mo)
    ->imageEditor()
    ->imageEditorMode(2) // ⬅️ Mode léger (au lieu du mode complet)
    ->imageCropAspectRatio('1:1') // ⬅️ Ratio fixe pour éviter les calculs
    ->imageResizeTargetWidth(512) // ⬅️ Redimensionne automatiquement à 512px
    ->imageResizeTargetHeight(512)
    ->imageResizeMode('cover')
    ->enableDownload() // ⬅️ Permet de télécharger pour debug
    ->downloadable()
    ->openable() // ⬅️ Ouvre l'image dans un nouvel onglet
    ->getUploadedFileNameForStorageUsing(function ($file): string {
        return 'mentor-' . uniqid() . '.' . $file->getClientOriginalExtension();
    })
    ->columnSpanFull(),

                    Forms\Components\TextInput::make('first_name')
                        ->label('Prénom')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('last_name')
                        ->label('Nom')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('phone')
                        ->label('Téléphone')
                        ->maxLength(20),
                ])->columns(2),

            Forms\Components\Section::make('Profil professionnel')
                ->schema([
                    Forms\Components\TextInput::make('role')
                        ->label('Poste actuel')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Ex: CTO, Lead Developer, UX Designer'),

                    Forms\Components\TextInput::make('company')
                        ->label('Entreprise')
                        ->maxLength(255)
                        ->placeholder('Ex: Google, Freelance, Startup XYZ'),

                    Forms\Components\TextInput::make('years_experience')
                        ->label('Années d\'expérience')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(50)
                        ->default(0),

                    Forms\Components\Select::make('category')
                        ->label('Catégorie d\'expertise')
                        ->options([
                            'tech' => 'Tech & Développement',
                            'business' => 'Business & Stratégie',
                            'design' => 'Design & UX/UI',
                            'marketing' => 'Marketing & Growth',
                            'legal' => 'Juridique',
                            'finance' => 'Finance',
                            'autre' => 'Autre',
                        ])
                        ->required()
                        ->default('tech'),

                    Forms\Components\Textarea::make('bio')
                        ->label('Biographie')
                        ->required()
                        ->rows(4)
                        ->maxLength(1000)
                        ->helperText('Maximum 1000 caractères')
                        ->columnSpanFull(),

                    Forms\Components\TagsInput::make('expertise')
                        ->label('Compétences clés')
                        ->placeholder('Ajouter une compétence')
                        ->helperText('Ex: React, Node.js, AWS, Business Model, UX Research')
                        ->columnSpanFull(),

                    Forms\Components\Select::make('program_id')
                        ->label('Formation associée')
                        ->relationship('program', 'title')
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->helperText('Optionnel : le mentor intervient dans cette formation')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Réseaux sociaux & Liens')
                ->schema([
                    Forms\Components\TextInput::make('linkedin')
                        ->label('LinkedIn')
                        ->url()
                        ->prefix('https://linkedin.com/in/')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('github')
                        ->label('GitHub')
                        ->url()
                        ->prefix('https://github.com/')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('twitter')
                        ->label('Twitter / X')
                        ->url()
                        ->prefix('https://twitter.com/')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('website')
                        ->label('Site web')
                        ->url()
                        ->maxLength(255),
                ])->columns(2),

            Forms\Components\Section::make('Visibilité')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')
                        ->default(true)
                        ->helperText('Visible sur le site public'),

                    Forms\Components\Toggle::make('is_featured')
                        ->label('Mettre en avant')
                        ->helperText('Apparaîtra dans la section "Mentors à la une"'),

                    Forms\Components\TextInput::make('sort_order')
                        ->label('Ordre d\'affichage')
                        ->numeric()
                        ->default(0)
                        ->helperText('Plus le chiffre est bas, plus le mentor apparaît en haut'),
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
                    ->defaultImageUrl(fn (Mentor $record) => $record->getImageUrl('photo', 'avatar')),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nom complet')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('role')
                    ->label('Poste')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('company')
                    ->label('Entreprise')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tech' => 'info',
                        'business' => 'primary',
                        'design' => 'success',
                        'marketing' => 'warning',
                        'legal' => 'danger',
                        'finance' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'tech' => 'Tech',
                        'business' => 'Business',
                        'design' => 'Design',
                        'marketing' => 'Marketing',
                        'legal' => 'Juridique',
                        'finance' => 'Finance',
                        'autre' => 'Autre',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('years_experience')
                    ->label('Expérience')
                    ->suffix(' ans')
                    ->sortable(),

                Tables\Columns\TextColumn::make('expertise_list')
                    ->label('Expertise')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('social_links_count')
                    ->label('Liens sociaux')
                    ->badge()
                    ->color('info')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Vedette')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('program.title')
                    ->label('Formation')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Catégorie')
                    ->options([
                        'tech' => 'Tech',
                        'business' => 'Business',
                        'design' => 'Design',
                        'marketing' => 'Marketing',
                        'legal' => 'Juridique',
                        'finance' => 'Finance',
                        'autre' => 'Autre',
                    ]),
                Tables\Filters\SelectFilter::make('program_id')
                    ->label('Formation')
                    ->relationship('program', 'title'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif'),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('En vedette'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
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
            'index' => Pages\ListMentors::route('/'),
            'create' => Pages\CreateMentor::route('/create'),
            'view' => Pages\ViewMentor::route('/{record}'),
            'edit' => Pages\EditMentor::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['first_name', 'last_name', 'email', 'role', 'company'];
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
