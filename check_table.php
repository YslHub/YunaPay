<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->bootstrap();

$result = DB::select('DESCRIBE music_tracks');

foreach($result as $row) {

    echo $row->Field . ' ' . $row->Type . PHP_EOL;

}
