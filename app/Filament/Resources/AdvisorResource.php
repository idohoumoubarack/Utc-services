<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdvisorResource\Pages;
use App\Models\Advisor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AdvisorResource extends Resource
{
    protected static ?string $model = Advisor::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'UTC-SHINE';

    protected static ?string $navigationLabel = 'Advisors';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations principales')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('role')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('category')
                        ->options([
                            'tech' => 'Tech & Produit',
                            'business' => 'Business & Stratégie',
                            'marketing' => 'Marketing & Growth',
                            'legal' => 'Juridique & Finance',
                        ])
                        ->required(),
                ])->columns(2),

            Forms\Components\Section::make('Contenu')
                ->schema([
                    Forms\Components\Textarea::make('bio')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('expertise')
                        ->schema([
                            Forms\Components\TextInput::make('item')
                                ->required()
                                ->placeholder('ex: React, Node.js'),
                        ])
                        ->reorderable()
                        ->collapsible()
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('image')
                        ->image()
                        ->directory('advisors'),

                    Forms\Components\TextInput::make('linkedin')
                        ->url()
                        ->maxLength(255)
                        ->placeholder('https://linkedin.com/in/...'),
                ]),

            Forms\Components\Section::make('Statut')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->required()
                        ->default(true),

                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0),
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

                Tables\Columns\TextColumn::make('role')
                    ->limit(30),

                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tech' => 'primary',
                        'business' => 'success',
                        'marketing' => 'warning',
                        'legal' => 'info',
                    }),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'tech' => 'Tech & Produit',
                        'business' => 'Business & Stratégie',
                        'marketing' => 'Marketing & Growth',
                        'legal' => 'Juridique & Finance',
                    ]),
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
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdvisors::route('/'),
            'create' => Pages\CreateAdvisor::route('/create'),
            'edit' => Pages\EditAdvisor::route('/{record}/edit'),
        ];
    }
}
