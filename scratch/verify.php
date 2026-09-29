<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- VERIFYING RENDERED BLADE VIEWS FOR ALL LOAN PAGES ---\n";

$slugs = [
    'personal-loan',
    'business-loan',
    'commercial-loan',
    'msme-loan',
    'working-capital-loan',
    'home-loan',
    'loan-against-property',
    'gold-loan',
    'car-loan',
    'used-car-loan',
    'commercial-vehicle-loan',
    'two-wheeler-loan',
    'education-loan',
    'debt-consolidation-loan',
    'professional-loan',
    'doctor-loan',
    'loan-against-securities',
    'loan-against-fd',
];

$successCount = 0;
$failCount = 0;

foreach ($slugs as $slug) {
    try {
        $response = $app->make('Illuminate\Contracts\Http\Kernel')->handle(
            Illuminate\Http\Request::create('/loans/' . $slug, 'GET')
        );
        $status = $response->getStatusCode();
        if ($status === 200) {
            echo "✅ Loan Page [/loans/{$slug}] rendered clean HTML (Status: 200, Length: " . strlen($response->getContent()) . " bytes)\n";
            $successCount++;
        } else {
            echo "❌ Loan Page [/loans/{$slug}] returned status {$status}\n";
            $failCount++;
        }
    } catch (\Throwable $e) {
        echo "❌ Error in [/loans/{$slug}]: " . $e->getMessage() . "\n";
        $failCount++;
    }
}

echo "\nSummary: {$successCount} passed, {$failCount} failed.\n";
