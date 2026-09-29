<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$routesToTest = [
    'home' => [],
    'public.product' => ['personal-loan'],
    'public.compare' => [],
    'public.credit-cards' => [],
    'public.credit-cards.offers' => [],
    'public.credit-cards.eligibility' => [],
    'public.compare-credit-cards' => [],
    'public.insurance' => [],
    'public.calculators' => [],
    'public.resources' => [],
    'public.about-us' => [],
    'public.mission-vision' => [],
    'public.team' => [],
    'public.why-choose-us' => [],
    'public.lending-partners' => [],
    'public.business-enquiry' => [],
    'public.careers' => [],
    'public.media-press' => [],
    'public.partner-with-us' => [],
    'public.contact' => [],
    'public.privacy-policy' => [],
    'public.terms-conditions' => [],
    'public.disclaimer' => [],
    'login' => [],
    'register' => [],
];

$passed = 0;
$failed = 0;

echo "=== VERIFYING WEBSITE-WIDE FOOTER ROUTES & LINK HEALTH ===\n\n";

foreach ($routesToTest as $routeName => $params) {
    try {
        $url = route($routeName, $params);
        $req = Illuminate\Http\Request::create($url, 'GET');
        $response = $app->handle($req);
        $status = $response->getStatusCode();

        if ($status === 200) {
            echo "[PASS] Route '{$routeName}' -> {$url} (200 OK)\n";
            $passed++;
        } else {
            echo "[FAIL] Route '{$routeName}' -> {$url} (Status: {$status})\n";
            $failed++;
        }
    } catch (\Throwable $e) {
        echo "[FAIL] Route '{$routeName}' - Exception: {$e->getMessage()}\n";
        $failed++;
    }
}

echo "\n----------------------------------------\n";
echo "SUMMARY: {$passed} Passed, {$failed} Failed out of " . count($routesToTest) . " routes.\n";
echo "----------------------------------------\n";

if ($failed > 0) {
    exit(1);
}
