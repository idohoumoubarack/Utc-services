<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StartupResource\Pages;
use App\Models\Startup;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StartupResource extends Resource
{
    protected static ?string $model = Startup::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationGroup = 'UTC-SHINE';

    protected static ?string $navigationLabel = 'Startups';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations principales')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', \Illuminate\Support\Str::slug($state))),

                    Forms\Components\Hidden::make('slug'),

                    Forms\Components\TextInput::make('founder')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('sector')
                        ->options([
                            'fintech' => 'FinTech',
                            'edtech' => 'EdTech',
                            'agritech' => 'AgriTech',
                            'ecommerce' => 'E-commerce',
                            'services' => 'Services',
                        ])
                        ->required(),

                    Forms\Components\Select::make('stage')
                        ->options([
                            'ideation' => 'Idéation',
                            'lance' => 'Lancé',
                            'croissance' => 'En croissance',
                        ])
                        ->required(),
                ])->columns(2),

            Forms\Components\Section::make('Contenu')
                ->schema([
                    Forms\Components\Textarea::make('description')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('metric')
                        ->maxLength(255)
                        ->placeholder('ex: 2 000+ marchands'),

                    Forms\Components\FileUpload::make('image')
                        ->image()
                        ->directory('startups')
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('metrics')
                        ->schema([
                            Forms\Components\TextInput::make('label')->required(),
                            Forms\Components\TextInput::make('value')->required(),
                        ])
                        ->reorderable()
                        ->collapsible()
                        ->columns(2)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Statut')
                ->schema([
                    Forms\Components\Toggle::make('is_featured')
                        ->required()
                        ->default(false),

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

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('founder')
                    ->searchable(),

                Tables\Columns\TextColumn::make('sector')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'fintech' => 'primary',
                        'edtech' => 'success',
                        'agritech' => 'warning',
                        'ecommerce' => 'info',
                        'services' => 'gray',
                    }),

                Tables\Columns\TextColumn::make('stage'),

                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('sector')
                    ->options([
                        'fintech' => 'FinTech',
                        'edtech' => 'EdTech',
                        'agritech' => 'AgriTech',
                        'ecommerce' => 'E-commerce',
                        'services' => 'Services',
                    ]),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('À la une'),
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
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStartups::route('/'),
            'create' => Pages\CreateStartup::route('/create'),
            'edit' => Pages\EditStartup::route('/{record}/edit'),
        ];
    }
}
