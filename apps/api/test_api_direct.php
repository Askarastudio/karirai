<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');

$profileId = 10;

// Delete existing matches first
Illuminate\Support\Facades\DB::table('matches')->where('profile_id', $profileId)->delete();
echo "Deleted existing matches for profile $profileId\n\n";

$request = Illuminate\Http\Request::create("/api/v1/match/top/$profileId", 'GET');
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
echo "Content:\n";
$content = $response->getContent();
$data = json_decode($content, true);

echo "Matches count: " . count($data['matches'] ?? []) . "\n\n";

if (isset($data['matches']) && count($data['matches']) > 0) {
    echo "First match:\n";
    print_r($data['matches'][0]);
} else {
    echo "No matches returned!\n";
    echo "Full response:\n";
    echo $content . "\n";
}

$kernel->terminate($request, $response);
