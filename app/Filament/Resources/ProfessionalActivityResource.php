<?php

namespace App\Filament\Resources;

use App\Enums\ProfessionalActivityType;
use App\Filament\Resources\ProfessionalActivityResource\Pages;
use App\Models\Person;
use App\Models\ProfessionalActivity;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfessionalActivityResource extends Resource
{
    protected static ?string $model = ProfessionalActivity::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Academic Engagement';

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
                    ->default(fn () => (int) ProfessionalActivity::max('sort_order') + 1),

                Select::make('activity_type')
                    ->options(ProfessionalActivityType::class)
                    ->required(),
                TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('organization')->maxLength(255),
                TextInput::make('role')->maxLength(255),
                TextInput::make('location')->maxLength(255),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                DatePicker::make('event_date')
                    ->helperText('For one-off events such as an invited talk or workshop.'),
                TextInput::make('external_url')->url()->maxLength(255),
                Toggle::make('is_featured')->default(false),
                Textarea::make('description')->rows(3)->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->limit(60),
                Tables\Columns\TextColumn::make('activity_type')->badge(),
                Tables\Columns\TextColumn::make('organization'),
                Tables\Columns\TextColumn::make('event_date')->date()->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('activity_type')->options(ProfessionalActivityType::class),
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
            'index' => Pages\ListProfessionalActivities::route('/'),
            'create' => Pages\CreateProfessionalActivity::route('/create'),
            'edit' => Pages\EditProfessionalActivity::route('/{record}/edit'),
        ];
    }
}
