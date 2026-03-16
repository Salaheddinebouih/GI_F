<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomPageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomPageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-plus';
    
    protected static ?string $navigationLabel = 'Créer une nouvelle page';
    
    protected static ?string $modelLabel = 'Nouvelle page';
    
    protected static ?string $pluralModelLabel = 'Nouvelles pages';

    protected static ?string $navigationGroup = 'Pages';
    
    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations de la page')
                    ->schema([
                        Forms\Components\TextInput::make('category')
                            ->label('Nom/Identifiant de la page')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->helperText('Identifiant unique pour cette page (ex: page-promotions, page-equipe, etc.)')
                            ->placeholder('page-promotions')
                            ->alphaDash()
                            ->maxLength(255),
                    ]),
                    
                Forms\Components\Section::make('Images et Médias')
                    ->description('Ajoutez des images pour votre page')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.background_image')
                            ->label('Image de fond principale')
                            ->image()
                            ->disk('public')
                            ->directory('custom-pages/backgrounds')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->helperText('Image de fond pour la page'),
                        Forms\Components\FileUpload::make('settings.logo_image')
                            ->label('Logo ou image principale')
                            ->image()
                            ->disk('public')
                            ->directory('custom-pages/logos')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->helperText('Logo ou image principale de la page'),
                        Forms\Components\Repeater::make('settings.gallery_images')
                            ->label('Galerie d\'images')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('custom-pages/gallery')
                                    ->visibility('public')
                                    ->maxSize(2048),
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre de l\'image'),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->rows(2),
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Image'),
                    ])
                    ->collapsible()
                    ->collapsed(),
                    
                Forms\Components\Section::make('Contenu Texte')
                    ->description('Titres, sous-titres et descriptions')
                    ->schema([
                        Forms\Components\TextInput::make('settings.page_title')
                            ->label('Titre principal de la page')
                            ->placeholder('Titre de votre page')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('settings.subtitle')
                            ->label('Sous-titre')
                            ->placeholder('Sous-titre ou slogan'),
                        Forms\Components\Textarea::make('settings.description')
                            ->label('Description principale')
                            ->rows(4)
                            ->placeholder('Description de votre page')
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('settings.rich_content')
                            ->label('Contenu riche (HTML)')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'link',
                                'heading',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'codeBlock',
                            ])
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),
                    
                Forms\Components\Section::make('Sections Répétables')
                    ->description('Ajoutez des sections avec cartes, articles, etc.')
                    ->schema([
                        Forms\Components\Repeater::make('settings.content_cards')
                            ->label('Cartes de contenu')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('custom-pages/cards')
                                    ->visibility('public')
                                    ->maxSize(2048),
                                Forms\Components\TextInput::make('icon')
                                    ->label('Icône (heroicon)')
                                    ->placeholder('heroicon-o-star')
                                    ->helperText('Ex: heroicon-o-star, heroicon-o-heart, heroicon-o-sparkles'),
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre')
                                    ->required(),
                                Forms\Components\TextInput::make('subtitle')
                                    ->label('Sous-titre'),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->rows(3),
                                Forms\Components\TextInput::make('button_text')
                                    ->label('Texte du bouton'),
                                Forms\Components\TextInput::make('button_url')
                                    ->label('URL du bouton')
                                    ->url(),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Carte'),
                        
                        Forms\Components\Repeater::make('settings.features_list')
                            ->label('Liste de fonctionnalités/services')
                            ->schema([
                                Forms\Components\TextInput::make('icon')
                                    ->label('Icône')
                                    ->placeholder('heroicon-o-check-circle'),
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre')
                                    ->required(),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->rows(2),
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Fonctionnalité'),
                        
                        Forms\Components\Repeater::make('settings.team_members')
                            ->label('Membres de l\'équipe')
                            ->schema([
                                Forms\Components\FileUpload::make('photo')
                                    ->label('Photo')
                                    ->image()
                                    ->disk('public')
                                    ->directory('custom-pages/team')
                                    ->visibility('public')
                                    ->maxSize(1024)
                                    ->avatar()
                                    ->imageEditor()
                                    ->circleCropper(),
                                Forms\Components\TextInput::make('name')
                                    ->label('Nom')
                                    ->required(),
                                Forms\Components\TextInput::make('position')
                                    ->label('Poste/Fonction'),
                                Forms\Components\Textarea::make('bio')
                                    ->label('Biographie')
                                    ->rows(3),
                                Forms\Components\TextInput::make('email')
                                    ->label('Email')
                                    ->email(),
                                Forms\Components\TextInput::make('phone')
                                    ->label('Téléphone')
                                    ->tel(),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? 'Membre'),
                    ])
                    ->collapsible()
                    ->collapsed(),
                    
                Forms\Components\Section::make('Statistiques et Chiffres')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.stats_background')
                            ->label('Image de fond pour les statistiques')
                            ->image()
                            ->disk('public')
                            ->directory('custom-pages/stats')
                            ->visibility('public')
                            ->maxSize(4096),
                        Forms\Components\Repeater::make('settings.statistics')
                            ->label('Statistiques')
                            ->schema([
                                Forms\Components\TextInput::make('value')
                                    ->label('Valeur')
                                    ->placeholder('100+')
                                    ->required(),
                                Forms\Components\TextInput::make('label')
                                    ->label('Libellé')
                                    ->placeholder('Clients satisfaits')
                                    ->required(),
                                Forms\Components\TextInput::make('icon')
                                    ->label('Icône')
                                    ->placeholder('heroicon-o-users'),
                            ])
                            ->columns(3)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Statistique'),
                    ])
                    ->collapsible()
                    ->collapsed(),
                    
                Forms\Components\Section::make('Boutons et Liens')
                    ->schema([
                        Forms\Components\Repeater::make('settings.buttons')
                            ->label('Boutons d\'action')
                            ->schema([
                                Forms\Components\TextInput::make('text')
                                    ->label('Texte du bouton')
                                    ->required(),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->url()
                                    ->required(),
                                Forms\Components\Select::make('style')
                                    ->label('Style')
                                    ->options([
                                        'primary' => 'Principal',
                                        'secondary' => 'Secondaire',
                                        'outline' => 'Contour',
                                        'text' => 'Texte simple',
                                    ])
                                    ->default('primary'),
                                Forms\Components\Select::make('target')
                                    ->label('Ouvrir dans')
                                    ->options([
                                        '_self' => 'Même fenêtre',
                                        '_blank' => 'Nouvelle fenêtre',
                                    ])
                                    ->default('_self'),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['text'] ?? 'Bouton'),
                        
                        Forms\Components\Repeater::make('settings.links')
                            ->label('Liens')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre')
                                    ->required(),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->url()
                                    ->required(),
                            ])
                            ->columns(2)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Lien'),
                    ])
                    ->collapsible()
                    ->collapsed(),
                    
                Forms\Components\Section::make('Paramètres SEO')
                    ->schema([
                        Forms\Components\TextInput::make('settings.meta_title')
                            ->label('Titre SEO (Meta Title)')
                            ->maxLength(60)
                            ->helperText('Maximum 60 caractères'),
                        Forms\Components\Textarea::make('settings.meta_description')
                            ->label('Description SEO (Meta Description)')
                            ->rows(2)
                            ->maxLength(160)
                            ->helperText('Maximum 160 caractères'),
                        Forms\Components\TagsInput::make('settings.meta_keywords')
                            ->label('Mots-clés SEO')
                            ->separator(',')
                            ->helperText('Appuyez sur Entrée après chaque mot-clé'),
                    ])
                    ->collapsible()
                    ->collapsed(),
                    
                Forms\Components\Section::make('Paramètres Avancés')
                    ->schema([
                        Forms\Components\Toggle::make('settings.is_active')
                            ->label('Page active')
                            ->default(true)
                            ->helperText('Activer ou désactiver cette page'),
                        Forms\Components\DateTimePicker::make('settings.publish_date')
                            ->label('Date de publication')
                            ->helperText('Date de mise en ligne de la page'),
                        Forms\Components\KeyValue::make('settings.custom_fields')
                            ->label('Champs personnalisés supplémentaires')
                            ->keyLabel('Nom du champ')
                            ->valueLabel('Valeur')
                            ->reorderable()
                            ->addActionLabel('Ajouter un champ'),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category')
                    ->label('Identifiant')
                    ->searchable()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créée le')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Modifiée le')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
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
            ->modifyQueryUsing(fn ($query) => $query->whereNotIn('category', [
                'header_hero',
                'home',
                'about',
                'solutions',
                'projects',
                'news',
                'contact',
                'footer'
            ]));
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
            'index' => Pages\ListCustomPages::route('/'),
            'create' => Pages\CreateCustomPage::route('/create'),
            'edit' => Pages\EditCustomPage::route('/{record}/edit'),
        ];
    }
}
