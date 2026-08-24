<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MediaResource\Pages;
use App\Models\Media;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'UTC-ACADEMY';
    protected static ?string $navigationLabel = 'Médias';
    protected static ?int $navigationSort = 4;
  /*   protected static ?bool $shouldRegisterNavigation = false; // Masqué du menu principal */

    public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\Section::make('Fichier')
            ->schema([
                Forms\Components\FileUpload::make('file_path')
                    ->label('Fichier (Photo ou Vidéo)')
                    ->disk('public')
                    ->visibility('public')
                    ->directory('albums/media')
                    ->maxSize(10240)
                    ->acceptedFileTypes(['image/*', 'video/mp4', 'video/quicktime'])
                    ->required()
                    ->columnSpanFull(),
            ]),

        Forms\Components\Section::make('Informations')
            ->schema([
                Forms\Components\Select::make('album_id')
                    ->label('Album associé')
                    ->relationship('album', 'title')
                    ->required()
                    ->searchable()
                    ->preload(),

                Forms\Components\TextInput::make('alt_text')
                    ->label('Texte alternatif (SEO)')
                    ->maxLength(255),

                Forms\Components\Textarea::make('caption')
                    ->label('Légende')
                    ->rows(2),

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
                 Tables\Columns\ImageColumn::make('file_path_url') // ✅ Utilise l'accessor
                    ->label('Aperçu')
                    ->circular()
                    ->size(60)
                    ->defaultImageUrl(fn (Media $record) => $record->getImageUrl('file_path', 'media')),
                Tables\Columns\TextColumn::make('file_name')
                    ->label('Nom')
                    ->searchable()
                    ->limit(25),

                Tables\Columns\TextColumn::make('album.title')
                    ->label('Album')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('file_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'image' => 'success',
                        'video' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'image' => '📷 Image',
                        'video' => '🎥 Vidéo',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('formatted_size')
                    ->label('Taille')
                    ->sortable('file_size'),

                Tables\Columns\TextColumn::make('alt_text')
                    ->label('Texte alt')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limit(20),

                Tables\Columns\TextColumn::make('views_count')
                    ->label('Vues')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ajouté le')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('album_id')
                    ->label('Album')
                    ->relationship('album', 'title'),
                Tables\Filters\SelectFilter::make('file_type')
                    ->label('Type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Vidéo',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Supprimer ce média ?')
                    ->modalDescription('Le fichier sera définitivement supprimé du serveur.'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->modalHeading('Supprimer les médias sélectionnés ?')
                        ->modalDescription('Tous les fichiers seront définitivement supprimés.'),
                ]),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMedia::route('/'),
            'create' => Pages\CreateMedia::route('/create'),
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }
}
