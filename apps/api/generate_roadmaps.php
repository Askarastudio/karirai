<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Job;
use Illuminate\Support\Facades\DB;

echo "=== Generate Roadmaps for Jobs ===\n\n";

// Get all jobs
$jobs = Job::all();

$updated = 0;
$skipped = 0;

foreach ($jobs as $job) {
    // Skip if already has roadmap
    if (!empty($job->roadmap)) {
        $skipped++;
        continue;
    }
    
    // Get skills linked to this job
    $skills = DB::table('job_skill')
        ->join('skills', 'job_skill.skill_id', '=', 'skills.id')
        ->where('job_skill.job_id', $job->id)
        ->pluck('skills.name')
        ->toArray();
    
    // Generate roadmap based on job family and skills
    $roadmap = generateRoadmap($job, $skills);
    
    // Update job
    $job->roadmap = json_encode($roadmap);
    $job->save();
    
    echo "✅ {$job->title}\n";
    echo "   Skills: " . implode(', ', $roadmap['skills']) . "\n";
    echo "   Steps: " . count($roadmap['steps']) . "\n\n";
    
    $updated++;
}

echo "Summary:\n";
echo "  ✅ Updated: {$updated} jobs\n";
echo "  ⏭️  Skipped: {$skipped} jobs (already have roadmap)\n";

function generateRoadmap($job, $linkedSkills) {
    $title = $job->title;
    $family = $job->family;
    $summary = $job->summary;
    
    // Default roadmap structure
    $roadmap = [
        'steps' => [],
        'skills' => []
    ];
    
    // Add linked skills
    if (!empty($linkedSkills)) {
        $roadmap['skills'] = array_slice($linkedSkills, 0, 5); // Max 5 skills
    }
    
    // Generate steps based on job family
    if (stripos($family, 'Technology') !== false || stripos($family, 'IT') !== false) {
        $roadmap['steps'] = [
            "Pelajari dasar-dasar pemrograman dan logika",
            "Kuasai bahasa pemrograman yang relevan",
            "Pahami konsep dan tools yang dibutuhkan",
            "Buat project portfolio untuk praktik",
            "Ikuti sertifikasi atau bootcamp jika diperlukan",
            "Networking dan cari pengalaman kerja"
        ];
    } elseif (stripos($family, 'Design') !== false) {
        $roadmap['steps'] = [
            "Pelajari prinsip dasar desain",
            "Kuasai tools desain profesional",
            "Pahami user experience dan user interface",
            "Buat portfolio desain yang menarik",
            "Ikuti kursus atau workshop desain",
            "Networking dengan komunitas desainer"
        ];
    } elseif (stripos($family, 'Business') !== false || stripos($family, 'Management') !== false) {
        $roadmap['steps'] = [
            "Pelajari dasar-dasar bisnis dan manajemen",
            "Pahami analisis data dan decision making",
            "Kuasai tools produktivitas dan kolaborasi",
            "Kembangkan soft skills komunikasi dan leadership",
            "Ikuti pelatihan manajemen atau MBA",
            "Cari pengalaman di industri yang relevan"
        ];
    } elseif (stripos($family, 'Marketing') !== false) {
        $roadmap['steps'] = [
            "Pelajari dasar-dasar marketing dan branding",
            "Pahami digital marketing dan social media",
            "Kuasai tools marketing analytics",
            "Buat campaign portfolio",
            "Ikuti sertifikasi marketing (Google Ads, Meta, dll)",
            "Networking dan cari pengalaman praktis"
        ];
    } elseif (stripos($family, 'Data') !== false || stripos($family, 'Science') !== false) {
        $roadmap['steps'] = [
            "Pelajari statistik dan matematika dasar",
            "Kuasai bahasa pemrograman untuk data (Python/R)",
            "Pahami database dan SQL",
            "Pelajari machine learning dan data visualization",
            "Buat project data science portfolio",
            "Ikuti bootcamp atau sertifikasi data science"
        ];
    } else {
        // Generic roadmap
        $roadmap['steps'] = [
            "Pelajari dasar-dasar bidang ini",
            "Kuasai skills dan tools yang dibutuhkan",
            "Pahami best practices industri",
            "Buat portfolio atau project showcase",
            "Ikuti pelatihan atau sertifikasi",
            "Networking dan cari pengalaman kerja"
        ];
    }
    
    // Add specific skills to steps if available
    if (!empty($linkedSkills)) {
        $skillsList = implode(', ', array_slice($linkedSkills, 0, 3));
        $roadmap['steps'][1] = "Kuasai skills utama: {$skillsList}";
    }
    
    return $roadmap;
}

echo "\n=== Complete ===\n";
