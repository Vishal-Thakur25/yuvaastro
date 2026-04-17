<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = \App\Models\Product::orderBy('id', 'desc')->first();
if ($p) {
    echo "Product: " . $p->name . "\n";
    echo "Amount: " . $p->amount . "\n";
    echo "Raw Amount: " . $p->getRawOriginal('amount') . "\n";
    echo "Quantity Deals: " . json_encode($p->quantity_deals) . "\n";
} else {
    echo "No products found.\n";
}
