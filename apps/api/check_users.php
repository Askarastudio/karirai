<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "📋 Checking all users in database:\n\n";

$users = DB::table('users')->select('id', 'name', 'email')->get();

if ($users->isEmpty()) {
    echo "No users found.\n";
    exit(0);
}

foreach ($users as $user) {
    echo "ID: {$user->id}\n";
    echo "Name: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Name (raw bytes): " . bin2hex($user->name) . "\n";
    echo "---\n\n";
}

echo "Total users: " . $users->count() . "\n";

