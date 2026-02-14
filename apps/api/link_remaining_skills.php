<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Job;
use App\Models\Skill;
use Illuminate\Support\Facades\DB;

echo "=== Linking Remaining Important Skills ===\n\n";

// Manual mappings for important skills that didn't auto-link
$manualMappings = [
    // Programming Languages
    'C++' => ['Game Developer', 'Backend Developer'],
    'Rust' => ['Backend Developer', 'Blockchain Developer'],
    'Scala' => ['Data Engineer', 'Backend Developer'],
    'Dart' => ['Mobile App Developer', 'Frontend Developer'],
    'Bash' => ['DevOps Engineer', 'Backend Developer', 'Cloud Engineer'],
    'MATLAB' => ['Data Scientist', 'Research Scientist', 'Machine Learning Engineer'],
    
    // Web Development
    'HTML/CSS' => ['Frontend Developer', 'Full Stack Developer', 'Web Developer'],
    'Vue.js' => ['Frontend Developer', 'Full Stack Developer'],
    
    // Cloud
    'Google Cloud' => ['Cloud Engineer', 'DevOps Engineer', 'Data Engineer'],
    'Cloudflare' => ['DevOps Engineer', 'Cloud Engineer', 'Network Engineer'],
    
    // Data Analysis & Visualization
    'Excel' => ['Data Analyst', 'Business Analyst', 'Operations Manager'],
    'Power BI' => ['Data Analyst', 'Business Analyst'],
    'Google Data Studio' => ['Data Analyst', 'Digital Marketing Specialist'],
    'Dashboarding' => ['Data Analyst', 'Business Analyst'],
    'Forecasting' => ['Data Analyst', 'Data Scientist', 'Business Analyst'],
    'Power Query' => ['Data Analyst', 'Business Analyst'],
    
    // Cybersecurity
    'Ethical Hacking' => ['Cybersecurity Analyst'],
    'Penetration Testing' => ['Cybersecurity Analyst'],
    'Cryptography' => ['Cybersecurity Analyst', 'Blockchain Developer'],
    'SIEM' => ['Cybersecurity Analyst'],
    'IDS/IPS' => ['Cybersecurity Analyst', 'Network Engineer'],
    'Threat Hunting' => ['Cybersecurity Analyst'],
    'Incident Response' => ['Cybersecurity Analyst'],
    'Malware Analysis' => ['Cybersecurity Analyst'],
    
    // Infrastructure
    'Networking' => ['Network Engineer', 'DevOps Engineer', 'Cloud Engineer'],
    'Firewall' => ['Network Engineer', 'Cybersecurity Analyst'],
    
    // Business & Management
    'Business Analysis' => ['Business Analyst', 'Product Manager'],
    'Project Management' => ['Project Manager', 'Technical Program Manager', 'Scrum Master'],
    'Agile/Scrum' => ['Scrum Master', 'Project Manager', 'Product Manager'],
    
    // Operations
    'CRM' => ['Sales Engineer', 'Operations Manager', 'HR Specialist'],
    'Service Desk' => ['Remote Support Specialist', 'Operations Manager'],
    'SLA Management' => ['Operations Manager', 'Project Manager'],
    'Process Optimization' => ['Operations Manager', 'Business Analyst'],
    
    // Finance
    'Accounting' => ['Compliance Officer', 'Operations Manager'],
    'Budgeting' => ['Operations Manager', 'Project Manager', 'Procurement Specialist'],
    
    // Writing & Content
    'Content Writing' => ['Digital Marketing Specialist', 'Social Media Strategist'],
    'Copywriting' => ['Digital Marketing Specialist', 'Social Media Strategist'],
    'Technical Writing' => ['Technical Program Manager', 'Product Manager'],
    
    // Service
    'Customer Service' => ['Remote Support Specialist', 'Sales Engineer'],
    'Client Handling' => ['Sales Engineer', 'Remote Support Specialist'],
    'Complaint Handling' => ['Remote Support Specialist', 'HR Specialist'],
    
    // Soft Skills (apply to management/leadership roles)
    'Communication' => ['Project Manager', 'Product Manager', 'Scrum Master', 'HR Specialist', 'Sales Engineer'],
    'Leadership' => ['Project Manager', 'Technical Program Manager', 'Operations Manager'],
    'Teamwork' => ['Scrum Master', 'Project Manager'],
    'Problem Solving' => ['Business Analyst', 'Data Analyst', 'Project Manager'],
    'Critical Thinking' => ['Business Analyst', 'Data Analyst', 'Research Scientist'],
    'Creativity' => ['Graphic Designer', 'UI/UX Designer', 'Product Designer', 'Motion Graphic Designer'],
    'Adaptability' => ['Project Manager', 'Scrum Master'],
    'Emotional Intelligence' => ['HR Specialist', 'Project Manager'],
    'Negotiation' => ['Sales Engineer', 'Procurement Specialist', 'HR Specialist'],
    'Public Speaking' => ['Sales Engineer', 'HR Specialist'],
    'Collaboration' => ['Scrum Master', 'Project Manager', 'Product Manager'],
];

$linksAdded = 0;

foreach ($manualMappings as $skillName => $jobTitles) {
    $skill = Skill::where('name', $skillName)->first();
    
    if (!$skill) {
        echo "⚠️  Skill not found: {$skillName}\n";
        continue;
    }
    
    foreach ($jobTitles as $jobTitle) {
        $job = Job::where('title', 'LIKE', "%{$jobTitle}%")->first();
        
        if (!$job) {
            continue;
        }
        
        // Check if link already exists
        $exists = DB::table('job_skill')
            ->where('job_id', $job->id)
            ->where('skill_id', $skill->id)
            ->exists();
        
        if (!$exists) {
            DB::table('job_skill')->insert([
                'job_id' => $job->id,
                'skill_id' => $skill->id,
                'weight' => 1.0,
            ]);
            $linksAdded++;
        }
    }
    
    $jobCount = DB::table('job_skill')->where('skill_id', $skill->id)->count();
    echo "✅ {$skillName}: {$jobCount} jobs\n";
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "Summary:\n";
echo "  ✅ New Links Added: {$linksAdded}\n";

// Final stats
$totalLinks = DB::table('job_skill')->count();
$skillsWithoutJobs = Skill::whereDoesntHave('jobs')->count();

echo "  📊 Total Links: {$totalLinks}\n";
echo "  ⚠️  Skills without Jobs: {$skillsWithoutJobs}\n";

echo "\n=== Complete ===\n";
