<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$urls = [
    '/become-loan-dsa',
    '/become-loan-agent',
    '/partner-with-us',
    '/news-updates',
    '/about-us',
    '/mission-vision',
    '/team',
    '/why-choose-us',
    '/lending-partners',
    '/business-enquiry',
    '/careers',
    '/media-press'
];

echo "VERIFYING ALL COMPANY ROUTES & LINKS:\n";
echo "====================================\n";

$allPassed = true;
foreach ($urls as $url) {
    $request = Illuminate\Http\Request::create($url, 'GET');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    
    if ($status === 200) {
        echo "[SUCCESS 200] $url\n";
    } else {
        echo "[FAILED $status] $url\n";
        $allPassed = false;
    }
    $kernel->terminate($request, $response);
}

if ($allPassed) {
    echo "\nAll 12 Company routes returned HTTP 200 OK successfully!\n";
} else {
    echo "\nSome routes failed.\n";
}
