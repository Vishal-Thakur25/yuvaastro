<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$rows = Illuminate\Support\Facades\DB::table('systemflag')
    ->whereIn('name', [
        'storege_provider',
        'AWSAccessKey',
        'AWSSecretKey',
        'AWSDefaultRegion',
        'AWSBucket',
        'AWSUsePathStyleEndpoint',
    ])
    ->select('name', 'value', 'isActive', 'isDelete')
    ->orderBy('name')
    ->get();

foreach ($rows as $row) {
    echo $row->name . ' => ' . $row->value . ' | active=' . $row->isActive . ' | delete=' . $row->isDelete . PHP_EOL;
}
