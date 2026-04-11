<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = \App\Models\UserModel\AstromallProduct::take(5)->get();
foreach ($products as $p) {
    echo "ID: " . $p->id . " JSON: " . json_encode($p->productImage) . " FULL_PATH: " . full_asset_path($p->productImage) . "\n";
}
