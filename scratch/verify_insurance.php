<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$routesToTest = [
    'public.insurance' => [],
    'public.insurance.category' => [
        'individual-health',
        'family-health',
        'senior-citizen-health',
        'critical-illness',
        'personal-accident',
        'term-life',
        'savings-protection',
        'car-insurance',
        'two-wheeler-insurance',
        'commercial-vehicle-insurance',
        'travel-insurance',
        'home-insurance',
        'business-insurance',
    ]
];

$passed = 0;
$failed = 0;

echo "=== VERIFYING PREMIUM INSURANCE MAIN PAGE & ALL INNER CATEGORY PAGES ===\n\n";

// Test Main Page
try {
    $url = route('public.insurance');
    $req = Illuminate\Http\Request::create($url, 'GET');
    $response = $app->handle($req);
    $status = $response->getStatusCode();

    if ($status === 200) {
        echo "[PASS] Main Insurance Page -> {$url} (200 OK)\n";
        $passed++;
    } else {
        echo "[FAIL] Main Insurance Page -> {$url} (Status: {$status})\n";
        $failed++;
    }
} catch (\Throwable $e) {
    echo "[FAIL] Main Insurance Page - Exception: {$e->getMessage()}\n";
    $failed++;
}

// Test Inner Category Pages
foreach ($routesToTest['public.insurance.category'] as $catSlug) {
    try {
        $url = route('public.insurance.category', $catSlug);
        $req = Illuminate\Http\Request::create($url, 'GET');
        $response = $app->handle($req);
        $status = $response->getStatusCode();

        if ($status === 200) {
            echo "[PASS] Category '/insurance/{$catSlug}' -> (200 OK)\n";
            $passed++;
        } else {
            echo "[FAIL] Category '/insurance/{$catSlug}' -> (Status: {$status})\n";
            $failed++;
        }
    } catch (\Throwable $e) {
        echo "[FAIL] Category '/insurance/{$catSlug}' - Exception: {$e->getMessage()}\n";
        $failed++;
    }
}

echo "\n----------------------------------------\n";
echo "SUMMARY: {$passed} Passed, {$failed} Failed out of " . (count($routesToTest['public.insurance.category']) + 1) . " insurance pages.\n";
echo "----------------------------------------\n";

if ($failed > 0) {
    exit(1);
}
