<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IncubationApplicationResource\Pages;
use App\Mail\ApplicationStatusChangedMail;
use App\Models\IncubationApplication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;

class IncubationApplicationResource extends Resource
{
    protected static ?string $model = IncubationApplication::class;

    protected static ?string $navigationIcon = 'heroicon-o-rocket-launch';

    protected static ?string $navigationGroup = 'UTC-SHINE';

    protected static ?string $navigationLabel = 'Candidatures';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('👤 Informations du fondateur')
                ->schema([
                    Forms\Components\TextInput::make('founder_name')->required(),
                    Forms\Components\TextInput::make('founder_email')->email()->required(),
                    Forms\Components\TextInput::make('founder_phone')->tel()->required(),
                    Forms\Components\Select::make('status')
                        ->options([
                            'student' => 'Étudiant',
                            'graduate' => 'Jeune diplômé',
                            'professional' => 'Professionnel',
                            'other' => 'Autre',
                        ])->required(),
                    Forms\Components\Select::make('team_size')
                        ->options([
                            'solo' => 'Solo',
                            '2-3' => '2-3 personnes',
                            '4+' => '4+ personnes',
                        ])->required(),
                ])->columns(2),

            Forms\Components\Section::make('💡 Projet')
                ->schema([
                    Forms\Components\TextInput::make('project_name')->required()->columnSpanFull(),
                    Forms\Components\Select::make('sector')
                        ->options([
                            'fintech' => 'FinTech / Mobile Money',
                            'edtech' => 'EdTech / Éducation',
                            'agritech' => 'AgriTech / Agriculture',
                            'ecommerce' => 'E-commerce / Retail',
                            'health' => 'Santé / HealthTech',
                            'services' => 'Services / B2B',
                            'other' => 'Autre',
                        ])->required(),
                    Forms\Components\Textarea::make('problem')->required()->rows(3)->columnSpanFull(),
                    Forms\Components\Textarea::make('solution')->required()->rows(3)->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('📈 Stade & Besoins')
                ->schema([
                    Forms\Components\Select::make('stage')
                        ->options([
                            'idea' => 'Idée',
                            'prototype' => 'Prototype',
                            'launched' => 'Lancé',
                        ])->required(),
                    Forms\Components\Textarea::make('traction')->rows(2)->columnSpan(2),
                    Forms\Components\CheckboxList::make('needs')
                        ->options([
                            'Mentorat' => 'Mentorat',
                            'Espace Coworking' => 'Espace Coworking',
                            'Financement' => 'Financement',
                            'Réseau' => 'Réseau',
                            'Formation Tech' => 'Formation Tech',
                            'Formation Business' => 'Formation Business',
                        ])->required()->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('📎 Pitch Deck')
                ->schema([
                    Forms\Components\TextInput::make('pitch_deck_name')->disabled(),
                    Forms\Components\TextInput::make('pitch_deck_path')->disabled(),
                ])->columns(2)->visible(fn ($record) => $record && $record->pitch_deck_path),

            Forms\Components\Section::make('⚙️ Traitement')
                ->schema([
                    Forms\Components\Select::make('status_admin')
                        ->options([
                            'pending' => 'En attente',
                            'reviewing' => 'En revue',
                            'interview' => 'Entretien planifié',
                            'accepted' => 'Acceptée',
                            'rejected' => 'Refusée',
                        ])
                        ->required()
                        ->default('pending'),
                    Forms\Components\Textarea::make('admin_notes')->rows(3)->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('founder_name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('project_name')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('sector')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'fintech' => 'primary',
                        'edtech' => 'success',
                        'agritech' => 'warning',
                        'ecommerce' => 'info',
                        'health' => 'danger',
                        'services' => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('stage')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'idea' => 'gray',
                        'prototype' => 'warning',
                        'launched' => 'success',
                    }),

                Tables\Columns\TextColumn::make('status_admin')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'reviewing' => 'info',
                        'interview' => 'primary',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                    })
                    ->sortable(),

                Tables\Columns\IconColumn::make('pitch_deck_path')
                    ->label('Pitch Deck')
                    ->boolean()
                    ->trueIcon('heroicon-o-paper-clip')
                    ->falseIcon('heroicon-o-x-mark'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_admin')
                    ->options([
                        'pending' => 'En attente',
                        'reviewing' => 'En revue',
                        'interview' => 'Entretien planifié',
                        'accepted' => 'Acceptée',
                        'rejected' => 'Refusée',
                    ]),
                Tables\Filters\SelectFilter::make('sector')
                    ->options([
                        'fintech' => 'FinTech',
                        'edtech' => 'EdTech',
                        'agritech' => 'AgriTech',
                        'ecommerce' => 'E-commerce',
                        'health' => 'Santé',
                        'services' => 'Services',
                        'other' => 'Autre',
                    ]),
                Tables\Filters\SelectFilter::make('stage')
                    ->options([
                        'idea' => 'Idée',
                        'prototype' => 'Prototype',
                        'launched' => 'Lancé',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('download_pitch')
                    ->label('Pitch Deck')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->visible(fn ($record) => $record->pitch_deck_path)
                    ->url(fn ($record) => asset('storage/' . $record->pitch_deck_path), shouldOpenInNewTab: true),

                Tables\Actions\Action::make('review')
                    ->label('En revue')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status_admin === 'pending')
                    ->action(function ($record) {
                        $record->update([
                            'status_admin' => 'reviewing',
                            'processed_at' => now(),
                            'processed_by' => auth()->id(),
                        ]);
                        Notification::make()
                            ->title('Candidature marquée en revue')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('accept')
                    ->label('Accepter')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => in_array($record->status_admin, ['pending', 'reviewing', 'interview']))
                    ->action(function ($record) {
                        $record->update([
                            'status_admin' => 'accepted',
                            'processed_at' => now(),
                            'processed_by' => auth()->id(),
                        ]);
                        try {
                            Mail::to($record->founder_email)->send(new \App\Mail\ApplicationStatusChangedMail($record));
                        } catch (\Exception $e) {
                            report($e);
                        }
                        Notification::make()
                            ->title('Candidature acceptée')
                            ->body('Un email de confirmation a été envoyé à ' . $record->founder_email)
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('reject')
                    ->label('Refuser')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => in_array($record->status_admin, ['pending', 'reviewing', 'interview']))
                    ->action(function ($record) {
                        $record->update([
                            'status_admin' => 'rejected',
                            'processed_at' => now(),
                            'processed_by' => auth()->id(),
                        ]);
                        try {
                            Mail::to($record->founder_email)->send(new \App\Mail\ApplicationStatusChangedMail($record));
                        } catch (\Exception $e) {
                            report($e);
                        }
                        Notification::make()
                            ->title('Candidature refusée')
                            ->body('Un email de notification a été envoyé à ' . $record->founder_email)
                            ->warning()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIncubationApplications::route('/'),
            'create' => Pages\CreateIncubationApplication::route('/create'),
            'view' => Pages\ViewIncubationApplication::route('/{record}'),
            'edit' => Pages\EditIncubationApplication::route('/{record}/edit'),
        ];
    }
}
