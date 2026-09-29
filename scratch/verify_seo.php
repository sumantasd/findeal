<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$slugs = [
    'personal-loan',
    'business-loan',
    'home-loan',
    'loan-against-property',
    'car-loan',
    'doctor-loan',
    'micro-loan',
    'commercial-loan',
    'msme-loan',
    'working-capital-loan',
    'professional-loan',
    'mortgage-loan',
    'gold-loan',
    'loan-against-securities',
    'used-car-loan',
    'commercial-vehicle-loan',
    'two-wheeler-loan',
    'education-loan',
    'debt-consolidation-loan',
    'loan-against-fd'
];

$passed = 0;
$failed = 0;

echo "=== VERIFYING PREMIUM SEO CONTENT SECTION ON ALL LOAN PAGES ===\n\n";

foreach ($slugs as $slug) {
    try {
        $controller = new App\Http\Controllers\PublicController();
        $response = $controller->productPage($slug);
        
        if ($response instanceof \Illuminate\View\View) {
            $html = $response->render();
            $hasSeoSection = strpos($html, 'id="loan-seo-section"') !== false;
            $hasOldListing = strpos($html, 'CURATED OFFERS') !== false && strpos($html, 'Available ') !== false;

            if ($hasSeoSection && !$hasOldListing) {
                echo "[PASS] /loans/{$slug} - Premium SEO Section rendered, Old listing section successfully replaced.\n";
                $passed++;
            } else {
                echo "[FAIL] /loans/{$slug} - SEO section missing or old listing still present.\n";
                $failed++;
            }
        } else {
            echo "[FAIL] /loans/{$slug} - Did not return a view response.\n";
            $failed++;
        }
    } catch (\Throwable $e) {
        echo "[FAIL] /loans/{$slug} - Exception: {$e->getMessage()}\n";
        $failed++;
    }
}

echo "\n----------------------------------------\n";
echo "SUMMARY: {$passed} Passed, {$failed} Failed out of " . count($slugs) . " pages.\n";
echo "----------------------------------------\n";

if ($failed > 0) {
    exit(1);
}
