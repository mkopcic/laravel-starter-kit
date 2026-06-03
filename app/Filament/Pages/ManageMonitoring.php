<?php

namespace App\Filament\Pages;

use App\Settings\MonitoringSettings;
use BackedEnum;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageMonitoring extends Page
{
    protected string $view = 'filament.pages.manage-monitoring';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?string $navigationLabel = 'Monitoring';

    protected static ?string $title = 'Monitoring Settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(MonitoringSettings::class);

        $this->form->fill([
            'telescope' => $settings->telescope,
            'pulse' => $settings->pulse,
            'horizon' => $settings->horizon,
            'logViewer' => $settings->logViewer,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Monitoring tools')
                    ->description('Enable or disable the developer monitoring tools bundled with this starter kit. Disabling a tool hides it from the sidebar and blocks access for everyone.')
                    ->schema([
                        Toggle::make('telescope')
                            ->label('Telescope')
                            ->helperText('Requests, queries, jobs, mail and exceptions inspector.'),
                        Toggle::make('pulse')
                            ->label('Pulse')
                            ->helperText('Real-time application metrics dashboard.'),
                        Toggle::make('horizon')
                            ->label('Horizon')
                            ->helperText('Redis queue monitoring and management.'),
                        Toggle::make('logViewer')
                            ->label('Log Viewer')
                            ->helperText('Browse and search application log files.'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = app(MonitoringSettings::class);
        $settings->telescope = (bool) $data['telescope'];
        $settings->pulse = (bool) $data['pulse'];
        $settings->horizon = (bool) $data['horizon'];
        $settings->logViewer = (bool) $data['logViewer'];
        $settings->save();

        Notification::make()
            ->success()
            ->title('Monitoring settings saved')
            ->send();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('settings.manage') ?? false;
    }
}
