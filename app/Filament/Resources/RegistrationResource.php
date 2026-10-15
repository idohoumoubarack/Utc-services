<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegistrationResource\Pages;
use App\Models\Registration;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use App\Mail\RegistrationAcceptedMail;
use App\Mail\RegistrationRejectedMail;
use Illuminate\Support\Facades\Mail;
use App\Exports\RegistrationExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Builder;
use App\Exports\RegistrationExportWithStats;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;


class RegistrationResource extends Resource
{
    protected static ?string $model = Registration::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'UTC-ACADEMY';
    protected static ?string $navigationLabel = 'Inscriptions';
    protected static ?int $navigationSort = 2;

       public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations du Candidat')
                ->icon('heroicon-o-user')
                ->schema([
                    Forms\Components\Select::make('applicant_type')
                        ->options([
                            'self' => 'Candidat (pour lui-même)',
                            'parent' => 'Parent (pour son enfant)',
                        ])
                        ->required()
                        ->default('self')
                        ->live() // Permet d'afficher/masquer les champs enfant dynamiquement
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('first_name')
                        ->label('Prénom')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('last_name')
                        ->label('Nom')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('phone')
                        ->label('Téléphone')
                        ->required()
                        ->maxLength(20),
                ])->columns(2),

            Forms\Components\Section::make('Informations de l\'Enfant')
                ->icon('heroicon-o-user-group')
                ->visible(fn (Forms\Get $get): bool => $get('applicant_type') === 'parent')
                ->schema([
                    Forms\Components\TextInput::make('child_first_name')
                        ->label('Prénom de l\'enfant'),
                    Forms\Components\TextInput::make('child_last_name')
                        ->label('Nom de l\'enfant'),
                    Forms\Components\DatePicker::make('child_birth_date')
                        ->label('Date de naissance')
                        ->maxDate(now()),
                    Forms\Components\Select::make('child_gender')
                        ->label('Genre')
                        ->options([
                            'garcon' => 'Garçon',
                            'fille' => 'Fille',
                            'autre' => 'Autre',
                        ]),
                    Forms\Components\TextInput::make('child_school_level')
                        ->label('Niveau scolaire'),
                    Forms\Components\Select::make('parent_relationship')
                        ->label('Relation avec l\'enfant')
                        ->options([
                            'pere' => 'Père',
                            'mere' => 'Mère',
                            'tuteur' => 'Tuteur légal',
                            'autre' => 'Autre',
                        ]),
                ])->columns(2),

