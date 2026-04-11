<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = \App\Models\UserModel\AstromallProduct::take(5)->get();
foreach ($products as $p) {
    echo "ID: {$p->id}, Image: {$p->productImage}\n";
}
