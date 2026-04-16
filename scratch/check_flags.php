<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$flags = ['zegoAppId', 'zegoServerSecret', 'AgoraAppId'];
foreach ($flags as $flag) {
    $val = DB::table('systemflag')->where('name', $flag)->value('value');
    echo "$flag: " . ($val ? "FOUND" : "MISSING") . " ($val)\n";
}

$call = DB::table('callrequest')->orderBy('id', 'desc')->first();
if ($call) {
    echo "Latest Call ID: " . $call->id . "\n";
    echo "Call Method: " . $call->call_method . "\n";
    echo "Channel Name: " . $call->channelName . "\n";
}
