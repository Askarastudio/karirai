<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Job;
use App\Models\Skill;
use Illuminate\Support\Facades\DB;

echo "=== Smart Job-Skill Linking ===\n\n";

// Clear existing links
DB::table('job_skill')->truncate();
echo "🗑️  Cleared existing job-skill links\n\n";

$allJobs = Job::all();
$allSkills = Skill::all();

$totalLinks = 0;
$jobsWithLinks = 0;

// Define skill-job mappings based on common patterns
$skillJobMappings = [
    // Programming Languages
    'JavaScript' => ['Frontend Developer', 'Full Stack Developer', 'Web Developer', 'Mobile App Developer'],
    'Python' => ['Data Scientist', 'Machine Learning Engineer', 'AI Engineer', 'Backend Developer', 'Data Engineer', 'Data Analyst'],
    'Java' => ['Backend Developer', 'Full Stack Developer', 'Mobile App Developer', 'Software Engineer'],
    'PHP' => ['Backend Developer', 'Full Stack Developer', 'Web Developer'],
    'C#' => ['Backend Developer', 'Full Stack Developer', 'Game Developer'],
    'Go' => ['Backend Developer', 'Cloud Engineer', 'DevOps Engineer'],
    'Ruby' => ['Backend Developer', 'Full Stack Developer'],
    'Swift' => ['Mobile App Developer', 'iOS Developer'],
    'Kotlin' => ['Mobile App Developer', 'Android Developer'],
    'TypeScript' => ['Frontend Developer', 'Full Stack Developer'],
    
    // Frontend
    'React' => ['Frontend Developer', 'Full Stack Developer', 'Mobile App Developer'],
    'Vue' => ['Frontend Developer', 'Full Stack Developer'],
    'Angular' => ['Frontend Developer', 'Full Stack Developer'],
    'HTML' => ['Frontend Developer', 'Full Stack Developer', 'Web Developer'],
    'CSS' => ['Frontend Developer', 'Full Stack Developer', 'Web Developer'],
    'Bootstrap' => ['Frontend Developer', 'Full Stack Developer', 'Web Developer'],
    'Material UI' => ['Frontend Developer', 'UI/UX Designer'],
    'Redux' => ['Frontend Developer', 'Full Stack Developer'],
    'Svelte' => ['Frontend Developer', 'Full Stack Developer'],
    'Webpack' => ['Frontend Developer', 'Full Stack Developer'],
    'Vite' => ['Frontend Developer', 'Full Stack Developer'],
    
    // Backend
    'Node.js' => ['Backend Developer', 'Full Stack Developer'],
    'Express' => ['Backend Developer', 'Full Stack Developer'],
    'Django' => ['Backend Developer', 'Full Stack Developer'],
    'Flask' => ['Backend Developer', 'Full Stack Developer'],
    'Laravel' => ['Backend Developer', 'Full Stack Developer'],
    'Spring Boot' => ['Backend Developer', 'Full Stack Developer'],
    'REST API' => ['Backend Developer', 'Full Stack Developer', 'API Developer'],
    'GraphQL' => ['Backend Developer', 'Full Stack Developer'],
    
    // Database
    'SQL' => ['Data Analyst', 'Data Engineer', 'Backend Developer', 'Database Administrator'],
    'MySQL' => ['Backend Developer', 'Full Stack Developer', 'Database Administrator'],
    'PostgreSQL' => ['Backend Developer', 'Full Stack Developer', 'Data Engineer'],
    'MongoDB' => ['Backend Developer', 'Full Stack Developer', 'Data Engineer'],
    'Redis' => ['Backend Developer', 'DevOps Engineer'],
    'Oracle' => ['Database Administrator', 'Backend Developer'],
    
    // Data Science & AI
    'Machine Learning' => ['Data Scientist', 'Machine Learning Engineer', 'AI Engineer'],
    'Deep Learning' => ['Machine Learning Engineer', 'AI Engineer', 'Research Scientist'],
    'TensorFlow' => ['Machine Learning Engineer', 'AI Engineer', 'Data Scientist'],
    'PyTorch' => ['Machine Learning Engineer', 'AI Engineer', 'Research Scientist'],
    'Pandas' => ['Data Scientist', 'Data Analyst', 'Data Engineer'],
    'NumPy' => ['Data Scientist', 'Machine Learning Engineer', 'Data Analyst'],
    'Scikit-learn' => ['Data Scientist', 'Machine Learning Engineer'],
    'NLP' => ['AI Engineer', 'Machine Learning Engineer', 'Data Scientist'],
    'Computer Vision' => ['AI Engineer', 'Machine Learning Engineer'],
    'ETL' => ['Data Engineer', 'Data Analyst'],
    
    // DevOps & Cloud
    'Docker' => ['DevOps Engineer', 'Cloud Engineer', 'Backend Developer'],
    'Kubernetes' => ['DevOps Engineer', 'Cloud Engineer'],
    'AWS' => ['Cloud Engineer', 'DevOps Engineer', 'Backend Developer'],
    'Azure' => ['Cloud Engineer', 'DevOps Engineer'],
    'GCP' => ['Cloud Engineer', 'DevOps Engineer'],
    'CI/CD' => ['DevOps Engineer', 'Software Engineer'],
    'Jenkins' => ['DevOps Engineer'],
    'Terraform' => ['DevOps Engineer', 'Cloud Engineer'],
    
    // Design
    'Figma' => ['UI/UX Designer', 'Product Designer', 'Graphic Designer'],
    'Adobe XD' => ['UI/UX Designer', 'Product Designer'],
    'Photoshop' => ['Graphic Designer', 'UI/UX Designer', 'Motion Graphic Designer'],
    'Illustrator' => ['Graphic Designer', 'Motion Graphic Designer'],
    'Sketch' => ['UI/UX Designer', 'Product Designer'],
    'Prototyping' => ['UI/UX Designer', 'Product Designer'],
    'Wireframing' => ['UI/UX Designer', 'Product Designer'],
    'Branding' => ['Graphic Designer', 'Product Designer'],
    
    // Marketing
    'SEO' => ['SEO Specialist', 'Digital Marketing Specialist'],
    'Google Ads' => ['Digital Marketing Specialist', 'SEO Specialist'],
    'Facebook Ads' => ['Digital Marketing Specialist', 'Social Media Strategist'],
    'Content Marketing' => ['Digital Marketing Specialist', 'Content Writer'],
    'Social Media' => ['Social Media Strategist', 'Digital Marketing Specialist'],
    'Analytics' => ['Data Analyst', 'Digital Marketing Specialist', 'Business Analyst'],
    
    // Management
    'Scrum' => ['Scrum Master', 'Project Manager', 'Product Manager'],
    'Agile' => ['Scrum Master', 'Project Manager', 'Product Manager'],
    'Jira' => ['Project Manager', 'Scrum Master', 'Product Manager'],
    'Product Management' => ['Product Manager', 'AI Product Manager'],
    'Leadership' => ['Project Manager', 'Operations Manager', 'Technical Program Manager'],
    
    // Security
    'Cybersecurity' => ['Cybersecurity Analyst', 'Security Engineer'],
    'Penetration Testing' => ['Cybersecurity Analyst'],
    'Network Security' => ['Cybersecurity Analyst', 'Network Engineer'],
    
    // Other
    'Git' => ['Software Engineer', 'Full Stack Developer', 'Backend Developer', 'Frontend Developer'],
    'Testing' => ['QA Engineer', 'Software Engineer'],
    'Blockchain' => ['Blockchain Developer'],
    'Unity' => ['Game Developer'],
    'Unreal Engine' => ['Game Developer'],
];

