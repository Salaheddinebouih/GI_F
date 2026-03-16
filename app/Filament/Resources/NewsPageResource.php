<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsPageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NewsPageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    
    protected static ?string $navigationLabel = 'Actualités';
    
    protected static ?string $modelLabel = 'Actualités';

    protected static ?string $navigationGroup = 'Pages';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('category')
                    ->default('news'),
                    
                // Section Principale avec Background
                Forms\Components\Section::make('Section Principale')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.news_background_image')
                            ->label('Image de fond')
                            ->image()
                            ->disk('public')
                            ->directory('news/backgrounds')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->helperText('Image de fond pour la section "Actualités"'),
                        Forms\Components\TextInput::make('settings.news_title')
                            ->label('Titre de la section')
                            ->default('Actualités'),
                        Forms\Components\Textarea::make('settings.news_description')
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                // Article en Vedette
                Forms\Components\Section::make('Article en Vedette')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.news_featured_image')
                            ->label('Image de l\'article vedette')
                            ->image()
                            ->disk('public')
                            ->directory('news/featured')
                            ->visibility('public')
                            ->maxSize(4096),
                        Forms\Components\TextInput::make('settings.news_featured_category')
                            ->label('Catégorie')
                            ->placeholder('Corporate')
                            ->helperText('Ex: Corporate, Projets, Partenariats, Mobilité, Formation, Événements'),
                        Forms\Components\TextInput::make('settings.news_featured_title')
                            ->label('Titre de l\'article'),
                        Forms\Components\Textarea::make('settings.news_featured_description')
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\Group::make([
                            Forms\Components\DatePicker::make('settings.news_featured_date')
                                ->label('Date de publication'),
                            Forms\Components\TextInput::make('settings.news_featured_reading_time')
                                ->label('Temps de lecture')
                                ->placeholder('5 min')
                                ->helperText('Ex: 5 min, 10 min'),
                        ])->columns(2),
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.news_featured_button_text')
                                ->label('Texte du bouton')
                                ->default('Lire la suite'),
                            Forms\Components\TextInput::make('settings.news_featured_button_url')
                                ->label('URL du bouton')
                        ])->columns(2),
                    ]),

                // Section Toutes les Actualités
                Forms\Components\Section::make('Toutes les Actualités')
                    ->schema([
                        Forms\Components\TextInput::make('settings.news_all_title')
                            ->label('Titre de la section')
                            ->default('Toutes les actualités'),
                        Forms\Components\Repeater::make('settings.news_items')
                            ->label('Articles')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('news')
                                    ->visibility('public')
                                    ->maxSize(2048),
                                Forms\Components\TextInput::make('category')
                                    ->label('Catégorie')
                                    ->placeholder('Projets')
                                    ->helperText('Ex: Projets, Partenariats, Mobilité, Corporate, Formation, Événements'),
                                Forms\Components\DatePicker::make('date')
                                    ->label('Date de publication'),
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre'),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description courte')
                                    ->rows(3)
                                    ->helperText('Description courte affichée sur la carte'),
                                Forms\Components\TextInput::make('url')
                                    ->label('Lien vers l\'article')
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(6)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Article'),
                    ]),

                // Section Finale "Restez informé"
                Forms\Components\Section::make('Restez informé')
                    ->schema([
                        Forms\Components\ColorPicker::make('settings.news_footer_background_color')
                            ->label('Couleur de fond')
                            ->default('#1a202c')
                            ->helperText('Couleur de fond pour la section finale "Restez informé"'),
                        Forms\Components\TextInput::make('settings.news_footer_title')
                            ->label('Titre')
                            ->default('Restez informé'),
                        Forms\Components\Textarea::make('settings.news_footer_description')
                            ->label('Description')
                            ->rows(3)
                            ->default('Suivez-nous sur les réseaux sociaux pour ne rien manquer de nos actualités et de nos nouveaux projets'),
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.news_footer_button_text')
                                ->label('Texte du bouton')
                                ->default('Contactez-nous'),
                            Forms\Components\TextInput::make('settings.news_footer_button_url')
                                ->label('URL du bouton')
                                ->default('/contact'),
                        ])->columns(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category')
                    ->label('Type')
                    ->badge(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Dernière modification')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->modifyQueryUsing(fn ($query) => $query->where('category', 'news'));
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsPages::route('/'),
            'edit' => Pages\EditNewsPage::route('/{record}/edit'),
        ];
    }
}
