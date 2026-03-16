<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeaderHeroResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeaderHeroResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';
    
    protected static ?string $navigationLabel = 'Header & Hero';
    
    protected static ?string $modelLabel = 'Header & Hero';

    protected static ?string $navigationGroup = 'Pages';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('category')
                    ->default('header_hero'),
                    
                Forms\Components\Section::make('En-tête (Header)')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.header_logo')
                            ->label('Logo')
                            ->image()
                            ->disk('public')
                            ->directory('logos')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/png', 'image/jpg', 'image/jpeg', 'image/svg+xml'])
                            ->maxSize(2048)
                            ->helperText('Logo principal du site (format recommandé: PNG avec transparence)'),
                        Forms\Components\Repeater::make('settings.header_menu')
                            ->label('Menu de navigation')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre du menu')
                                    ->placeholder('Accueil'),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->placeholder('/accueil'),
                                Forms\Components\Select::make('target')
                                    ->label('Ouvrir dans')
                                    ->options([
                                        '_self' => 'Même fenêtre',
                                        '_blank' => 'Nouvelle fenêtre'
                                    ])
                                    ->default('_self'),
                            ])
                            ->columns(3)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(5)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Menu'),
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.header_phone')
                                ->label('Numéro de téléphone')
                                ->tel()
                                ->placeholder('+212 809 899 589')
                                ->helperText('Affiché dans le header'),
                            Forms\Components\TextInput::make('settings.header_button_text')
                                ->label('Texte du bouton')
                                ->placeholder('Contactez-nous')
                                ->default('Contactez-nous'),
                        ])->columns(2),
                        Forms\Components\TextInput::make('settings.header_button_url')
                            ->label('URL du bouton header')
                            ->placeholder('/contact')
                            ->default('/contact'),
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
            ->modifyQueryUsing(fn ($query) => $query->where('category', 'header_hero'));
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
            'index' => Pages\ListHeaderHeros::route('/'),
            'edit' => Pages\EditHeaderHero::route('/{record}/edit'),
        ];
    }
}
