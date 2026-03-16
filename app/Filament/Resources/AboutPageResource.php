<?php

namespace App\Filament\Resources;

use App\Filament\Components\IconSelect;
use App\Filament\Resources\AboutPageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AboutPageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    
    protected static ?string $navigationLabel = 'Qui sommes-nous';
    
    protected static ?string $modelLabel = 'Qui sommes-nous';

    protected static ?string $navigationGroup = 'Pages';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('category')
                    ->default('about'),
                    
                // Section Principale avec Background
                Forms\Components\Section::make('Section Principale')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.about_background_image')
                            ->label('Image de fond')
                            ->image()
                            ->disk('public')
                            ->directory('about/backgrounds')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->helperText('Image de fond pour la section "Qui sommes-nous"'),
                        Forms\Components\TextInput::make('settings.about_title')
                            ->label('Titre de la section'),
                        Forms\Components\Textarea::make('settings.about_content')
                            ->label('Contenu')
                            ->rows(6)
                            ->columnSpanFull(),
                    ]),

                // Section Cartes
                Forms\Components\Section::make('Cartes')
                    ->schema([
                        Forms\Components\Repeater::make('settings.about_cards')
                            ->label('Cartes "Qui sommes-nous"')
                            ->schema([
                                IconSelect::create('icon'),
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre'),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->rows(4),
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(3)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Carte'),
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
            ->modifyQueryUsing(fn ($query) => $query->where('category', 'about'));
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
            'index' => Pages\ListAboutPages::route('/'),
            'edit' => Pages\EditAboutPage::route('/{record}/edit'),
        ];
    }
}
