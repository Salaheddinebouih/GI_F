<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FooterResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3-bottom-left';
    
    protected static ?string $navigationLabel = 'Footer';
    
    protected static ?string $modelLabel = 'Footer';

    protected static ?string $navigationGroup = 'Pages';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('category')
                    ->default('footer'),
                    
                Forms\Components\Section::make('Logo et Description')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.footer_logo')
                            ->label('Logo du footer')
                            ->image()
                            ->disk('public')
                            ->directory('logos')
                            ->visibility('public')
                            ->maxSize(2048),
                    ]),
                    
                Forms\Components\Section::make('Produits et services')
                    ->schema([
                        Forms\Components\TextInput::make('settings.footer_products_title')
                            ->label('Titre de la colonne')
                            ->default('Produits et services'),
                        Forms\Components\Repeater::make('settings.footer_products_links')
                            ->label('Liens Produits et services')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre')
                                    ->placeholder('Installation centrale solaire'),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->placeholder('/produits/installation-centrale-solaire'),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(5)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Lien'),
                    ]),
                    
                Forms\Components\Section::make('Contact et Support')
                    ->schema([
                        Forms\Components\TextInput::make('settings.footer_contact_title')
                            ->label('Titre de la colonne')
                            ->default('Contact et Support'),
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.footer_email')
                                ->label('Email')
                                ->email()
                                ->placeholder('contact@gienergy.ma'),
                            Forms\Components\TextInput::make('settings.footer_phone')
                                ->label('Téléphone')
                                ->tel()
                                ->placeholder('+212 5 22 94 94 94'),
                        ])->columns(2),
                    ]),
                    
                Forms\Components\Section::make('À propos de nous')
                    ->schema([
                        Forms\Components\TextInput::make('settings.footer_about_title')
                            ->label('Titre de la colonne')
                            ->default('À propos de nous'),
                        Forms\Components\Repeater::make('settings.footer_about_links')
                            ->label('Liens À propos')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre')
                                    ->placeholder('Qui sommes nous'),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->placeholder('/qui-sommes-nous'),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(4)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Lien'),
                    ]),
                    
                Forms\Components\Section::make('Presse et Média')
                    ->schema([
                        Forms\Components\TextInput::make('settings.footer_press_title')
                            ->label('Titre de la colonne')
                            ->default('Presse et Média'),
                        Forms\Components\Repeater::make('settings.footer_press_links')
                            ->label('Liens Presse')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre')
                                    ->placeholder('Articles'),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->placeholder('/articles'),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(1)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Lien'),
                        Forms\Components\Repeater::make('settings.footer_social')
                            ->label('Réseaux sociaux')
                            ->schema([
                                Forms\Components\Select::make('platform')
                                    ->label('Plateforme')
                                    ->options([
                                        'facebook' => 'Facebook',
                                        'twitter' => 'Twitter/X',
                                        'instagram' => 'Instagram',
                                        'linkedin' => 'LinkedIn',
                                        'youtube' => 'YouTube',
                                    ]),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(3)
                            ->itemLabel(fn (array $state): ?string => $state['platform'] ?? 'Réseau social'),
                    ]),
                    
                Forms\Components\Section::make('Copyright')
                    ->schema([
                        Forms\Components\TextInput::make('settings.footer_copyright')
                            ->label('Texte de copyright')
                            ->default('© 2026 Gi Energy. Tous droits réservés.')
                            ->placeholder('© 2026 Gi Energy. Tous droits réservés.'),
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
            ->modifyQueryUsing(fn ($query) => $query->where('category', 'footer'));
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
            'index' => Pages\ListFooters::route('/'),
            'edit' => Pages\EditFooter::route('/{record}/edit'),
        ];
    }
}
