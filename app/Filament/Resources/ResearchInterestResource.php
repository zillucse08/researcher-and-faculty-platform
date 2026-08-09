<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResearchInterestResource\Pages;
use App\Models\Person;
use App\Models\ResearchInterest;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ResearchInterestResource extends Resource
{
    protected static ?string $model = ResearchInterest::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';

    protected static ?string $navigationGroup = 'Research';

    protected static ?int $navigationSort = 1;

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
                    ->default(fn () => (int) ResearchInterest::max('sort_order') + 1),

                TextInput::make('name')->required()->maxLength(255),
                TextInput::make('slug')->maxLength(255)
                    ->helperText('Leave blank to auto-generate from the name.'),
                TextInput::make('summary')->maxLength(255),
                Textarea::make('description')->rows(4)->columnSpanFull(),
                Toggle::make('is_featured')->default(false),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('summary')->limit(50),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_featured'),
            ])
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
            'index' => Pages\ListResearchInterests::route('/'),
            'create' => Pages\CreateResearchInterest::route('/create'),
            'edit' => Pages\EditResearchInterest::route('/{record}/edit'),
        ];
    }
}
