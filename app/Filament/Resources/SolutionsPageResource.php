<?php

namespace App\Filament\Resources;

use App\Filament\Components\IconSelect;
use App\Filament\Resources\SolutionsPageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SolutionsPageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';
    
    protected static ?string $navigationLabel = 'Nos solutions';
    
    protected static ?string $modelLabel = 'Nos solutions';

    protected static ?string $navigationGroup = 'Pages';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('category')
                    ->default('solutions'),
                    
                // Section Principale avec Background
                Forms\Components\Section::make('Section Principale')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.solutions_background_image')
                            ->label('Image de fond')
                            ->image()
                            ->disk('public')
                            ->directory('solutions/backgrounds')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->helperText('Image de fond pour la section "Nos solutions"'),
                        Forms\Components\TextInput::make('settings.solutions_title')
                            ->label('Titre - Nos solutions'),
                        Forms\Components\Textarea::make('settings.solutions_description')
                            ->label('Description')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                // Section Cartes
                Forms\Components\Section::make('Cartes de solutions')
                    ->schema([
                        Forms\Components\Repeater::make('settings.solution_cards')
                            ->label('Cartes')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('Image')
                                    ->disk('public')
                                    ->directory('solutions')
                                    ->visibility('public')
                                    ->maxSize(2048),
                                IconSelect::create('icon'),
                                Forms\Components\TextInput::make('title')
                                    ->label('Titre'),
                                Forms\Components\Textarea::make('text')
                                    ->label('Texte')
                                    ->rows(2),
                                Forms\Components\Textarea::make('description')
                                    ->label('Description')
                                    ->rows(3),
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->collapsible()
                            ->cloneable()
                            ->defaultItems(3)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Solution'),
                    ]),

                // Section Finale
                Forms\Components\Section::make('Section Finale')
                    ->schema([
                        Forms\Components\TextInput::make('settings.solutions_footer_title')
                            ->label('Titre final'),
                        Forms\Components\Textarea::make('settings.solutions_footer_content')
                            ->label('Contenu final')
                            ->rows(4),
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.solutions_button_text')
                                ->label('Texte du bouton'),
                            Forms\Components\TextInput::make('settings.solutions_button_url')
                                ->label('URL du bouton')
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
            ->modifyQueryUsing(fn ($query) => $query->where('category', 'solutions'));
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
            'index' => Pages\ListSolutionsPages::route('/'),
            'edit' => Pages\EditSolutionsPage::route('/{record}/edit'),
        ];
    }
}
