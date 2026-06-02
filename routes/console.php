<?php

use Illuminate\Support\Facades\Schedule;

// Daily backup
Schedule::command('backup:clean')->daily()->at('01:00');
Schedule::command('backup:run')->daily()->at('02:00');

// Health checks — run every minute, store results for Pulse widget
Schedule::command('health:check')->everyMinute();

// Horizon snapshot — required for Horizon metrics
Schedule::command('horizon:snapshot')->everyFiveMinutes();

// Telescope pruning — keep last 48h of entries
Schedule::command('telescope:prune --hours=48')->daily();