            Forms\Components\Section::make('Programme & Détails')
                ->icon('heroicon-o-academic-cap')
                ->schema([
                    Forms\Components\Select::make('program_id')
                        ->label('Formation choisie')
                        ->relationship('program', 'title')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('experience_level')
                        ->label('Niveau d\'expérience')
                        ->options([
                            'debutant' => 'Débutant',
                            'intermediaire' => 'Intermédiaire',
                            'avance' => 'Avancé',
                        ])
                        ->default('debutant')
                        ->required(),

                    Forms\Components\TextInput::make('preferred_schedule')
                        ->label('Horaire préféré'),

                    Forms\Components\Textarea::make('motivation')
                        ->label('Motivation')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Traitement Administratif')
                ->icon('heroicon-o-check-badge')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options([
                            'pending' => '⏳ En attente',
                            'reviewing' => '🔍 En examen',
                            'accepted' => '✅ Acceptée',
                            'rejected' => '❌ Refusée',
                            'waitlisted' => '📋 Liste d\'attente',
                        ])
                        ->required()
                        ->default('pending'),

                    Forms\Components\Textarea::make('admin_notes')
                        ->label('Notes internes')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Référence')
                ->schema([
                    Infolists\Components\TextEntry::make('reference')
                        ->badge()
                        ->color('primary'),
                    Infolists\Components\TextEntry::make('status')
                        ->label('Statut')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'pending' => 'gray',
                            'reviewing' => 'info',
                            'accepted' => 'success',
                            'rejected' => 'danger',
                            'waitlisted' => 'warning',
                            default => 'gray',
                        })
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            'pending' => 'En attente',
                            'reviewing' => 'En examen',
                            'accepted' => 'Acceptée',
                            'rejected' => 'Refusée',
                            'waitlisted' => 'Liste d\'attente',
                            default => $state,
                        }),
                    Infolists\Components\TextEntry::make('created_at')
                        ->label('Date de candidature')
                        ->dateTime('d/m/Y à H:i'),
                ])->columns(3),

            Infolists\Components\Section::make('Candidat')
                ->icon('heroicon-o-user')
                ->schema([
                    Infolists\Components\TextEntry::make('full_name')->label('Nom complet'),
                    Infolists\Components\TextEntry::make('email')->copyable(),
                    Infolists\Components\TextEntry::make('phone')->copyable(),
                    Infolists\Components\TextEntry::make('applicant_type')
                        ->label('Type')
                        ->formatStateUsing(fn (string $state): string => $state === 'parent' ? 'Parent' : 'Candidat'),
                ])->columns(2),

            Infolists\Components\Section::make('Enfant')
                ->icon('heroicon-o-user-group')
                ->visible(fn (Registration $record): bool => $record->applicant_type === 'parent')
                ->schema([
                    Infolists\Components\TextEntry::make('child_full_name')->label('Nom'),
                    Infolists\Components\TextEntry::make('child_age')->label('Âge')->suffix(' ans'),
                    Infolists\Components\TextEntry::make('child_school_level')->label('Niveau scolaire'),
                    Infolists\Components\TextEntry::make('parent_relationship')
                        ->label('Relation')
                        ->formatStateUsing(fn (?string $state): string => match ($state) {
                            'pere' => 'Père', 'mere' => 'Mère', 'tuteur' => 'Tuteur', 'autre' => 'Autre',
                            default => '—',
                        }),
                ])->columns(2),

            Infolists\Components\Section::make('Programme')
                ->icon('heroicon-o-academic-cap')
                ->schema([
                    Infolists\Components\TextEntry::make('program.title')->label('Formation'),
                    Infolists\Components\TextEntry::make('program.category_label')->label('Type'),
                    Infolists\Components\TextEntry::make('experience_level')
                        ->label('Niveau')
                        ->formatStateUsing(fn (string $state): string => match ($state) {
                            'debutant' => 'Débutant', 'intermediaire' => 'Intermédiaire', 'avance' => 'Avancé',
                            default => $state,
                        }),
                    Infolists\Components\TextEntry::make('preferred_schedule')->label('Horaire préféré'),
                ])->columns(2),

            Infolists\Components\Section::make('Motivation & Santé')
                ->icon('heroicon-o-chat-bubble-left')
                ->schema([
                    Infolists\Components\TextEntry::make('motivation')->label('Motivation')->columnSpanFull(),
                    Infolists\Components\TextEntry::make('allergies')->label('Allergies'),
                    Infolists\Components\TextEntry::make('medical_notes')->label('Notes médicales'),
                    Infolists\Components\TextEntry::make('how_did_you_hear')->label('Source'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
              ->headerActions([
    // Export complet avec statistiques
    Tables\Actions\Action::make('export_full')
        ->label('Export complet')
        ->icon('heroicon-o-document-arrow-down')
        ->color('primary')
        ->tooltip('Exporte toutes les inscriptions avec statistiques')
        ->action(function () {
            $filename = 'inscriptions-utc-academy-complet-' . now()->format('Y-m-d_H-i') . '.xlsx';

            return Excel::download(
                new RegistrationExportWithStats(),
                $filename
            );
        }),

    // Export filtré (respecte les filtres actifs)
    Tables\Actions\Action::make('export_filtered')
        ->label('Export filtré')
        ->icon('heroicon-o-funnel')
        ->color('success')
        ->tooltip('Exporte uniquement les inscriptions correspondant aux filtres actifs')
        ->action(function (Tables\Table $table) {
            // Récupère la query avec les filtres appliqués
            $query = $table->getQuery();

            $filename = 'inscriptions-utc-academy-filtre-' . now()->format('Y-m-d_H-i') . '.xlsx';

            return Excel::download(
                new RegistrationExport($query, [], 'filtered'),
                $filename
            );
        })
        ->visible(fn () => request()->has('tableFilter')), // Visible seulement si des filtres sont actifs
])

            ->filters([
    // Filtre par période (NOUVEAU)
    Tables\Filters\Filter::make('created_at')
        ->label('Période')
        ->form([
            Forms\Components\DatePicker::make('from')
                ->label('Du')
                ->native(false),
            Forms\Components\DatePicker::make('until')
                ->label('Au')
                ->native(false),
        ])
        ->query(function (Builder $query, array $data): Builder {
            return $query
                ->when(
                    $data['from'],
                    fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                )
                ->when(
                    $data['until'],
                    fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                );
        })
        ->indicateUsing(function (array $data): array {
            $indicators = [];

            if ($data['from'] ?? null) {
                $indicators['from'] = 'Du ' . \Carbon\Carbon::parse($data['from'])->format('d/m/Y');
            }

            if ($data['until'] ?? null) {
                $indicators['until'] = 'Au ' . \Carbon\Carbon::parse($data['until'])->format('d/m/Y');
            }

            return $indicators;
        }),

    // Presets rapides (NOUVEAU)
    Tables\Filters\SelectFilter::make('period')
        ->label('Période rapide')
        ->options([
            'today' => "Aujourd'hui",
            'week' => 'Cette semaine',
            'month' => 'Ce mois',
            'quarter' => 'Ce trimestre',
            'year' => 'Cette année',
        ])
        ->query(function (Builder $query, string $state): Builder {
            return match ($state) {
                'today' => $query->whereDate('created_at', today()),
                'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
                'month' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
                'quarter' => $query->whereBetween('created_at', [now()->startOfQuarter(), now()->endOfQuarter()]),
                'year' => $query->whereYear('created_at', now()->year),
                default => $query,
            };
        }),

    // Filtres existants
    Tables\Filters\SelectFilter::make('status')
        ->label('Statut')
        ->options([
            'pending' => 'En attente',
            'reviewing' => 'En examen',
            'accepted' => 'Acceptée',
            'rejected' => 'Refusée',
            'waitlisted' => 'Liste d\'attente',
        ]),

    Tables\Filters\SelectFilter::make('program_id')
        ->label('Formation')
        ->relationship('program', 'title'),

    Tables\Filters\SelectFilter::make('applicant_type')
        ->label('Type')
        ->options([
            'self' => 'Candidat',
            'parent' => 'Parent',
        ]),
])
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->label('Réf.')
                    ->searchable()
                    ->copyable()
                    ->limit(12),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Candidat')
                    ->searchable(['first_name', 'last_name'])
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('program.title')
                    ->label('Formation')
                    ->limit(25),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'gray' => 'pending',
                        'info' => 'reviewing',
                        'success' => 'accepted',
                        'danger' => 'rejected',
                        'warning' => 'waitlisted',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'reviewing' => 'En examen',
                        'accepted' => 'Acceptée',
                        'rejected' => 'Refusée',
                        'waitlisted' => 'Liste d\'attente',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('applicant_type')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state): string => $state === 'parent' ? '👨‍👩‍👧 Parent' : '🧑 Candidat'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'reviewing' => 'En examen',
                        'accepted' => 'Acceptée',
                        'rejected' => 'Refusée',
                        'waitlisted' => 'Liste d\'attente',
                    ]),
                Tables\Filters\SelectFilter::make('program_id')
                    ->label('Formation')
                    ->relationship('program', 'title'),
                Tables\Filters\SelectFilter::make('applicant_type')
                    ->options([
                        'parent' => 'Parent',
                        'self' => 'Candidat',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                // Dans la méthode table(), remplacez les actions :

Tables\Actions\Action::make('accept')
    ->label('Accepter')
    ->icon('heroicon-o-check-circle')
    ->color('success')
    ->requiresConfirmation()
    ->modalHeading('Accepter cette inscription ?')
    ->modalDescription('Le candidat recevra un email de confirmation.')
    ->visible(fn (Registration $record): bool => $record->status !== 'accepted')
    ->action(function (Registration $record) {
        $record->update([
            'status' => 'accepted',
            'processed_at' => now(),
            'processed_by' => Auth::id(),
        ]);

        // Envoi de l'email
        try {
            Mail::to($record->email)->send(new RegistrationAcceptedMail($record));
        } catch (\Exception $e) {
            report($e);
        }

        Notification::make()
            ->title('Inscription acceptée')
            ->body('Un email de confirmation a été envoyé à ' . $record->email)
            ->success()
            ->send();
    }),

Tables\Actions\Action::make('reject')
    ->label('Refuser')
    ->icon('heroicon-o-x-circle')
    ->color('danger')
    ->requiresConfirmation()
    ->modalHeading('Refuser cette inscription ?')
    ->modalDescription('Le candidat recevra un email de notification.')
    ->form([
        Forms\Components\Textarea::make('admin_notes')
            ->label('Commentaire (optionnel)')
            ->placeholder('Expliquez la raison du refus au candidat...')
            ->rows(3),
    ])
    ->visible(fn (Registration $record): bool => $record->status !== 'rejected')
    ->action(function (Registration $record, array $data) {
        $record->update([
            'status' => 'rejected',
            'processed_at' => now(),
            'processed_by' => Auth::id(),
            'admin_notes' => $data['admin_notes'] ?? $record->admin_notes,
        ]);

        // Envoi de l'email
        try {
            Mail::to($record->email)->send(new RegistrationRejectedMail($record));
        } catch (\Exception $e) {
            report($e);
        }

        Notification::make()
            ->title('Inscription refusée')
            ->body('Un email de notification a été envoyé à ' . $record->email)
            ->danger()
            ->send();
    }),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('export_selected')
                        ->label('Exporter la sélection')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->color('warning')
                        ->tooltip('Exporte uniquement les inscriptions sélectionnées')
                        ->requiresConfirmation()
                        ->modalHeading('Exporter la sélection ?')
                        ->modalDescription('Seules les inscriptions cochées seront exportées.')
                        ->action(function (Collection $records) {
                            $selectedIds = $records->pluck('id');

                            if ($selectedIds->isEmpty()) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Aucune inscription sélectionnée')
                                    ->body('Veuillez cocher au moins une inscription dans le tableau.')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            $query = Registration::whereIn('id', $selectedIds);

                            $filename = 'inscriptions-utc-academy-selection-' . now()->format('Y-m-d_H-i') . '.xlsx';

                            return Excel::download(
                                new RegistrationExport($query, [], 'selected'),
                                $filename
                            );
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRegistrations::route('/'),
            'view' => Pages\ViewRegistration::route('/{record}'),
            'edit' => Pages\EditRegistration::route('/{record}/edit'),
        ];
    }
}