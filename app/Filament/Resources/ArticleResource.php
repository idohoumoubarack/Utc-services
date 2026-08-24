<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'UTC-SHINE';

    protected static ?string $navigationLabel = 'Articles & Ressources';

    protected static ?int $navigationSort = 5;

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

                    Forms\Components\Select::make('category')
                        ->options([
                            'ideation' => 'Idéation',
                            'tech' => 'Tech & Produit',
                            'finance' => 'Finance & Légal',
                            'growth' => 'Marketing & Vente',
                            'stories' => 'Success Stories',
                        ])
                        ->required(),

                    Forms\Components\TextInput::make('author')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('role')
                        ->maxLength(255)
                        ->placeholder('ex: Mentor Business'),

                    Forms\Components\DatePicker::make('published_at')
                        ->required(),

                    Forms\Components\TextInput::make('read_time')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('ex: 8 min'),
                ])->columns(2),

            Forms\Components\Section::make('Contenu')
                ->schema([
                    Forms\Components\Textarea::make('excerpt')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),

                    // Dans la méthode form(), après le champ 'excerpt'
Forms\Components\RichEditor::make('content')
    ->label('Contenu complet de l\'article')
    ->required()
    ->fileAttachmentsDirectory('articles/images')
    ->toolbarButtons([
        'bold', 'italic', 'link', 'h2', 'h3', 'h4',
        'blockquote', 'codeBlock', 'bulletList', 'orderedList',
        'attachment', 'undo', 'redo'
    ])
    ->columnSpanFull(),

Forms\Components\Section::make('SEO & Métadonnées')
    ->schema([
        Forms\Components\TextInput::make('meta_title')
            ->maxLength(60)
            ->helperText('Max 60 caractères pour Google'),
        Forms\Components\Textarea::make('meta_description')
            ->maxLength(160)
            ->rows(2)
            ->helperText('Max 160 caractères pour Google'),
        Forms\Components\TagsInput::make('tags')
            ->separator(',')
            ->suggestions(['startup', 'bénin', 'tech', 'levée de fonds', 'MVP'])
            ->columnSpanFull(),
    ])->collapsed(),
                    Forms\Components\FileUpload::make('image')
                        ->image()
                        ->directory('articles')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Statut')
                ->schema([
                    Forms\Components\Toggle::make('is_featured')
                        ->required()
                        ->default(false)
                        ->label('Article à la une'),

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
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ideation' => 'primary',
                        'tech' => 'success',
                        'finance' => 'warning',
                        'growth' => 'info',
                        'stories' => 'gray',
                    }),


                Tables\Columns\TextColumn::make('content')
    ->label('Contenu')
    ->formatStateUsing(fn ($state) => Str::limit(strip_tags($state ?? ''), 50))
    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('author')
                    ->searchable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('read_time'),

                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('À la une')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'ideation' => 'Idéation',
                        'tech' => 'Tech & Produit',
                        'finance' => 'Finance & Légal',
                        'growth' => 'Marketing & Vente',
                        'stories' => 'Success Stories',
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
            ])
            ->defaultSort('published_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
