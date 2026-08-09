<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExperienceResource\Pages;
use App\Models\Experience;
use App\Models\Person;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Academic Career';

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
                    ->default(fn () => (int) Experience::max('sort_order') + 1),

                TextInput::make('job_title')->required()->maxLength(255),
                TextInput::make('organization')->required()->maxLength(255),
                TextInput::make('department_or_unit')->maxLength(255),
                TextInput::make('location')->maxLength(255),
                TextInput::make('employment_type')->maxLength(255)
                    ->helperText('e.g. Full-time, Part-time, Contract'),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                Toggle::make('is_current')->default(false)->reactive(),
                Textarea::make('description')->rows(3)->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_title')->searchable(),
                Tables\Columns\TextColumn::make('organization')->searchable(),
                Tables\Columns\IconColumn::make('is_current')->boolean(),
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
            'index' => Pages\ListExperiences::route('/'),
            'create' => Pages\CreateExperience::route('/create'),
            'edit' => Pages\EditExperience::route('/{record}/edit'),
        ];
    }
}
