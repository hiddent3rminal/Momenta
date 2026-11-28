<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment('Create a little space for the moments that matter.');
})->purpose('Display a Momenta-inspired message');
