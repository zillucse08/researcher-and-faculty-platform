<?php

namespace App\Filament\Resources;

use App\Enums\ContentStatus;
use App\Filament\Resources\NewsPostResource\Pages;
use App\Filament\Support\FilamentMediaResolver;
use App\Models\NewsPost;
use App\Models\Person;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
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

class NewsPostResource extends Resource
{
    protected static ?string $model = NewsPost::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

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

                Section::make('Basic Information')
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                        TextInput::make('slug')
                            ->maxLength(255)
                            ->helperText('Leave blank to auto-generate from the title.'),
                        TextInput::make('news_type')->maxLength(255)
                            ->helperText('e.g. New publication, Award, Conference participation'),
                        Textarea::make('excerpt')->rows(2)->columnSpanFull(),
                        Textarea::make('content')->rows(8)->required()->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Image')
                    ->schema([
                        FileUpload::make('featured_image_path')
                            ->label('Featured image')
                            ->image()
                            ->imageEditor()
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory('news')
                            ->getUploadedFileUsing(FilamentMediaResolver::resolve(...)),
                    ]),

                Section::make('Publishing Options')
                    ->schema([
                        Select::make('status')
                            ->options(ContentStatus::class)
                            ->default(ContentStatus::Draft)
                            ->required(),
                        DateTimePicker::make('published_at'),
                        Toggle::make('is_featured')->default(false),
                    ])
                    ->columns(3),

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
                Tables\Columns\TextColumn::make('news_type'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('published_at')->dateTime()->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(ContentStatus::class),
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
            'index' => Pages\ListNewsPosts::route('/'),
            'create' => Pages\CreateNewsPost::route('/create'),
            'edit' => Pages\EditNewsPost::route('/{record}/edit'),
        ];
    }
}
