<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Skill;
use App\Models\Job;
use Illuminate\Support\Facades\DB;

echo "=== KARIRAI Master Data Import ===\n\n";

// ========================================
// 1. IMPORT SKILLS
// ========================================
echo "1. Importing Skills...\n";

$skillsFile = __DIR__ . '/../../datasets/skills_master.csv';
if (!file_exists($skillsFile)) {
    die("❌ File not found: {$skillsFile}\n");
}

$skillsData = array_map('str_getcsv', file($skillsFile));
$skillsHeader = array_shift($skillsData); // Remove header

$skillsImported = 0;
$skillsSkipped = 0;

foreach ($skillsData as $row) {
    $name = trim($row[0] ?? '');
    $category = trim($row[1] ?? '');
    
    if (empty($name)) continue;
    
    // Check if skill already exists
    $existing = Skill::where('name', $name)->first();
    
    if ($existing) {
        $skillsSkipped++;
        continue;
    }
    
    // Insert new skill
    Skill::create([
        'name' => $name,
        'category' => $category ?: null,
    ]);
    
    $skillsImported++;
}

echo "   ✅ Imported: {$skillsImported} skills\n";
echo "   ⏭️  Skipped: {$skillsSkipped} skills (already exist)\n";
echo "   📊 Total in DB: " . Skill::count() . " skills\n\n";

// ========================================
// 2. IMPORT JOBS
// ========================================
echo "2. Importing Jobs...\n";

$jobsFile = __DIR__ . '/../../datasets/jobs_master.csv';
if (!file_exists($jobsFile)) {
    die("❌ File not found: {$jobsFile}\n");
}

$jobsData = array_map('str_getcsv', file($jobsFile));
$jobsHeader = array_shift($jobsData); // Remove header

$jobsImported = 0;
$jobsSkipped = 0;

foreach ($jobsData as $row) {
    $title = trim($row[0] ?? '');
    $family = trim($row[1] ?? '');
    $summary = trim($row[2] ?? '');
    
    if (empty($title)) continue;
    
    // Check if job already exists
    $existing = Job::where('title', $title)->first();
    
    if ($existing) {
        $jobsSkipped++;
        continue;
    }
    
    // Insert new job
    Job::create([
        'title' => $title,
        'family' => $family ?: null,
        'summary' => $summary ?: null,
        'salary_low' => null,
        'salary_high' => null,
    ]);
    
    $jobsImported++;
}

echo "   ✅ Imported: {$jobsImported} jobs\n";
echo "   ⏭️  Skipped: {$jobsSkipped} jobs (already exist)\n";
echo "   📊 Total in DB: " . Job::count() . " jobs\n\n";

// ========================================
// 3. AUTO-LINK SKILLS TO JOBS
// ========================================
echo "3. Auto-linking Skills to Jobs...\n";

$allJobs = Job::all();
$allSkills = Skill::all();

$linksCreated = 0;

foreach ($allJobs as $job) {
    $jobText = strtolower($job->title . ' ' . $job->summary);
    $linkedSkills = [];
    
    foreach ($allSkills as $skill) {
        $skillName = strtolower($skill->name);
        
        // Check if skill name appears in job title or summary
        if (strpos($jobText, $skillName) !== false) {
            $linkedSkills[] = $skill->id;
        }
    }
    
    if (!empty($linkedSkills)) {
        // Sync skills to job (will not create duplicates)
        DB::table('job_skill')->where('job_id', $job->id)->delete();
        
        foreach ($linkedSkills as $skillId) {
            DB::table('job_skill')->insert([
                'job_id' => $job->id,
                'skill_id' => $skillId,
                'weight' => 1.0,
            ]);
            $linksCreated++;
        }
        
        echo "   🔗 {$job->title}: " . count($linkedSkills) . " skills\n";
    }
}

echo "\n   ✅ Created {$linksCreated} job-skill links\n\n";

// ========================================
// 4. RELOAD AI SERVICE
// ========================================
echo "4. Reloading AI Service...\n";

try {
    $response = file_get_contents('http://127.0.0.1:5000/reload');
    $result = json_decode($response, true);
    
    if ($result['ok'] ?? false) {
        echo "   ✅ AI Service reloaded successfully\n";
        echo "   📊 Jobs in AI index: {$result['jobs']}\n";
    } else {
        echo "   ⚠️  AI Service reload failed\n";
    }
} catch (Exception $e) {
    echo "   ⚠️  Could not reload AI Service: {$e->getMessage()}\n";
    echo "   💡 Please reload manually: POST http://127.0.0.1:5000/reload\n";
}

echo "\n=== Import Complete ===\n";
