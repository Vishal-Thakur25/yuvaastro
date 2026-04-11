<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = \App\Models\UserModel\AstromallProduct::find(26);
if ($p) {
    echo "ID: " . $p->id . " HEX: " . bin2hex($p->productImage) . "\n";
}
