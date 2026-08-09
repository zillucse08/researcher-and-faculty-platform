<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseResource\Pages;
use App\Models\Course;
use App\Models\Person;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?string $navigationGroup = 'Teaching';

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
                    ->default(fn () => (int) Course::max('sort_order') + 1),

                TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                TextInput::make('course_code')->maxLength(255),
                TextInput::make('institution')->maxLength(255),
                TextInput::make('department')->maxLength(255),
                TextInput::make('academic_level')->maxLength(255)
                    ->helperText('e.g. Undergraduate, Graduate'),
                TextInput::make('semester')->maxLength(255),
                TextInput::make('year')->numeric()->minValue(1900)->maxValue(2100),
                TextInput::make('resource_url')->url()->maxLength(255),
                Toggle::make('is_current')->default(false),
                Textarea::make('description')->rows(3)->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('course_code'),
                Tables\Columns\TextColumn::make('institution'),
                Tables\Columns\TextColumn::make('semester'),
                Tables\Columns\TextColumn::make('year'),
                Tables\Columns\IconColumn::make('is_current')->boolean(),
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
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
        ];
    }
}
