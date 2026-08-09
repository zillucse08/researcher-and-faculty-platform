<?php

namespace App\Filament\Resources;

use App\Enums\ExternalProfilePlatform;
use App\Filament\Resources\ExternalProfileResource\Pages;
use App\Models\ExternalProfile;
use App\Models\Person;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExternalProfileResource extends Resource
{
    protected static ?string $model = ExternalProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationGroup = 'Profile';

    protected static ?string $navigationLabel = 'External Profiles';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return Person::owner() !== null;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('person_id')
                    ->default(fn () => Person::owner()?->id)
                    ->required(),
                Hidden::make('sort_order')
                    ->default(fn () => (int) ExternalProfile::max('sort_order') + 1),

                Select::make('platform')
                    ->options(ExternalProfilePlatform::class)
                    ->required(),
                TextInput::make('label')->maxLength(255)
                    ->helperText('Optional display label, otherwise the platform name is used.'),
                TextInput::make('url')->url()->required()->maxLength(255),
                TextInput::make('username')->maxLength(255),
                Toggle::make('is_visible')->default(true),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('platform')->badge(),
                Tables\Columns\TextColumn::make('label'),
                Tables\Columns\TextColumn::make('url')->limit(40),
                Tables\Columns\IconColumn::make('is_visible')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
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
            'index' => Pages\ListExternalProfiles::route('/'),
            'create' => Pages\CreateExternalProfile::route('/create'),
            'edit' => Pages\EditExternalProfile::route('/{record}/edit'),
        ];
    }
}
