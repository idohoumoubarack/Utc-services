<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CaseStudyResource\Pages;
use App\Models\CaseStudy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CaseStudyResource extends Resource
{
    protected static ?string $model = CaseStudy::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'UTC-SERVICES';
    protected static ?string $navigationLabel = 'Réalisations';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations principales')
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),
                    Forms\Components\Hidden::make('slug'),
                    Forms\Components\TextInput::make('client_name')->label('Nom du client / Projet'),
                    Forms\Components\Select::make('category')->options(CaseStudy::CATEGORIES)->required(),
                    Forms\Components\Textarea::make('description')->required()->rows(3),
                    Forms\Components\TextInput::make('result')->label('Résultat clé (ex: +250% de ventes)')
                        ->helperText('Sera affiché en évidence sur la carte à la une'),
                ])->columns(2),

            Forms\Components\Section::make('Médias & Détails')
                ->schema([
                    Forms\Components\FileUpload::make('image')->image()->directory('case-studies'),
                    Forms\Components\Repeater::make('tags')
                        ->schema([Forms\Components\TextInput::make('item')->required()])
                        ->reorderable()->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['item'] ?? 'Tag')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Statut')
                ->schema([
                    Forms\Components\Toggle::make('is_featured')->label('Projet à la une'),
                    Forms\Components\Toggle::make('is_active')->default(true),
                    Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
                ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->sortable()->limit(30),
                Tables\Columns\TextColumn::make('category')->badge()->color(fn (string $state): string => match ($state) {
                    'services' => 'primary', 'academy' => 'success', 'shine' => 'warning', default => 'gray',
                }),
                Tables\Columns\IconColumn::make('is_featured')->boolean()->label('À la une'),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d/m/Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options(CaseStudy::CATEGORIES),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCaseStudies::route('/'),
            'create' => Pages\CreateCaseStudy::route('/create'),
            'edit' => Pages\EditCaseStudy::route('/{record}/edit'),
        ];
    }
}
