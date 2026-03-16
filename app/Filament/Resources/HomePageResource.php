<?php

namespace App\Filament\Resources;

use App\Filament\Components\IconSelect;
use App\Filament\Resources\HomePageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HomePageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    
    protected static ?string $navigationLabel = 'Accueil';
    
    protected static ?string $modelLabel = 'Page Accueil';

    protected static ?string $navigationGroup = 'Pages';

    protected static int $defaultTableRecordsPerPage = 50;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('category')
                    ->default('home'),
                    
                // Section Diapositives Hero
                Forms\Components\Section::make('Diapositives Hero')
                    ->description('Configurez les diapositives du carrousel de la page d\'accueil')
                    ->schema([
                        Forms\Components\Repeater::make('settings.home_slides')
                            ->label('Diapositives')
                            ->schema([
                                Forms\Components\FileUpload::make('background_image')
                                    ->label('Image de fond')
                                    ->disk('public')
                                    ->directory('hero-slides')
                                    ->visibility('public')
                                    ->maxSize(8192)
                                    ->previewable()
                                    ->downloadable()
                                    ->helperText('Image de fond pour cette diapositive (recommandé: 1920x1080px)')
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('subtitle')
                                    ->label('Sous-titre')
                                    ->placeholder('SOLUTIONS ÉNERGIE SOLAIRE'),
                                Forms\Components\Textarea::make('title')
                                    ->label('Titre')
                                    ->placeholder('THE SUN IS<br/>THE LIMIT')
                                    ->helperText('Vous pouvez utiliser <br/> pour les sauts de ligne et <span class="text-primary"></span> pour colorer du texte')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->placeholder('Solutions innovantes en énergie solaire pour un avenir durable')
                                    ->rows(2)
                                    ->columnSpanFull(),
                                Forms\Components\Group::make([
                                    Forms\Components\TextInput::make('button_primary_text')
                                        ->label('Texte bouton principal')
                                        ->placeholder('Découvrir nos solutions'),
                                    Forms\Components\TextInput::make('button_primary_url')
                                        ->label('URL bouton principal')
                                        ->placeholder('/nos-solutions'),
                                ])->columns(2),
                                // ...existing code...
                                Forms\Components\Group::make([
                                    Forms\Components\TextInput::make('button_secondary_text')
                                        ->label('Texte bouton secondaire')
                                        ->placeholder('En savoir plus'),
                                    Forms\Components\TextInput::make('button_secondary_url')
                                        ->label('URL bouton secondaire')
                                        ->placeholder('/qui-sommes-nous'),
                                ])->columns(2),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(3)
                            ->itemLabel(fn (array $state): ?string => strip_tags($state['title'] ?? 'Diapositive')),
                    ]),

                // Section Nos Expertises
                Forms\Components\Section::make('Nos Expertises')
                    ->schema([
                        Forms\Components\TextInput::make('settings.home_expertise_subtitle')
                            ->label('Sous-titre')
                            ->placeholder('NOS EXPERTISES')
                            ->default('NOS EXPERTISES'),
                        Forms\Components\TextInput::make('settings.home_expertise_title')
                            ->label('Titre')
                            ->placeholder('Solutions Complètes')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('settings.home_expertise_description')
                            ->label('Description')
                            ->rows(2)
                            ->placeholder('Une gamme complète de services pour votre transition énergétique')
                            ->columnSpanFull(),
                        Forms\Components\Repeater::make('settings.home_expertise_cards')
                            ->label('Cartes d\'expertise')
                            ->schema([
                                IconSelect::create('icon'),
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre')
                                    ->placeholder('Installations centrales solaires'),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->rows(2)
                                    ->placeholder('Conception, installation, maintenance et suivi'),
                                Forms\Components\TextInput::make('button_text')
                                    ->label('Texte du bouton')
                                    ->placeholder('Voir plus'),
                                Forms\Components\TextInput::make('button_url')
                                    ->label('URL du bouton')
                                    ->placeholder('/expertise'),
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(5)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Expertise'),
                    ]),

                // Section Statistiques
                Forms\Components\Section::make('Statistiques')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.home_stats_background')
                            ->label('Image de fond')
                            ->disk('public')
                            ->directory('stats')
                            ->visibility('public')
                            ->maxSize(8192),
                        Forms\Components\Repeater::make('settings.home_stats')
                            ->label('Statistiques')
                            ->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label('Libellé')
                                    ->placeholder('NOMBRE DE T DE CO2'),
                                Forms\Components\TextInput::make('value')
                                    ->label('Valeur')
                                    ->placeholder('16 200'),
                                Forms\Components\TextInput::make('unit')
                                    ->label('Unité')
                                    ->placeholder('T')
                                    ->helperText('Partie mise en évidence (ex: T, GWH, etc.)'),
                            ])
                            ->columns(3)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(3)
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Statistique'),
                    ]),

                // Section Nos Clients
                Forms\Components\Section::make('Nos Clients')
                    ->schema([
                        Forms\Components\TextInput::make('settings.home_clients_subtitle')
                            ->label('Sous-titre')
                            ->placeholder('ILS NOUS FONT CONFIANCE')
                            ->default('ILS NOUS FONT CONFIANCE'),
                        Forms\Components\TextInput::make('settings.home_clients_title')
                            ->label('Titre')
                            ->placeholder('Nos Clients')
                            ->default('Nos Clients'),
                        Forms\Components\Repeater::make('settings.home_clients_logos')
                            ->label('Logos clients')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nom du client')
                                    ->placeholder('Exemple: Bayti')
                                    ->required(),
                                Forms\Components\FileUpload::make('logo')
                                    ->label('Logo du client')
                                    ->disk('public')
                                    ->directory('assets/clients')
                                    ->visibility('public')
                                    ->maxSize(2048)
                                    ->previewable()
                                    ->downloadable()
                                    ->helperText('Format: PNG, JPG, SVG, WEBP (max 2 MB)')
                                    ->required(),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(6)
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'Client'),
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
            ->modifyQueryUsing(fn ($query) => $query->where('category', 'home'));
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
            'index' => Pages\ListHomePages::route('/'),
            'edit' => Pages\EditHomePage::route('/{record}/edit'),
        ];
    }
}
