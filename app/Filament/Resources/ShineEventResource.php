<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShineEventResource\Pages;
use App\Models\ShineEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ShineEventResource extends Resource
{
    protected static ?string $model = ShineEvent::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationGroup = 'UTC-SHINE';

    protected static ?string $navigationLabel = 'Événements';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations principales')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', \Illuminate\Support\Str::slug($state))),

                    Forms\Components\Hidden::make('slug'),

                    Forms\Components\Select::make('type')
                        ->options([
                            'pitch' => 'Pitch Night',
                            'workshop' => 'Workshop',
                            'hackathon' => 'Hackathon',
                            'demo' => 'Demo Day',
                        ])
                        ->required(),

                    Forms\Components\DatePicker::make('event_date')
                        ->required(),

                    Forms\Components\TextInput::make('time')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('ex: 18h00 - 21h00'),

                    Forms\Components\TextInput::make('location')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('spots')
                        ->numeric()
                        ->default(0),
                ])->columns(2),

            Forms\Components\Section::make('Contenu')
                ->schema([
                    Forms\Components\Textarea::make('description')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('image')
                        ->image()
                        ->directory('events')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Statut')
                ->schema([
                    Forms\Components\Toggle::make('is_past')
                        ->required()
                        ->default(false)
                        ->label('Événement passé'),

                    Forms\Components\Toggle::make('is_active')
                        ->required()
                        ->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pitch' => 'primary',
                        'workshop' => 'success',
                        'hackathon' => 'warning',
                        'demo' => 'info',
                    }),

                Tables\Columns\TextColumn::make('event_date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('location')
                    ->limit(30),

                Tables\Columns\TextColumn::make('spots')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_past')
                    ->boolean()
                    ->label('Passé')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'pitch' => 'Pitch Night',
                        'workshop' => 'Workshop',
                        'hackathon' => 'Hackathon',
                        'demo' => 'Demo Day',
                    ]),
                Tables\Filters\TernaryFilter::make('is_past')
                    ->label('Événement passé'),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('event_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShineEvents::route('/'),
            'create' => Pages\CreateShineEvent::route('/create'),
            'edit' => Pages\EditShineEvent::route('/{record}/edit'),
        ];
    }
}
