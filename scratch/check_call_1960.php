<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$callId = 1960; // From user's error log
$call = DB::table('callrequest')->where('id', $callId)->first();
if ($call) {
    echo "Call ID: " . $call->id . "\n";
    echo "Call Method: " . ($call->call_method ?: 'NULL') . "\n";
    echo "Call Status: " . ($call->callStatus ?: 'NULL') . "\n";
    echo "Channel Name: " . ($call->channelName ?: 'NULL') . "\n";
    echo "Updated At: " . ($call->updated_at ?: 'NULL') . "\n";
} else {
    echo "Call 1960 not found. Latest 5 calls:\n";
    $calls = DB::table('callrequest')->orderBy('id', 'desc')->limit(5)->get();
    foreach ($calls as $c) {
        echo "ID: {$c->id}, Method: " . ($c->call_method ?: 'NULL') . ", Status: {$c->callStatus}\n";
    }
}
