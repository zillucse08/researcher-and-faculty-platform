<?php

namespace App\Filament\Resources;

use App\Enums\ProjectStatus;
use App\Filament\Resources\ResearchProjectResource\Pages;
use App\Filament\Resources\ResearchProjectResource\RelationManagers;
use App\Models\Person;
use App\Models\ResearchProject;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ResearchProjectResource extends Resource
{
    protected static ?string $model = ResearchProject::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationGroup = 'Research';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordRouteKeyName = 'id';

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
                    ->default(fn () => (int) ResearchProject::max('sort_order') + 1),

                Section::make('Basic Information')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->maxLength(255)
                            ->helperText('Leave blank to auto-generate from the title.'),
                        TextInput::make('research_area')->maxLength(255),
                        TextInput::make('role')->maxLength(255)
                            ->helperText('e.g. Principal Investigator'),
                        Textarea::make('summary')->rows(2)->columnSpanFull(),
                        Textarea::make('description')->rows(5)->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Funding & Institution')
                    ->schema([
                        TextInput::make('institution')->maxLength(255),
                        TextInput::make('funding_organization')->maxLength(255),
                        Textarea::make('funding_information')->rows(2)->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Timeline & Status')
                    ->schema([
                        DatePicker::make('start_date'),
                        DatePicker::make('end_date'),
                        Select::make('status')
                            ->options(ProjectStatus::class)
                            ->default(ProjectStatus::Planned)
                            ->required(),
                    ])
                    ->columns(3),

                Section::make('Outcomes & Links')
                    ->schema([
                        Textarea::make('outcomes')->rows(3)->columnSpanFull(),
                        TextInput::make('external_url')->url()->maxLength(255),
                    ]),

                Section::make('Publishing Options')
                    ->schema([
                        Toggle::make('is_featured')->default(false),
                    ]),

                Section::make('SEO')
                    ->schema([
                        TextInput::make('meta_title')->maxLength(255),
                        TextInput::make('meta_description')->maxLength(255),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->limit(60),
                Tables\Columns\TextColumn::make('research_area'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('start_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('end_date')->date()->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(ProjectStatus::class),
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

    public static function getRelations(): array
    {
        return [
            RelationManagers\PublicationsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResearchProjects::route('/'),
            'create' => Pages\CreateResearchProject::route('/create'),
            'edit' => Pages\EditResearchProject::route('/{record}/edit'),
        ];
    }
}
