<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamMemberResource\Pages;
use App\Models\TeamMember;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'UTC-SERVICES';
    protected static ?string $navigationLabel = 'Équipe';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informations principales')
                ->schema([
                    Forms\Components\TextInput::make('name')->required()->maxLength(255),
                    Forms\Components\TextInput::make('role')->label('Poste / Rôle')->required()->maxLength(255),
                    Forms\Components\Select::make('category')
                        ->options([
                            'direction' => 'Direction',
                            'tech' => 'Technique',
                            'academy' => 'Pédagogie (Academy)',
                            'marketing' => 'Marketing & Communication',
                            'shine' => 'Incubation (Shine)',
                        ])
                        ->default('general')
                        ->required(),
                    Forms\Components\Textarea::make('bio')->rows(3)->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Média & Réseaux')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->image()
                        ->directory('team')
                        ->circleCropper() // Idéal pour des photos de profil
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('linkedin_url')->label('Lien LinkedIn')->url(),
                    Forms\Components\TextInput::make('twitter_url')->label('Lien Twitter / X')->url(),
                ])->columns(2),

            Forms\Components\Section::make('Statut')
                ->schema([
                    Forms\Components\Toggle::make('is_active')->default(true),
                    Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->circular()->label('Photo'),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role')->searchable(),
                Tables\Columns\TextColumn::make('category')->badge()->color(fn (string $state): string => match ($state) {
                    'direction' => 'primary', 'tech' => 'info', 'academy' => 'success', 'marketing' => 'warning', default => 'gray',
                }),
                Tables\Columns\IconColumn::make('is_active')->boolean()->label('Actif'),
                Tables\Columns\TextColumn::make('sort_order')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options([
                    'direction' => 'Direction', 'tech' => 'Technique', 'academy' => 'Pédagogie', 'marketing' => 'Marketing', 'shine' => 'Incubation',
                ]),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->defaultSort('sort_order');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeamMembers::route('/'),
            'create' => Pages\CreateTeamMember::route('/create'),
            'edit' => Pages\EditTeamMember::route('/{record}/edit'),
        ];
    }
}
