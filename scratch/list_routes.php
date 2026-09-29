<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== ALL GET ROUTES ===\n";
foreach(Illuminate\Support\Facades\Route::getRoutes() as $r) {
    if(in_array('GET', $r->methods())) {
        echo sprintf("%-35s -> /%s\n", $r->getName(), $r->uri());
    }
}
