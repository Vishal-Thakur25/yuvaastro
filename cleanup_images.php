<?php
include 'vendor/autoload.php';
$app = include_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\UserModel\AstromallProduct;
use App\Models\UserModel\ProductCategory;

echo "Cleaning AstromallProduct images...\n";
foreach (AstromallProduct::all() as $p) {
    if ($p->productImage) {
        $clean = str_replace(["\r", "\n", ' '], '', $p->productImage);
        if ($clean !== $p->productImage) {
            $p->productImage = $clean;
            $p->save();
            echo "Fixed ID: {$p->id}\n";
        }
    }
}

echo "Cleaning ProductCategory images...\n";
foreach (ProductCategory::all() as $c) {
    if ($c->categoryImage) {
        $clean = str_replace(["\r", "\n", ' '], '', $c->categoryImage);
        if ($clean !== $c->categoryImage) {
            $c->categoryImage = $clean;
            $c->save();
            echo "Fixed ID: {$c->id}\n";
        }
    }
}

echo "Done!\n";
