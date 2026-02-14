<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Job;

$job = Job::find(21);

if ($job) {
    echo "Job ID 21: {$job->name}\n";
    echo "Family: {$job->family}\n";
} else {
    echo "Job ID 21 not found\n";
}
