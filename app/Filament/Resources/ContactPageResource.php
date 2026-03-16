<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactPageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactPageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    
    protected static ?string $navigationLabel = 'Contact';
    
    protected static ?string $modelLabel = 'Page Contact';

    protected static ?string $navigationGroup = 'Pages';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('category')
                    ->default('contact'),
                    
                // Section Principale avec Background
                Forms\Components\Section::make('Section Principale')
                    ->schema([
                        Forms\Components\FileUpload::make('settings.contact_background_image')
                            ->label('Image de fond')
                            ->image()
                            ->disk('public')
                            ->directory('contact/backgrounds')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->helperText('Image de fond pour la page contact'),
                        Forms\Components\TextInput::make('settings.contact_page_title')
                            ->label('Titre')
                            ->default('Contact'),
                        Forms\Components\Textarea::make('settings.contact_page_description')
                            ->label('Description')
                            ->rows(3)
                            ->placeholder('Décrivez la page contact')
                            ->helperText('Description affichée sous le titre'),
                    ]),

                // Section Nos bureaux
                Forms\Components\Section::make('Nos bureaux')
                    ->schema([
                        Forms\Components\TextInput::make('settings.contact_office_title')
                            ->label('Titre')
                            ->default('Nos bureaux'),
                        Forms\Components\Textarea::make('settings.contact_address')
                            ->label('Adresse')
                            ->rows(3)
                            ->placeholder('Immeuble Promoffice, Sidi Maarouf, Casablanca, Maroc')
                            ->helperText('Adresse complète du bureau'),
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.contact_phone')
                                ->label('Téléphone')
                                ->tel()
                                ->placeholder('+212 809 899 589'),
                            Forms\Components\TextInput::make('settings.contact_email')
                                ->label('Email')
                                ->email()
                                ->placeholder('contact@gienergy.ma'),
                        ])->columns(2),
                        Forms\Components\Textarea::make('settings.contact_map_embed')
                            ->label('Code d\'intégration Google Maps')
                            ->rows(3)
                            ->placeholder('<iframe src="..." ...></iframe>')
                            ->helperText('Copiez le code d\'intégration depuis Google Maps'),
                    ]),

                // Section Formulaire de contact
                Forms\Components\Section::make('Formulaire de contact')
                    ->schema([
                        Forms\Components\TextInput::make('settings.contact_form_title')
                            ->label('Titre du formulaire')
                            ->default('Envoyez-nous un message'),
                        Forms\Components\Textarea::make('settings.contact_form_description')
                            ->label('Description')
                            ->rows(2)
                            ->placeholder('Remplissez le formulaire ci-dessous pour nous contacter'),
                        Forms\Components\TextInput::make('settings.contact_form_button_text')
                            ->label('Texte du bouton')
                            ->default('Envoyer le message'),
                    ]),

                // Section Champs du formulaire
                Forms\Components\Section::make('Champs du formulaire')
                    ->schema([
                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.form_field_name_label')
                                ->label('Label "Nom complet"')
                                ->default('Nom complet *'),
                            Forms\Components\TextInput::make('settings.form_field_name_placeholder')
                                ->label('Placeholder "Nom complet"')
                                ->default('Votre nom'),
                        ])->columns(2),

                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.form_field_email_label')
                                ->label('Label "Email"')
                                ->default('Email *'),
                            Forms\Components\TextInput::make('settings.form_field_email_placeholder')
                                ->label('Placeholder "Email"')
                                ->default('votre@email.com'),
                        ])->columns(2),

                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.form_field_phone_label')
                                ->label('Label "Téléphone"')
                                ->default('Téléphone'),
                            Forms\Components\TextInput::make('settings.form_field_phone_placeholder')
                                ->label('Placeholder "Téléphone"')
                                ->default('+212 6XX XXX XXX'),
                        ])->columns(2),

                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.form_field_subject_label')
                                ->label('Label "Sujet"')
                                ->default('Sujet *'),
                            Forms\Components\TextInput::make('settings.form_field_subject_placeholder')
                                ->label('Placeholder "Sujet"')
                                ->default('Objet de votre message'),
                        ])->columns(2),

                        Forms\Components\Group::make([
                            Forms\Components\TextInput::make('settings.form_field_message_label')
                                ->label('Label "Message"')
                                ->default('Message *'),
                            Forms\Components\Textarea::make('settings.form_field_message_placeholder')
                                ->label('Placeholder "Message"')
                                ->rows(2)
                                ->default('Décrivez votre projet ou votre demande...'),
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
            ->modifyQueryUsing(fn ($query) => $query->where('category', 'contact'));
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
            'index' => Pages\ListContactPages::route('/'),
            'edit' => Pages\EditContactPage::route('/{record}/edit'),
        ];
    }
}
