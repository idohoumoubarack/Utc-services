<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IncubationProgramResource\Pages;
use App\Models\IncubationProgram;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class IncubationProgramResource extends Resource
{
    protected static ?string $model = IncubationProgram::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'UTC-SHINE';

    protected static ?string $navigationLabel = 'Programmes Incubation';

    protected static ?int $navigationSort = 1;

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

                    Forms\Components\TextInput::make('subtitle')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('duration')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('ex: 3 Mois'),

                    Forms\Components\TextInput::make('target')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('ex: Étudiants & Porteurs d\'idées'),

                    Forms\Components\TextInput::make('format')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('ex: Présentiel & Ateliers'),
                ])->columns(2),

            Forms\Components\Section::make('Contenu')
                ->schema([
                    Forms\Components\Textarea::make('description')
                        ->required()
                        ->rows(5)
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('modules')
                        ->schema([
                            Forms\Components\TextInput::make('item')
                                ->required()
                                ->placeholder('ex: Design Thinking & Empathie'),
                        ])
                        ->reorderable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['item'] ?? 'Nouveau module')
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('benefits')
                        ->schema([
                            Forms\Components\TextInput::make('item')
                                ->required()
                                ->placeholder('ex: Accès à l\'espace coworking'),
                        ])
                        ->reorderable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['item'] ?? 'Nouveau bénéfice')
                        ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('duration')
                    ->sortable(),

                Tables\Columns\TextColumn::make('target')
                    ->limit(30),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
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
            'index' => Pages\ListIncubationPrograms::route('/'),
            'create' => Pages\CreateIncubationProgram::route('/create'),
            'edit' => Pages\EditIncubationProgram::route('/{record}/edit'),
        ];
    }
}
