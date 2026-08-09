<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\HandlesMediaUploads;
use App\Filament\Support\FilamentMediaResolver;
use App\Models\Person;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageProfile extends Page implements HasForms
{
    use HandlesMediaUploads;
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Profile';

    protected static ?string $navigationLabel = 'Basic Information';

    protected static ?string $title = 'Basic Information';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.manage-profile';

    /**
     * @var array<string, mixed>
     */
    public ?array $data = [];

    public function mount(): void
    {
        $person = Person::owner();

        $this->form->fill([
            ...($person?->only([
                'first_name',
                'middle_name',
                'last_name',
                'display_name',
                'professional_title',
                'headline',
                'short_bio',
                'biography',
                'email',
                'phone',
                'office_location',
                'department_text',
                'website_url',
                'is_active',
            ]) ?? []),
            'profile_photo_path' => $person?->profilePhoto?->path,
            'cv_path' => $person?->cv?->path,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Identity')
                    ->description('This is the professional identity shown across the public website.')
                    ->schema([
                        TextInput::make('display_name')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Used publicly. Supports names that do not fit a simple first/last pattern.'),
                        TextInput::make('first_name')->maxLength(255),
                        TextInput::make('middle_name')->maxLength(255),
                        TextInput::make('last_name')->maxLength(255),
                        TextInput::make('professional_title')->maxLength(255)
                            ->helperText('e.g. Associate Professor of Computer Science'),
                        TextInput::make('headline')->maxLength(255)
                            ->helperText('Short line shown under the name on the homepage.'),
                        Toggle::make('is_active')->default(true),
                    ])
                    ->columns(2),

                Section::make('Biography')
                    ->schema([
                        Textarea::make('short_bio')->rows(3)->maxLength(500),
                        Textarea::make('biography')->rows(8),
                    ]),

                Section::make('Contact')
                    ->schema([
                        TextInput::make('email')->email()->maxLength(255),
                        TextInput::make('phone')->tel()->maxLength(255),
                        TextInput::make('office_location')->maxLength(255),
                        TextInput::make('department_text')->maxLength(255),
                        TextInput::make('website_url')->url()->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Photo & CV')
                    ->schema([
                        FileUpload::make('profile_photo_path')
                            ->label('Profile photo')
                            ->image()
                            ->imageEditor()
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory('people')
                            ->getUploadedFileUsing(FilamentMediaResolver::resolve(...)),
                        FileUpload::make('cv_path')
                            ->label('CV')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->disk('public')
                            ->directory('cv')
                            ->getUploadedFileUsing(FilamentMediaResolver::resolve(...)),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $person = Person::owner();

        $photoMedia = $this->syncMediaFromPath(
            $data['profile_photo_path'] ?? null,
            $person?->profilePhoto,
        );

        $cvMedia = $this->syncMediaFromPath(
            $data['cv_path'] ?? null,
            $person?->cv,
        );

        unset($data['profile_photo_path'], $data['cv_path']);
        $data['profile_photo_media_id'] = $photoMedia?->id;
        $data['cv_media_id'] = $cvMedia?->id;

        if ($person) {
            $person->update($data);
        } else {
            Person::create($data);
        }

        $this->mount();

        Notification::make()
            ->title('Profile saved')
            ->success()
            ->send();
    }
}
