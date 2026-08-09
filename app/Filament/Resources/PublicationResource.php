<?php

namespace App\Filament\Resources;

use App\Enums\ContentStatus;
use App\Enums\PublicationType;
use App\Filament\Resources\PublicationResource\Pages;
use App\Filament\Support\FilamentMediaResolver;
use App\Models\Author;
use App\Models\Person;
use App\Models\Publication;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Research';

    protected static ?int $navigationSort = 2;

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
                    ->default(fn () => (int) Publication::max('sort_order') + 1),

                Section::make('Basic Information')
                    ->schema([
                        Select::make('publication_type')
                            ->options(PublicationType::class)
                            ->required(),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->maxLength(255)
                            ->helperText('Leave blank to auto-generate from the title.'),
                        Textarea::make('abstract')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Publication Details')
                    ->schema([
                        TextInput::make('journal_name')->maxLength(255),
                        TextInput::make('conference_name')->maxLength(255),
                        TextInput::make('publisher')->maxLength(255),
                        TextInput::make('volume')->maxLength(255),
                        TextInput::make('issue')->maxLength(255),
                        TextInput::make('pages')->maxLength(255),
                        DatePicker::make('publication_date'),
                        TextInput::make('publication_year')
                            ->numeric()
                            ->minValue(1900)
                            ->maxValue(2100)
                            ->helperText('Auto-filled from the publication date if left blank.'),
                    ])
                    ->columns(3),

                Section::make('Authors')
                    ->description('Search for an existing author or create a new one. Drag to reorder.')
                    ->schema([
                        Repeater::make('authors')
                            ->schema([
                                Select::make('author_id')
                                    ->label('Author')
                                    ->options(fn () => Author::query()->orderBy('display_name')->pluck('display_name', 'id'))
                                    ->searchable()
                                    ->required()
                                    ->createOptionForm([
                                        TextInput::make('display_name')->required()->maxLength(255),
                                        TextInput::make('given_name')->maxLength(255),
                                        TextInput::make('family_name')->maxLength(255),
                                        TextInput::make('orcid')->maxLength(255),
                                        TextInput::make('affiliation')->maxLength(255),
                                    ])
                                    ->createOptionUsing(fn (array $data) => Author::create($data)->id),
                                TextInput::make('author_role')
                                    ->label('Role')
                                    ->maxLength(255)
                                    ->helperText('e.g. First author'),
                                Toggle::make('is_corresponding')
                                    ->label('Corresponding author'),
                            ])
                            ->reorderable()
                            ->addActionLabel('Add author')
                            ->itemLabel(
                                fn (array $state): ?string => Author::find($state['author_id'] ?? null)?->display_name
                            )
                            ->collapsed()
                            ->columns(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Links & Files')
                    ->schema([
                        TextInput::make('doi')->maxLength(255),
                        TextInput::make('external_url')->url()->maxLength(255),
                        FileUpload::make('pdf_path')
                            ->label('PDF')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->disk('public')
                            ->directory('publications')
                            ->getUploadedFileUsing(FilamentMediaResolver::resolve(...)),
                        Textarea::make('citation_text')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Publishing Options')
                    ->schema([
                        Select::make('status')
                            ->options(ContentStatus::class)
                            ->default(ContentStatus::Draft)
                            ->required(),
                        Toggle::make('is_featured')->default(false),
                        Select::make('researchProjects')
                            ->relationship('researchProjects', 'title')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->helperText('Link this publication to related research projects, if any exist yet.'),
                    ])
                    ->columns(2),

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
                Tables\Columns\TextColumn::make('publication_type')->badge(),
                Tables\Columns\TextColumn::make('publication_year')->sortable(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
            ])
            ->defaultSort('publication_year', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('publication_type')
                    ->options(PublicationType::class),
                Tables\Filters\SelectFilter::make('status')
                    ->options(ContentStatus::class),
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
            'index' => Pages\ListPublications::route('/'),
            'create' => Pages\CreatePublication::route('/create'),
            'edit' => Pages\EditPublication::route('/{record}/edit'),
        ];
    }
}
