<?php

use App\Settings\GeneralSettings;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Reddit Lead Gen: schedule scraping based on settings
try {
    $interval = app(GeneralSettings::class)->scrape_interval_minutes;
} catch (\Throwable) {
    $interval = 30;
}

Schedule::command('app:scrape-reddit')->cron("*/{$interval} * * * *");
