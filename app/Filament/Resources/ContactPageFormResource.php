<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactPageFormResource\Pages;
use App\Models\ContactPageForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ContactPageFormResource extends Resource
{
    protected static ?string $model = ContactPageForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Contact Messages';

    protected static ?string $slug = 'contact-messages';

    protected static ?string $modelLabel = 'Contact Message';

    protected static ?string $pluralModelLabel = 'Contact Messages';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Submitted details')
                    ->schema([
                        Forms\Components\TextInput::make('full_name')
                            ->disabled(),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->disabled(),
                        Forms\Components\TextInput::make('phone_number')
                            ->disabled(),
                        Forms\Components\Select::make('status')
                            ->options(ContactPageForm::STATUSES)
                            ->native(false)
                            ->required(),
                        Forms\Components\Textarea::make('message')
                            ->rows(5)
                            ->disabled()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Admin notes')
                    ->schema([
                        Forms\Components\Textarea::make('admin_notes')
                            ->rows(5)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('ip_address')
                            ->label('IP address')
                            ->disabled(),
                        Forms\Components\Textarea::make('user_agent')
                            ->disabled()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Submitted details')
                    ->schema([
                        Infolists\Components\TextEntry::make('full_name')
                            ->label('Name'),
                        Infolists\Components\TextEntry::make('email')
                            ->copyable(),
                        Infolists\Components\TextEntry::make('phone_number')
                            ->copyable(),
                        Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => ContactPageForm::STATUSES[$state] ?? ucfirst($state))
                            ->color(fn (string $state): string => match ($state) {
                                ContactPageForm::STATUS_NEW => 'warning',
                                ContactPageForm::STATUS_CONTACTED => 'info',
                                ContactPageForm::STATUS_CLOSED => 'success',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('message')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Infolists\Components\Section::make('Admin details')
                    ->schema([
                        Infolists\Components\TextEntry::make('admin_notes')
                            ->placeholder('No notes yet.')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('ip_address')
                            ->label('IP address')
                            ->placeholder('Not recorded.'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('phone_number')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ContactPageForm::STATUSES[$state] ?? ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        ContactPageForm::STATUS_NEW => 'warning',
                        ContactPageForm::STATUS_CONTACTED => 'info',
                        ContactPageForm::STATUS_CLOSED => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('message')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(ContactPageForm::STATUSES),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->latest();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactPageForms::route('/'),
            'view' => Pages\ViewContactPageForm::route('/{record}'),
            'edit' => Pages\EditContactPageForm::route('/{record}/edit'),
        ];
    }
}
