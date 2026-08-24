<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'UTC-SERVICES';

    protected static ?string $navigationLabel = 'Services';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('🎯 Identité du service')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),

                    Forms\Components\Hidden::make('slug'),

                    Forms\Components\TextInput::make('subtitle')
                        ->maxLength(255)
                        ->placeholder('ex: "Solutions sur mesure pour votre croissance digitale"'),

                    Forms\Components\Select::make('category')
                        ->options(Service::CATEGORIES)
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($state, Forms\Set $set) {
                            $set('icon', Service::CATEGORY_ICONS[$state] ?? null);
                            $set('color', Service::CATEGORY_COLORS[$state] ?? 'bg-gray-500');
                        }),

                    Forms\Components\TextInput::make('color')
                        ->maxLength(255)
                        ->default('bg-blue-500')
                        ->helperText('ex: bg-blue-500, bg-purple-500'),
                ])->columns(2),

            Forms\Components\Section::make('📝 Contenu')
                ->schema([
                    Forms\Components\Textarea::make('description')
                        ->required()
                        ->rows(3)
                        ->maxLength(500)
                        ->helperText('Description courte (max 500 caractères)')
                        ->columnSpanFull(),

                    Forms\Components\RichEditor::make('long_description')
                        ->label('Description complète')
                        ->fileAttachmentsDirectory('services/images')
                        ->toolbarButtons([
                            'bold', 'italic', 'link', 'h2', 'h3',
                            'bulletList', 'orderedList', 'undo', 'redo'
                        ])
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('image')
                        ->image()
                        ->directory('services')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('✨ Caractéristiques & Bénéfices')
                ->schema([
                    Forms\Components\Repeater::make('features')
                        ->schema([
                            Forms\Components\TextInput::make('item')
                                ->required()
                                ->placeholder('ex: Site responsive et optimisé SEO'),
                        ])
                        ->reorderable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['item'] ?? 'Nouvelle feature')
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('benefits')
                        ->schema([
                            Forms\Components\TextInput::make('item')
                                ->required()
                                ->placeholder('ex: Augmentation de 40% du taux de conversion'),
                        ])
                        ->reorderable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['item'] ?? 'Nouveau bénéfice')
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('technologies')
                        ->schema([
                            Forms\Components\TextInput::make('item')
                                ->required()
                                ->placeholder('ex: Laravel, React, Tailwind'),
                        ])
                        ->reorderable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['item'] ?? 'Nouvelle techno')
                        ->columnSpanFull(),
                ])->columns(1),

            Forms\Components\Section::make('🔄 Processus de mission')
                ->schema([
                    Forms\Components\Repeater::make('process_steps')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->placeholder('ex: Cadrage & Stratégie'),
                            Forms\Components\Textarea::make('description')
                                ->rows(2)
                                ->placeholder('Description de cette étape'),
                        ])
                        ->reorderable()
                        ->collapsible()
                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Nouvelle étape')
                        ->columns(2)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('💰 Tarification')
                ->schema([
                    Forms\Components\Toggle::make('price_on_request')
                        ->label('Prix sur demande')
                        ->default(false)
                        ->reactive(),

                    Forms\Components\TextInput::make('starting_price')
                        ->label('Prix de départ (FCFA)')
                        ->numeric()
                        ->minValue(0)
                        ->visible(fn (Forms\Get $get) => !$get('price_on_request')),

                    Forms\Components\TextInput::make('pricing_unit')
                        ->maxLength(255)
                        ->placeholder('ex: par projet, par mois')
                        ->visible(fn (Forms\Get $get) => !$get('price_on_request')),
                ])->columns(3),

            Forms\Components\Section::make('🎯 Call-to-Action')
                ->schema([
                    Forms\Components\TextInput::make('cta_label')
                        ->maxLength(255)
                        ->default('Demander un devis'),

                    Forms\Components\TextInput::make('cta_url')
                        ->url()
                        ->maxLength(255)
                        ->placeholder('Lien personnalisé (optionnel)'),
                ])->columns(2),

            Forms\Components\Section::make('🔍 SEO')
                ->schema([
                    Forms\Components\TextInput::make('meta_title')
                        ->maxLength(60)
                        ->helperText('Max 60 caractères'),

                    Forms\Components\Textarea::make('meta_description')
                        ->maxLength(160)
                        ->rows(2)
                        ->helperText('Max 160 caractères'),
                ])->columns(2)->collapsed(),

            Forms\Components\Section::make('⚙️ Statut')
                ->schema([
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Service à la une')
                        ->default(false),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Actif')
                        ->default(true),

                    Forms\Components\TextInput::make('sort_order')
                        ->numeric()
                        ->default(0),
                ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'web' => 'primary',
                        'mobile' => 'purple',
                        'design' => 'pink',
                        'consulting' => 'indigo',
                        'ai-data' => 'warning',
                        'cloud' => 'info',
                        'security' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('starting_price')
                    ->label('Prix')
                    ->formatStateUsing(fn ($state, $record) => $record->formatted_price)
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('À la une')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options(Service::CATEGORIES),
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
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}
