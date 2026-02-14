<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Job;
use App\Models\Skill;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║         KARIRAI MASTER DATA IMPORT SUMMARY                 ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Skills
$totalSkills = Skill::count();
$skillsByCategory = Skill::select('category', DB::raw('count(*) as total'))
    ->groupBy('category')
    ->orderBy('total', 'desc')
    ->get();

echo "📚 SKILLS\n";
echo "  Total: {$totalSkills} skills\n";
echo "  By Category:\n";
foreach ($skillsByCategory as $cat) {
    $category = $cat->category ?: '(No Category)';
    echo "    - {$category}: {$cat->total}\n";
}

// Jobs
$totalJobs = Job::count();
$jobsByFamily = Job::select('family', DB::raw('count(*) as total'))
    ->groupBy('family')
    ->orderBy('total', 'desc')
    ->get();

echo "\n💼 JOBS\n";
echo "  Total: {$totalJobs} jobs\n";
echo "  By Family:\n";
foreach ($jobsByFamily as $fam) {
    $family = $fam->family ?: '(No Family)';
    echo "    - {$family}: {$fam->total}\n";
}

// Job-Skill Links
$totalLinks = DB::table('job_skill')->count();
$avgSkillsPerJob = round($totalLinks / $totalJobs, 1);

echo "\n🔗 JOB-SKILL LINKS\n";
echo "  Total Links: {$totalLinks}\n";
echo "  Average Skills per Job: {$avgSkillsPerJob}\n";

// Jobs with most skills
echo "\n  Top 5 Jobs by Skills:\n";
$topJobs = DB::table('job_skill')
    ->select('jobs.title', DB::raw('count(*) as skill_count'))
    ->join('jobs', 'job_skill.job_id', '=', 'jobs.id')
    ->groupBy('jobs.id', 'jobs.title')
    ->orderBy('skill_count', 'desc')
    ->limit(5)
    ->get();

foreach ($topJobs as $job) {
    echo "    - {$job->title}: {$job->skill_count} skills\n";
}

// Roadmaps
$jobsWithRoadmap = Job::whereNotNull('roadmap')->count();
$jobsWithoutRoadmap = Job::whereNull('roadmap')->count();

echo "\n🗺️  ROADMAPS\n";
echo "  Jobs with Roadmap: {$jobsWithRoadmap}\n";
echo "  Jobs without Roadmap: {$jobsWithoutRoadmap}\n";

// AI Service Status
echo "\n🤖 AI SERVICE\n";
try {
    $response = file_get_contents('http://127.0.0.1:5000/health');
    $health = json_decode($response, true);
    echo "  Status: ✅ Running\n";
    echo "  Jobs Indexed: {$health['jobs']}\n";
} catch (Exception $e) {
    echo "  Status: ❌ Not Running\n";
}

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║                    IMPORT COMPLETE                         ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
