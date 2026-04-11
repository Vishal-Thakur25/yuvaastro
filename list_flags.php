<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$flags = \Illuminate\Support\Facades\DB::table('systemflag')->get();
foreach($flags as $flag) {
    echo $flag->name . " = " . $flag->value . "\n";
}
