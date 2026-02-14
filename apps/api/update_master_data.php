<?php
/**
 * All-in-One Master Data Update Script
 * 
 * This script will:
 * 1. Import skills from CSV
 * 2. Import jobs from CSV
 * 3. Smart link skills to jobs
 * 4. Link remaining important skills
 * 5. Generate roadmaps
 * 6. Reload AI service
 * 7. Show summary
 * 
 * Usage: php update_master_data.php
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║         KARIRAI MASTER DATA UPDATE                         ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Step 1: Import data
echo "Step 1: Importing master data...\n";
passthru('php ' . __DIR__ . '/import_master_data.php');

// Step 2: Smart linking
echo "\nStep 2: Smart linking skills to jobs...\n";
passthru('php ' . __DIR__ . '/smart_link_skills_to_jobs.php');

// Step 3: Link remaining skills
echo "\nStep 3: Linking remaining important skills...\n";
passthru('php ' . __DIR__ . '/link_remaining_skills.php');

// Step 4: Generate roadmaps
echo "\nStep 4: Generating roadmaps...\n";
passthru('php ' . __DIR__ . '/generate_roadmaps.php');

// Step 5: Show summary
echo "\nStep 5: Final summary...\n";
passthru('php ' . __DIR__ . '/show_import_summary.php');

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║              UPDATE COMPLETE - READY TO USE                ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
