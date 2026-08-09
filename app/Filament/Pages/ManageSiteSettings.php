<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Website';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $title = 'Site Settings';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.manage-site-settings';

    /**
     * @var array<string, mixed>
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'site_title' => SiteSetting::get('site_title'),
            'default_meta_title' => SiteSetting::get('default_meta_title'),
            'default_meta_description' => SiteSetting::get('default_meta_description'),
            'footer_text' => SiteSetting::get('footer_text'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('General')
                    ->description('Website-level configuration. Leave a field blank to fall back to the application default.')
                    ->schema([
                        TextInput::make('site_title')
                            ->maxLength(255)
                            ->helperText('Shown in the navigation bar and browser tab. Defaults to "'.config('app.name').'" when blank.'),
                        TextInput::make('footer_text')
                            ->maxLength(255)
                            ->helperText('Optional extra line shown in the site footer.'),
                    ]),

                Section::make('Default SEO')
                    ->description('Used on pages that do not set their own title or description.')
                    ->schema([
                        TextInput::make('default_meta_title')->maxLength(255),
                        Textarea::make('default_meta_description')->rows(3),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            SiteSetting::set($key, $value);
        }

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }
}
