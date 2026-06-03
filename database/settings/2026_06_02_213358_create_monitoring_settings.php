<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('monitoring.telescope', true);
        $this->migrator->add('monitoring.pulse', true);
        $this->migrator->add('monitoring.horizon', true);
        $this->migrator->add('monitoring.logViewer', true);
    }

    public function down(): void
    {
        $this->migrator->delete('monitoring.telescope');
        $this->migrator->delete('monitoring.pulse');
        $this->migrator->delete('monitoring.horizon');
        $this->migrator->delete('monitoring.logViewer');
    }
};
