<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:about-be20', function (): void {
    $this->info('BE20 Employee Portal is ready.');
})->purpose('Display the BE20 project status');
