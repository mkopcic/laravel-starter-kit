<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class MonitoringSettings extends Settings
{
    public bool $telescope;

    public bool $pulse;

    public bool $horizon;

    public bool $logViewer;

    public static function group(): string
    {
        return 'monitoring';
    }
}
