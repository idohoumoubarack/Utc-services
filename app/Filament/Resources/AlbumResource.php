<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlbumResource\Pages;
use App\Models\Album;
use App\Models\Media;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Filament\Resources\AlbumResource\RelationManagers\MediaRelationManager;


class AlbumResource extends Resource
{
    protected static ?string $model = Album::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'UTC-ACADEMY';
    protected static ?string $navigationLabel = 'Galerie';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations générales')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Titre')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) =>
                            $set('slug', Str::slug($state))
                        ),

                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    Forms\Components\Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),

                    Forms\Components\Select::make('category')
                        ->label('Catégorie')
                        ->options([
                            'evenement' => 'Événement',
                            'formation' => 'Formation',
                            'camp' => 'Camp',
                            'projet' => 'Projet étudiants',
                            'autre' => 'Autre',
                        ])
                        ->required()
                        ->default('evenement'),

                    Forms\Components\Select::make('program_id')
                        ->label('Formation associée')
                        ->relationship('program', 'title')
                        ->searchable()
                        ->preload()
                        ->nullable(),
                ])->columns(2),

            Forms\Components\Section::make('Détails de l\'événement')
                ->schema([
                    Forms\Components\DatePicker::make('event_date')
                        ->label('Date de l\'événement')
                        ->native(false),

                    Forms\Components\TextInput::make('location')
                        ->label('Lieu')
                        ->maxLength(255)
                        ->placeholder('Ex: UTC-SERVICES HQ, Parakou'),
                ])->columns(2),

            Forms\Components\Section::make('Médias')
                ->description('Téléchargez plusieurs photos/vidéos en une seule fois')
                ->schema([
                   Forms\Components\FileUpload::make('cover_image')
    ->label('Image de couverture')
    ->image()
    ->disk('public')
    ->directory('albums/covers')
    ->visibility('public')
    ->maxSize(2048)
    ->imageEditor()
    ->imageEditorMode(2)
    ->imageCropAspectRatio('16:9')
    ->imageResizeTargetWidth(1200)
    ->imageResizeTargetHeight(675)
    ->imageResizeMode('cover')
    ->enableDownload()
    ->downloadable()
    ->openable()
    ->columnSpanFull(),

                    Forms\Components\FileUpload::make('media_upload')
                        ->label('Photos & Vidéos de l\'album')
                        ->multiple()
                        ->disk('public')
                        ->visibility('public')
                        ->directory('albums/media')
                        ->maxSize(10240) // 10 Mo par fichier
                        ->acceptedFileTypes(['image/*', 'video/mp4', 'video/quicktime'])
                        ->maxFiles(50)
                        ->panelLayout('grid')
                        ->columnSpanFull()
                        ->hint('Max 50 fichiers, 10 Mo chacun')
                        ->afterStateUpdated(function ($state, $record, Forms\Set $set) {
                            if (!$record || !$state) return;

                            foreach ($state as $file) {
                                $path = $file->store('albums/media', 'public');

                                Media::create([
                                    'album_id' => $record->id,
                                    'file_name' => $file->getClientOriginalName(),
                                    'file_path' => $path,
                                    'file_type' => str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image',
                                    'mime_type' => $file->getMimeType(),
                                    'file_size' => $file->getSize(),
                                ]);
                            }

                            $set('media_upload', []);
                        })
                        ->dehydrated(false),
                ]),

            Forms\Components\Section::make('Visibilité')
                ->schema([
                    Forms\Components\Toggle::make('is_published')
                        ->label('Publié')
                        ->default(true)
                        ->helperText('Visible sur le site public'),

                    Forms\Components\Toggle::make('is_featured')
                        ->label('Mettre en avant')
                        ->helperText('Apparaîtra dans la section "À la une"'),

                    Forms\Components\TextInput::make('sort_order')
                        ->label('Ordre')
                        ->numeric()
                        ->default(0),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
               Tables\Columns\ImageColumn::make('cover_image_url') // ✅ Utilise l'accessor
                    ->label('Couverture')
                    ->circular()
                    ->size(50)
                    ->defaultImageUrl(fn (Album $record) => $record->getImageUrl('cover_image', 'cover')),

                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'evenement' => 'primary',
                        'formation' => 'info',
                        'camp' => 'success',
                        'projet' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'evenement' => 'Événement',
                        'formation' => 'Formation',
                        'camp' => 'Camp',
                        'projet' => 'Projet',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('media_count')
                    ->label('Médias')
                    ->counts('media')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('event_date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('program.title')
                    ->label('Formation')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_published')
                    ->label('Publié')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Vedette')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('views_count')
                    ->label('Vues')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Catégorie')
                    ->options([
                        'evenement' => 'Événement',
                        'formation' => 'Formation',
                        'camp' => 'Camp',
                        'projet' => 'Projet',
                        'autre' => 'Autre',
                    ]),
                Tables\Filters\SelectFilter::make('program_id')
                    ->label('Formation')
                    ->relationship('program', 'title'),
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Publié'),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('En vedette'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('manage_media')
                    ->label('Gérer médias')
                    ->icon('heroicon-o-photo')
                    ->color('info')
                    ->url(fn (Album $record): string => route('filament.admin.resources.media.index', [
                        'tableFilters[album_id][value]' => $record->id,
                    ])),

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
    return [
        MediaRelationManager::class,
    ];
}

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAlbums::route('/'),
            'create' => Pages\CreateAlbum::route('/create'),
            'view' => Pages\ViewAlbum::route('/{record}'),
            'edit' => Pages\EditAlbum::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeFill(array $data): array
{
    if (!empty($data['cover_image']) && !str_starts_with($data['cover_image'], 'http')) {
        $data['cover_image'] = asset('storage/' . ltrim($data['cover_image'], '/'));
    }

    return $data;
}
}
