<?php

namespace App\Filament\Resources\AlbumResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use app\Models\Media;

class MediaRelationManager extends RelationManager
{
    protected static string $relationship = 'media';
    protected static ?string $recordTitleAttribute = 'file_name';
    protected static ?string $modelLabel = 'Média';
    protected static ?string $pluralModelLabel = 'Médias';

    public function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\FileUpload::make('file_path')
            ->label('Fichier (Photo ou Vidéo)')
            ->disk('public')
            ->visibility('public')
            ->directory('albums/media')
            ->maxSize(10240) // 10 Mo max
            ->acceptedFileTypes(['image/*', 'video/mp4', 'video/quicktime'])
            ->required()
            ->columnSpanFull(),

        Forms\Components\TextInput::make('alt_text')
            ->label('Texte alternatif (SEO)')
            ->maxLength(255)
            ->helperText('Important pour l\'accessibilité et le référencement'),

        Forms\Components\Textarea::make('caption')
            ->label('Légende')
            ->rows(2),

        Forms\Components\TextInput::make('sort_order')
            ->label('Ordre d\'affichage')
            ->numeric()
            ->default(0),

        // Champs techniques remplis automatiquement par le modèle
        Forms\Components\TextInput::make('file_name')
            ->label('Nom du fichier')
            ->disabled()
            ->dehydrated(false),

        Forms\Components\TextInput::make('mime_type')
            ->label('Type MIME')
            ->disabled()
            ->dehydrated(false),
    ]);
}

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('file_name')
            ->columns([
                Tables\Columns\ImageColumn::make('file_path_url') // ✅ Utilise l'accessor
                    ->label('Aperçu')
                    ->circular()
                    ->size(60)
                    ->defaultImageUrl(fn (Media $record) => $record->getImageUrl('file_path', 'media')),

                Tables\Columns\TextColumn::make('file_name')
                    ->label('Nom')
                    ->limit(25),

                Tables\Columns\TextColumn::make('file_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'image' ? 'success' : 'warning')
                    ->formatStateUsing(fn (string $state): string => $state === 'image' ? '📷 Image' : '🎥 Vidéo'),

                Tables\Columns\TextColumn::make('formatted_size')
                    ->label('Taille'),

                Tables\Columns\TextColumn::make('alt_text')
                    ->label('Texte alt')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('file_type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Vidéo',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Ajouter un média')
                    ->icon('heroicon-o-plus'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Supprimer ce média ?')
                    ->modalDescription('Le fichier sera définitivement supprimé du serveur.'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order');
    }
}
