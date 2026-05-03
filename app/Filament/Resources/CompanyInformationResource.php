<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyInformationResource\Pages;
use App\Models\CompanyInformation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CompanyInformationResource extends Resource
{
    protected static ?string $model = CompanyInformation::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Company Information';

    protected static ?string $slug = 'company-information';

    protected static ?string $modelLabel = 'Company Information';

    protected static ?string $pluralModelLabel = 'Company Information';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Company details')
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('secondary_email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('secondary_phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('whatsapp_number')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('office_hours')
                            ->maxLength(255),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                        Forms\Components\Textarea::make('address')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Links')
                    ->schema([
                        Forms\Components\TextInput::make('map_url')
                            ->url()
                            ->maxLength(2048),
                        Forms\Components\TextInput::make('website_url')
                            ->url()
                            ->maxLength(2048),
                        Forms\Components\TextInput::make('facebook_url')
                            ->url()
                            ->maxLength(2048),
                        Forms\Components\TextInput::make('instagram_url')
                            ->url()
                            ->maxLength(2048),
                        Forms\Components\TextInput::make('twitter_url')
                            ->url()
                            ->maxLength(2048),
                        Forms\Components\TextInput::make('linkedin_url')
                            ->url()
                            ->maxLength(2048),
                        Forms\Components\TextInput::make('youtube_url')
                            ->url()
                            ->maxLength(2048),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Company information'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable()
                    ->placeholder('No email'),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->copyable()
                    ->placeholder('No phone'),
                Tables\Columns\TextColumn::make('address')
                    ->limit(40)
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanyInformation::route('/'),
            'create' => Pages\CreateCompanyInformation::route('/create'),
            'edit' => Pages\EditCompanyInformation::route('/{record}/edit'),
        ];
    }
}
