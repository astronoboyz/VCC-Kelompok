<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment('Keep it simple.');
})->purpose('Display an inspiring quote');
