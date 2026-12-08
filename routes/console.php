<?php

use Illuminate\Support\Facades\Schedule;

/*
| Planificateur : ajoutez sur le serveur la tâche cron
|   * * * * * cd /chemin/vers/eduplan && php artisan schedule:run >> /dev/null 2>&1
*/

Schedule::command('eduplan:echeances')->dailyAt('08:00')->withoutOverlapping();
Schedule::command('eduplan:paiements')->everyTenMinutes()->withoutOverlapping();
Schedule::command('model:prune')->daily();
Schedule::call(fn () => \App\Models\CodeOtp::where('expire_le', '<', now()->subDay())->delete())->daily();
