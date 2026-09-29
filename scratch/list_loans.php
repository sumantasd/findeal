<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== LOAN CATEGORIES ===\n";
foreach(App\Models\LoanCategory::all() as $c) {
    echo "ID: {$c->id} | Name: {$c->name} | Slug: {$c->slug}\n";
}

echo "\n=== LOAN PRODUCTS ===\n";
foreach(App\Models\LoanProduct::all() as $p) {
    echo "ID: {$p->id} | Name: {$p->name} | Slug: {$p->slug}\n";
}
