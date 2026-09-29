<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$urls = [
    '/',
    '/loans/personal-loan',
    '/loans/home-loan',
    '/loans/business-loan',
    '/compare-loans',
    '/credit-cards',
    '/credit-cards/offers',
    '/credit-cards/eligibility',
    '/compare-credit-cards',
    '/insurance',
    '/calculators',
    '/resources',
    '/about-us',
    '/mission-vision',
    '/team',
    '/why-choose-us',
    '/lending-partners',
    '/business-enquiry',
    '/careers',
    '/media-press',
    '/become-loan-dsa',
    '/become-loan-agent',
    '/news-updates',
    '/contact',
    '/partner-with-us',
    '/privacy-policy',
    '/terms-conditions',
    '/disclaimer',
    '/login',
    '/register'
];

echo "DIAGNOSING ALL PUBLIC ROUTES:\n";
echo "============================";

$errors = [];
foreach ($urls as $url) {
    try {
        $request = Illuminate\Http\Request::create($url, 'GET');
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();
        
        if ($status === 200) {
            echo "\n[OK 200] $url";
        } else {
            echo "\n[FAIL $status] $url";
            $errors[] = "$url returned status $status";
        }
        $kernel->terminate($request, $response);
    } catch (\Throwable $e) {
        echo "\n[EXCEPT $url] " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
        $errors[] = "$url threw exception: " . $e->getMessage() . " (" . $e->getFile() . ":" . $e->getLine() . ")";
    }
}

echo "\n\nSUMMARY:\n";
if (empty($errors)) {
    echo "SUCCESS: All " . count($urls) . " routes loaded cleanly with HTTP 200 OK!\n";
} else {
    echo "ERRORS FOUND (" . count($errors) . "):\n";
    foreach ($errors as $err) {
        echo " - $err\n";
    }
}
