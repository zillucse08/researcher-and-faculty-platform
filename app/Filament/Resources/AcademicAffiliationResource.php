<?php

namespace App\Filament\Resources;

use App\Enums\AffiliationType;
use App\Filament\Resources\AcademicAffiliationResource\Pages;
use App\Models\AcademicAffiliation;
use App\Models\Person;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AcademicAffiliationResource extends Resource
{
    protected static ?string $model = AcademicAffiliation::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationGroup = 'Profile';

    protected static ?string $navigationLabel = 'Academic Affiliations';

    protected static ?int $navigationSort = 2;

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
                    ->default(fn () => (int) AcademicAffiliation::max('sort_order') + 1),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->helperText('e.g. Associate Professor'),
                TextInput::make('organization')
                    ->required()
                    ->maxLength(255),
                TextInput::make('department_or_unit')
                    ->maxLength(255),
                Select::make('affiliation_type')
                    ->options(AffiliationType::class)
                    ->required(),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                Toggle::make('is_current')->default(false),
                Toggle::make('is_primary')
                    ->default(false)
                    ->helperText('Only one affiliation can be primary. Setting this will unset any other primary affiliation.'),
                TextInput::make('website_url')->url()->maxLength(255),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('organization')->searchable(),
                Tables\Columns\TextColumn::make('affiliation_type')->badge(),
                Tables\Columns\IconColumn::make('is_current')->boolean(),
                Tables\Columns\IconColumn::make('is_primary')->boolean(),
                Tables\Columns\TextColumn::make('start_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('end_date')->date()->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_current'),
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
            'index' => Pages\ListAcademicAffiliations::route('/'),
            'create' => Pages\CreateAcademicAffiliation::route('/create'),
            'edit' => Pages\EditAcademicAffiliation::route('/{record}/edit'),
        ];
    }
}
