<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach (\App\Models\UserModel\AstromallProduct::all() as $p) {
    printf("ID: %d, Image: %s\n", $p->id, $p->productImage);
}
