<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('make:module {name}', function (string $name) {
  
    $this->call('make:model', [
        'name' => $name,
        '--migration' => true,
        '--controller' => true,
        '--resource' => true,
    ]);

    $this->info('Report model, migration, and controller created successfully');
})->purpose('Generate the Report model, migration, and controller');