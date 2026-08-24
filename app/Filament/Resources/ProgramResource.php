<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Models\Registration;
use App\Exports\RegistrationExport;
use Maatwebsite\Excel\Facades\Excel;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'UTC-ACADEMY';
    protected static ?string $navigationLabel = 'Formations';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations générales')
                ->icon('heroicon-o-information-circle')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) =>
                            $set('slug', Str::slug($state))
                        ),
                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->disabled(),
                    Forms\Components\TextInput::make('subtitle')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Classification')
                ->icon('heroicon-o-tag')
                ->schema([
                    Forms\Components\Select::make('category')
                        ->options([
                            'formation' => '📚 Formation principale',
                            'passerelle' => '🧒 Passerelle Numérique',
                            'camp' => '🏕️ Camp de vacances',
                        ])
                        ->required()
                        ->default('formation'),
                    Forms\Components\Select::make('level')
                        ->options([
                            'debutant' => 'Débutant',
                            'intermediaire' => 'Intermédiaire',
                            'avance' => 'Avancé',
                        ])
                        ->required(),
                    Forms\Components\Select::make('format')
                        ->options([
                            'presentiel' => 'Présentiel',
                            'hybride' => 'Hybride',
                            'en-ligne' => 'En ligne',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('age_range')
                        ->placeholder('Ex: 16+ ans'),
                    Forms\Components\TextInput::make('duration')
                        ->required()
                        ->placeholder('Ex: 6 mois'),
                    Forms\Components\TextInput::make('next_session')
                        ->placeholder('Ex: 15 Septembre 2026'),
                ])->columns(3),

            Forms\Components\Section::make('Tarification')
                ->icon('heroicon-o-currency-dollar')
                ->schema([
                    Forms\Components\TextInput::make('price')
                        ->required()
                        ->numeric()
                        ->prefix('FCFA')
                        ->default(0),
                    Forms\Components\TextInput::make('currency')
                        ->default('FCFA')
                        ->maxLength(10),
                ])->columns(2),

            Forms\Components\Section::make('Contenu pédagogique')
                ->icon('heroicon-o-list-bullet')
                ->schema([
                    Forms\Components\Repeater::make('modules')
                        ->schema([
                            Forms\Components\TextInput::make('item')->required()->label('Module'),
                        ])
                        ->addActionLabel('+ Ajouter un module')
                        ->columnSpanFull()
                        ->collapsible()
                        ->collapsed(),
                    Forms\Components\Repeater::make('outcomes')
                        ->schema([
                            Forms\Components\TextInput::make('item')->required()->label('Compétence'),
                        ])
                        ->addActionLabel('+ Ajouter une compétence')
                        ->columnSpanFull()
                        ->collapsible()
                        ->collapsed(),
                    Forms\Components\Repeater::make('benefits')
                        ->schema([
                            Forms\Components\TextInput::make('item')->required()->label('Avantage'),
                        ])
                        ->addActionLabel('+ Ajouter un avantage')
                        ->columnSpanFull()
                        ->collapsible()
                        ->collapsed(),
                ]),

            Forms\Components\Section::make('Visibilité')
                ->icon('heroicon-o-eye')
                ->schema([
                    Forms\Components\FileUpload::make('cover_image')
    ->label('Image de couverture')
    ->image()
    ->disk('public')
    ->directory('programs/covers')
    ->visibility('public')
    ->maxSize(2048) // 2 Mo max
    ->imageEditor()
    ->imageEditorMode(2)
    ->imageCropAspectRatio('16:9') // Ratio couverture standard
    ->imageResizeTargetWidth(1200)
    ->imageResizeTargetHeight(675)
    ->imageResizeMode('cover')
    ->enableDownload()
    ->downloadable()
    ->openable()
    ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Mettre en avant sur le site'),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif (visible sur le site)')
                        ->default(true),
                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0)
                        ->helperText('0 = premier'),
                ])->columns(2),
        ]);
    }

     public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image_url') // ✅ Utilise l'accessor
                    ->label('Image')
                    ->circular()
                    ->size(40)
                    ->defaultImageUrl(fn (Program $record) => $record->getImageUrl('cover_image', 'cover')),
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->limit(35),

                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'formation' => 'primary',
                        'passerelle' => 'success',
                        'camp' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'formation' => 'Formation',
                        'passerelle' => 'Passerelle',
                        'camp' => 'Camp',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('duration')
                    ->label('Durée')
                    ->sortable(),

                Tables\Columns\TextColumn::make('level')
                    ->label('Niveau')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'debutant' => 'success',
                        'intermediaire' => 'warning',
                        'avance' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'debutant' => 'Débutant',
                        'intermediaire' => 'Intermédiaire',
                        'avance' => 'Avancé',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('formatted_price')
                    ->label('Prix')
                    ->sortable('price'),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Vedette')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('registrations_count')
                    ->label('Inscriptions')
                    ->counts('registrations')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Catégorie')
                    ->options([
                        'formation' => 'Formation',
                        'passerelle' => 'Passerelle',
                        'camp' => 'Camp',
                    ]),
                Tables\Filters\SelectFilter::make('level')
                    ->label('Niveau')
                    ->options([
                        'debutant' => 'Débutant',
                        'intermediaire' => 'Intermédiaire',
                        'avance' => 'Avancé',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif'),
                Tables\Filters\TrashedFilter::make(),
            ])

            // ✅ ACTIONS DE LIGNE (une seule formation à la fois)
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('export_registrations')
                    ->label('Exporter inscriptions')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->tooltip('Exporter toutes les inscriptions de cette formation')
                    ->requiresConfirmation()
                    ->modalHeading('Exporter les inscriptions ?')
                    ->modalDescription('Toutes les inscriptions de cette formation seront exportées en Excel avec statistiques.')
                    ->action(function (Program $program) {
                        $query = Registration::where('program_id', $program->id);
                        $count = $query->count();

                        if ($count === 0) {
                            \Filament\Notifications\Notification::make()
                                ->title('Aucune inscription')
                                ->body('Cette formation n\'a pas encore d\'inscriptions.')
                                ->warning()
                                ->send();
                            return;
                        }

                        $filename = 'inscriptions-' . Str::slug($program->title) . '-' . now()->format('Y-m-d_H-i') . '.xlsx';

                        \Filament\Notifications\Notification::make()
                            ->title('Export réussi')
                            ->body("{$count} inscription(s) exportée(s) avec succès.")
                            ->success()
                            ->send();

                        return Excel::download(
                            new RegistrationExport($query, [], 'program'),
                            $filename
                        );
                    })
                    // Utilisation de registrations_count (déjà chargé par la colonne counts) pour la performance
                    ->visible(fn (Program $record): bool => ($record->registrations_count ?? $record->registrations()->count()) > 0),

                Tables\Actions\DeleteAction::make(), // ✅ C'est bien DeleteAction ici
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])

            // ✅ ACTIONS GROUPÉES (plusieurs formations à la fois)
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(), // ✅ C'est bien DeleteBulkAction ici
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order');
    }



    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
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
