<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalaTicketResource\Pages;
use App\Mail\GalaTicketConfirmedMail;
use App\Models\GalaTicket;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class GalaTicketResource extends Resource
{
    protected static ?string $model = GalaTicket::class;
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationGroup = 'UTC-ACADEMY';
    protected static ?string $navigationLabel = 'Billets Gala';
    protected static ?int $navigationSort = 3;
    protected static ?string $recordTitleAttribute = 'reference';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->label('Référence')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Titulaire')
                    ->searchable(['first_name', 'last_name'])
                    ->description(fn (GalaTicket $record): string => $record->phone),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('ticket_type')
                    ->label('Billet')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => GalaTicket::LABELS[$state] ?? $state)
                    ->color(fn (string $state): string => $state === 'vip' ? 'warning' : 'gray'),

                Tables\Columns\TextColumn::make('quantity')
                    ->label('Places')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total')
                    ->formatStateUsing(fn (int $state): string => number_format($state, 0, ',', ' ') . ' F')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'En attente',
                        'confirmed' => 'Confirmé',
                        'picked_up' => 'Billet retiré',
                        'cancelled' => 'Annulé',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'confirmed' => 'success',
                        'picked_up' => 'info',
                        'cancelled' => 'danger',
                        default => 'warning',
                    }),

                Tables\Columns\TextColumn::make('email_sent_at')
                    ->label('Email')
                    ->dateTime('d/m H:i')
                    ->placeholder('Non envoyé')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Réservé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'confirmed' => 'Confirmé',
                        'picked_up' => 'Billet retiré',
                        'cancelled' => 'Annulé',
                    ]),
                Tables\Filters\SelectFilter::make('ticket_type')
                    ->label('Catégorie')
                    ->options(GalaTicket::LABELS),
            ])
            ->actions([
                Tables\Actions\Action::make('confirm')
                    ->label('Confirmer')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (GalaTicket $record): bool => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function (GalaTicket $record): void {
                        $record->update(['status' => 'confirmed']);
                        Notification::make()->title('Billet confirmé')->success()->send();
                    }),

                Tables\Actions\Action::make('picked_up')
                    ->label('Retiré')
                    ->icon('heroicon-o-hand-raised')
                    ->color('info')
                    ->visible(fn (GalaTicket $record): bool => ! in_array($record->status, ['picked_up', 'cancelled'], true))
                    ->requiresConfirmation()
                    ->modalDescription('Confirmer que le billet a été remis et réglé ?')
                    ->action(function (GalaTicket $record): void {
                        $record->update(['status' => 'picked_up', 'picked_up_at' => now()]);
                        Notification::make()->title('Billet marqué comme retiré')->success()->send();
                    }),

                Tables\Actions\Action::make('resend')
                    ->label('Renvoyer l’email')
                    ->icon('heroicon-o-envelope')
                    ->visible(fn (GalaTicket $record): bool => (bool) $record->email)
                    ->action(function (GalaTicket $record): void {
                        try {
                            Mail::to($record->email)->send(new GalaTicketConfirmedMail($record));
                            $record->forceFill(['email_sent_at' => now()])->save();
                            Notification::make()->title('Email renvoyé')->success()->send();
                        } catch (\Throwable $e) {
                            Notification::make()->title('Échec de l’envoi')->body($e->getMessage())->danger()->send();
                        }
                    }),

                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalaTickets::route('/'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $pending = GalaTicket::where('status', 'pending')->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
