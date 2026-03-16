<?php

namespace App\Filament\Resources;

use App\Filament\Components\IconSelect;
use App\Filament\Resources\ProjectsPageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectsPageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    
    protected static ?string $navigationLabel = 'Nos projets';
    
    protected static ?string $modelLabel = 'Nos projets';

    protected static ?string $navigationGroup = 'Pages';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('category')
                    ->default('projects'),
                    
                // Section Principale avec Background
                Forms\Components\Section::make('Section Principale')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.projects_background_image')
                            ->label('Image de fond')
                            ->image()
                            ->disk('public')
                            ->directory('projects/backgrounds')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->helperText('Image de fond pour la section "Nos projets"'),
                        Forms\Components\TextInput::make('settings.projects_title')
                            ->label('Titre de la section')
                            ->default('Nos Projets'),
                        Forms\Components\Textarea::make('settings.projects_description')
                            ->label('Description')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                // Section Cartes de Projets
                Forms\Components\Section::make('Cartes de projets')
                    ->schema([
                        Forms\Components\Repeater::make('settings.project_cards')
                            ->label('Projets')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('Image du projet')
                                    ->image()
                                    ->disk('public')
                                    ->directory('projects')
                                    ->visibility('public')
                                    ->maxSize(2048),
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre du projet'),
                                Forms\Components\Group::make([
                                    IconSelect::optional('icon_power')
                                        ->label('Icône Puissance'),
                                    Forms\Components\TextInput::make('power')
                                        ->label('Puissance')
                                        ->placeholder('5 MW')
                                        ->helperText('Ex: 5 MW, 2 MW, 10 MW'),
                                ])->columns(2),
                                Forms\Components\Group::make([
                                    IconSelect::optional('icon_location')
                                        ->label('Icône Localisation'),
                                    Forms\Components\TextInput::make('location')
                                        ->label('Localisation')
                                        ->placeholder('Casablanca')
                                        ->helperText('Ex: Casablanca, Ben Guerir, Ouarzazate'),
                                ])->columns(2),
                                Forms\Components\TextInput::make('url')
                                    ->label('Lien vers le projet')
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(3)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Projet'),
                    ]),

                // Section Statistiques
                Forms\Components\Section::make('Statistiques')
                    ->schema([
                        Forms\Components\Repeater::make('settings.projects_stats')
                            ->label('Statistiques')
                            ->schema([
                                Forms\Components\TextInput::make('value')
                                    ->label('Valeur')
                                    ->placeholder('25+')
                                    ->helperText('Ex: 25+, 50MW, 100%, 15+'),
                                Forms\Components\TextInput::make('label')
                                    ->label('Libellé')
                                    ->placeholder('Projets réalisés')
                                    ->helperText('Ex: Projets réalisés, Puissance installée, Clients satisfaits'),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(4)
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Statistique'),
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
            ->modifyQueryUsing(fn ($query) => $query->where('category', 'projects'));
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
            'index' => Pages\ListProjectsPages::route('/'),
            'edit' => Pages\EditProjectsPage::route('/{record}/edit'),
        ];
    }
}