foreach ($allJobs as $job) {
    $linkedSkills = [];
    $jobText = strtolower($job->title . ' ' . $job->summary . ' ' . $job->family);
    
    foreach ($allSkills as $skill) {
        $skillName = $skill->name;
        $skillNameLower = strtolower($skillName);
        $matched = false;
        
        // Strategy 1: Direct keyword match in job text
        if (strpos($jobText, $skillNameLower) !== false) {
            $matched = true;
        }
        
        // Strategy 2: Check predefined mappings
        if (!$matched && isset($skillJobMappings[$skillName])) {
            foreach ($skillJobMappings[$skillName] as $mappedJobTitle) {
                if (stripos($job->title, $mappedJobTitle) !== false) {
                    $matched = true;
                    break;
                }
            }
        }
        
        // Strategy 3: Category-based matching
        if (!$matched && $skill->category) {
            $category = strtolower($skill->category);
            
            // Frontend skills -> Frontend jobs
            if ($category === 'frontend' && 
                (stripos($job->title, 'frontend') !== false || 
                 stripos($job->title, 'full stack') !== false ||
                 stripos($job->title, 'web developer') !== false)) {
                $matched = true;
            }
            
            // Backend skills -> Backend jobs
            if ($category === 'backend' && 
                (stripos($job->title, 'backend') !== false || 
                 stripos($job->title, 'full stack') !== false)) {
                $matched = true;
            }
            
            // Data Science skills -> Data jobs
            if ($category === 'data science' && 
                (stripos($job->title, 'data') !== false || 
                 stripos($job->title, 'machine learning') !== false ||
                 stripos($job->title, 'ai') !== false)) {
                $matched = true;
            }
            
            // Design skills -> Design jobs
            if ($category === 'design' && 
                (stripos($job->title, 'design') !== false || 
                 stripos($job->family, 'design') !== false)) {
                $matched = true;
            }
            
            // DevOps skills -> DevOps jobs
            if ($category === 'devops' && 
                (stripos($job->title, 'devops') !== false || 
                 stripos($job->title, 'cloud') !== false)) {
                $matched = true;
            }
            
            // Database skills -> Database/Backend/Data jobs
            if ($category === 'database' && 
                (stripos($job->title, 'data') !== false || 
                 stripos($job->title, 'backend') !== false ||
                 stripos($job->title, 'full stack') !== false)) {
                $matched = true;
            }
            
            // Marketing skills -> Marketing jobs
            if ($category === 'marketing' && 
                (stripos($job->title, 'marketing') !== false || 
                 stripos($job->title, 'seo') !== false ||
                 stripos($job->title, 'social media') !== false)) {
                $matched = true;
            }
            
            // Management skills -> Management jobs
            if ($category === 'management' && 
                (stripos($job->title, 'manager') !== false || 
                 stripos($job->title, 'scrum') !== false ||
                 stripos($job->title, 'project') !== false)) {
                $matched = true;
            }
        }
        
        if ($matched) {
            $linkedSkills[] = $skill->id;
        }
    }
    
    // Insert links
    if (!empty($linkedSkills)) {
        foreach ($linkedSkills as $skillId) {
            DB::table('job_skill')->insert([
                'job_id' => $job->id,
                'skill_id' => $skillId,
                'weight' => 1.0,
            ]);
            $totalLinks++;
        }
        $jobsWithLinks++;
        echo "✅ {$job->title}: " . count($linkedSkills) . " skills\n";
    } else {
        echo "⚠️  {$job->title}: 0 skills (no match found)\n";
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "Summary:\n";
echo "  ✅ Total Links Created: {$totalLinks}\n";
echo "  📊 Jobs with Skills: {$jobsWithLinks} / " . $allJobs->count() . "\n";
echo "  📊 Average Skills per Job: " . round($totalLinks / $allJobs->count(), 1) . "\n";

// Show skills with 0 jobs
$skillsWithoutJobs = Skill::whereDoesntHave('jobs')->count();
echo "  ⚠️  Skills without Jobs: {$skillsWithoutJobs}\n";

echo "\n=== Complete ===\n";
