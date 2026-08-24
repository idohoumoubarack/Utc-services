<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuoteRequestResource\Pages;
use App\Models\QuoteRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Support\Enums\FontWeight;

class QuoteRequestResource extends Resource
{
    protected static ?string $model = QuoteRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'UTC-SERVICES';
    protected static ?string $navigationLabel = 'Demandes de devis';
    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'company_name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations entreprise')
                ->schema([
                    Forms\Components\TextInput::make('company_name')
                        ->label('Nom de l\'entreprise')
                        ->required()
                        ->maxLength(255),
                    
                    Forms\Components\TextInput::make('sector')
                        ->label('Secteur d\'activité')
                        ->required()
                        ->maxLength(100),
                    
                    Forms\Components\Select::make('company_size')
                        ->label('Taille de l\'entreprise')
                        ->options([
                            '1-10' => '1 - 10 employés',
                            '11-50' => '11 - 50 employés',
                            '51-200' => '51 - 200 employés',
                            '200+' => '200+ employés',
                        ])
                        ->required(),
                ])->columns(3),

            Forms\Components\Section::make('Contact')
                ->schema([
                    Forms\Components\TextInput::make('contact_name')
                        ->label('Nom du contact')
                        ->required()
                        ->maxLength(255),
                    
                    Forms\Components\TextInput::make('contact_email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->maxLength(255),
                    
                    Forms\Components\TextInput::make('contact_phone')
                        ->label('Téléphone')
                        ->tel()
                        ->required()
                        ->maxLength(20),
                ])->columns(3),

            Forms\Components\Section::make('Projet')
                ->schema([
                    Forms\Components\CheckboxList::make('needs')
                        ->label('Besoins exprimés')
                        ->options([
                            'Audit Digital' => 'Audit Digital',
                            'Développement Web/Mobile' => 'Développement Web/Mobile',
                            'Formation Équipes' => 'Formation Équipes',
                            'Design UI/UX' => 'Design UI/UX',
                            'Cybersécurité' => 'Cybersécurité',
                            'Cloud & Infrastructure' => 'Cloud & Infrastructure',
                        ])
                        ->columns(2)
                        ->columnSpanFull(),
                    
                    Forms\Components\Select::make('budget')
                        ->label('Budget estimé')
                        ->options([
                            'less-500k' => 'Moins de 500 000 FCFA',
                            '500k-2m' => '500 000 - 2 000 000 FCFA',
                            '2m-5m' => '2 000 000 - 5 000 000 FCFA',
                            'more-5m' => 'Plus de 5 000 000 FCFA',
                        ])
                        ->nullable(),
                    
                    Forms\Components\Textarea::make('message')
                        ->label('Message du client')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Suivi commercial')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('Statut')
                        ->options([
                            'pending' => '🟡 En attente',
                            'contacted' => '🔵 Contacté',
                            'qualified' => '🟢 Qualifié',
                            'closed' => '⚫ Clôturé',
                        ])
                        ->required()
                        ->default('pending'),
                    
                    Forms\Components\Textarea::make('admin_notes')
                        ->label('Notes internes (visibles uniquement par l\'admin)')
                        ->rows(4)
                        ->helperText('Ces notes ne seront jamais envoyées au client')
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->label('Entreprise')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('contact_name')
                    ->label('Contact')
                    ->searchable()
                    ->sortable()
                    ->limit(25),
                
                Tables\Columns\TextColumn::make('contact_email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->limit(30)
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('contact_phone')
                    ->label('Téléphone')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('sector')
                    ->label('Secteur')
                    ->searchable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'contacted' => 'info',
                        'qualified' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'pending' => 'heroicon-o-clock',
                        'contacted' => 'heroicon-o-phone',
                        'qualified' => 'heroicon-o-check-circle',
                        'closed' => 'heroicon-o-x-circle',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('budget')
                    ->label('Budget')
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'less-500k' => '< 500K',
                        '500k-2m' => '500K - 2M',
                        '2m-5m' => '2M - 5M',
                        'more-5m' => '> 5M',
                        default => 'Non précisé',
                    })
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date de demande')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->since()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'contacted' => 'Contacté',
                        'qualified' => 'Qualifié',
                        'closed' => 'Clôturé',
                    ]),
                
                Tables\Filters\SelectFilter::make('sector')
                    ->label('Secteur')
                    ->options([
                        'Agro-industrie' => 'Agro-industrie',
                        'Finance / Banque' => 'Finance / Banque',
                        'Santé' => 'Santé',
                        'Commerce / Retail' => 'Commerce / Retail',
                        'Services' => 'Services',
                        'Autre' => 'Autre',
                    ]),
                
                Tables\Filters\Filter::make('created_at')
                    ->label('Date de demande')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('À partir du'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Jusqu\'au'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['created_from'], fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['created_until'], fn ($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Voir détails'),
                
                Tables\Actions\EditAction::make()
                    ->label('Modifier'),
                
                // Action rapide pour changer le statut
                Tables\Actions\Action::make('markAsContacted')
                    ->label('Marquer comme contacté')
                    ->icon('heroicon-o-phone')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'contacted']))
                    ->visible(fn ($record) => $record->status === 'pending'),
                
                Tables\Actions\Action::make('markAsQualified')
                    ->label('Marquer comme qualifié')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'qualified']))
                    ->visible(fn ($record) => in_array($record->status, ['pending', 'contacted'])),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Informations entreprise')
                ->schema([
                    Infolists\Components\TextEntry::make('company_name')
                        ->label('Nom de l\'entreprise')
                        ->weight(FontWeight::Bold),
                    Infolists\Components\TextEntry::make('sector')
                        ->label('Secteur'),
                    Infolists\Components\TextEntry::make('company_size')
                        ->label('Taille')
                        ->formatStateUsing(fn ($state): string => match ($state) {
                            '1-10' => '1 - 10 employés',
                            '11-50' => '11 - 50 employés',
                            '51-200' => '51 - 200 employés',
                            '200+' => '200+ employés',
                            default => $state,
                        }),
                ])->columns(3),

            Infolists\Components\Section::make('Contact')
                ->schema([
                    Infolists\Components\TextEntry::make('contact_name')
                        ->label('Nom du contact'),
                    Infolists\Components\TextEntry::make('contact_email')
                        ->label('Email')
                        ->url(fn ($record) => "mailto:{$record->contact_email}")
                        ->icon('heroicon-o-envelope'),
                    Infolists\Components\TextEntry::make('contact_phone')
                        ->label('Téléphone')
                        ->url(fn ($record) => "tel:{$record->contact_phone}")
                        ->icon('heroicon-o-phone'),
                ])->columns(3),

            Infolists\Components\Section::make('Projet')
                ->schema([
                    Infolists\Components\TextEntry::make('needs')
                        ->label('Besoins')
                        ->badge()
                        ->listWithLineBreaks(),
                    Infolists\Components\TextEntry::make('budget')
                        ->label('Budget estimé')
                        ->formatStateUsing(fn ($state): string => match ($state) {
                            'less-500k' => 'Moins de 500 000 FCFA',
                            '500k-2m' => '500 000 - 2 000 000 FCFA',
                            '2m-5m' => '2 000 000 - 5 000 000 FCFA',
                            'more-5m' => 'Plus de 5 000 000 FCFA',
                            default => 'Non précisé',
                        }),
                    Infolists\Components\TextEntry::make('message')
                        ->label('Message du client')
                        ->columnSpanFull()
                        ->prose(),
                ])->columns(2),

            Infolists\Components\Section::make('Suivi commercial')
                ->schema([
                    Infolists\Components\TextEntry::make('status')
                        ->label('Statut')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'pending' => 'warning',
                            'contacted' => 'info',
                            'qualified' => 'success',
                            'closed' => 'gray',
                            default => 'gray',
                        }),
                    Infolists\Components\TextEntry::make('created_at')
                        ->label('Date de demande')
                        ->dateTime('d/m/Y à H:i'),
                    Infolists\Components\TextEntry::make('admin_notes')
                        ->label('Notes internes')
                        ->prose()
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuoteRequests::route('/'),
            'create' => Pages\CreateQuoteRequest::route('/create'),
            'view' => Pages\ViewQuoteRequest::route('/{record}'),
            'edit' => Pages\EditQuoteRequest::route('/{record}/edit'),
        ];
    }

    // Badge de notification dans la navigation
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'pending')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}