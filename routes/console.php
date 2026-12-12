<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('marketplace:info', function () { $this->info('AroundMarket is ready.'); })->purpose('Show marketplace status');
