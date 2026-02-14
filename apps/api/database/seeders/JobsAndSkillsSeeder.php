<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;
use App\Models\Skill;
use Illuminate\Support\Facades\DB;

class JobsAndSkillsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('job_skill')->truncate();
        Skill::truncate();
        Job::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('🔄 Seeding Skills...');
        $this->seedSkills();
        
        $this->command->info('🔄 Seeding Jobs...');
        $this->seedJobs();
        
        $this->command->info('🔄 Linking Jobs with Skills...');
        $this->linkJobsWithSkills();
        
        $this->command->info('✅ Jobs and Skills seeded successfully!');
    }

    private function seedSkills()
    {
        $skills = [
            // Programming Languages
            ['name' => 'Python', 'category' => 'Programming'],
            ['name' => 'JavaScript', 'category' => 'Programming'],
            ['name' => 'Java', 'category' => 'Programming'],
            ['name' => 'PHP', 'category' => 'Programming'],
            ['name' => 'C++', 'category' => 'Programming'],
            ['name' => 'SQL', 'category' => 'Programming'],
            ['name' => 'TypeScript', 'category' => 'Programming'],
            ['name' => 'Go', 'category' => 'Programming'],
            ['name' => 'Rust', 'category' => 'Programming'],
            ['name' => 'Swift', 'category' => 'Programming'],
            
            // Web Development
            ['name' => 'HTML/CSS', 'category' => 'Web Development'],
            ['name' => 'React', 'category' => 'Web Development'],
            ['name' => 'Vue.js', 'category' => 'Web Development'],
            ['name' => 'Angular', 'category' => 'Web Development'],
            ['name' => 'Node.js', 'category' => 'Web Development'],
            ['name' => 'Laravel', 'category' => 'Web Development'],
            ['name' => 'Django', 'category' => 'Web Development'],
            ['name' => 'REST API', 'category' => 'Web Development'],
            
            // Data & Analytics
            ['name' => 'Data Analysis', 'category' => 'Data Science'],
            ['name' => 'Machine Learning', 'category' => 'Data Science'],
            ['name' => 'Deep Learning', 'category' => 'Data Science'],
            ['name' => 'Statistics', 'category' => 'Data Science'],
            ['name' => 'Data Visualization', 'category' => 'Data Science'],
            ['name' => 'Pandas', 'category' => 'Data Science'],
            ['name' => 'NumPy', 'category' => 'Data Science'],
            ['name' => 'TensorFlow', 'category' => 'Data Science'],
            ['name' => 'PyTorch', 'category' => 'Data Science'],
            
            // Design
            ['name' => 'UI/UX Design', 'category' => 'Design'],
            ['name' => 'Figma', 'category' => 'Design'],
            ['name' => 'Adobe Photoshop', 'category' => 'Design'],
            ['name' => 'Adobe Illustrator', 'category' => 'Design'],
            ['name' => 'Wireframing', 'category' => 'Design'],
            ['name' => 'Prototyping', 'category' => 'Design'],
            
            // DevOps & Cloud
            ['name' => 'Docker', 'category' => 'DevOps'],
            ['name' => 'Kubernetes', 'category' => 'DevOps'],
            ['name' => 'AWS', 'category' => 'Cloud'],
            ['name' => 'Azure', 'category' => 'Cloud'],
            ['name' => 'CI/CD', 'category' => 'DevOps'],
            ['name' => 'Linux', 'category' => 'DevOps'],
            
            // Soft Skills
            ['name' => 'Communication', 'category' => 'Soft Skills'],
            ['name' => 'Problem Solving', 'category' => 'Soft Skills'],
            ['name' => 'Teamwork', 'category' => 'Soft Skills'],
            ['name' => 'Leadership', 'category' => 'Soft Skills'],
            ['name' => 'Project Management', 'category' => 'Soft Skills'],
            ['name' => 'Agile/Scrum', 'category' => 'Soft Skills'],
            
            // Business
            ['name' => 'Business Analysis', 'category' => 'Business'],
            ['name' => 'Marketing', 'category' => 'Business'],
            ['name' => 'SEO', 'category' => 'Business'],
            ['name' => 'Content Writing', 'category' => 'Business'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }

    private function seedJobs()
    {
        $jobs = [
            [
                'title' => 'Full Stack Developer',
                'family' => 'Technology',
                'summary' => 'Mengembangkan aplikasi web dari frontend hingga backend dengan teknologi modern',
                'roadmap' => json_encode([
                    'skills' => ['JavaScript', 'React', 'Node.js', 'SQL', 'REST API'],
                    'steps' => [
                        'Pelajari HTML, CSS, dan JavaScript dasar',
                        'Kuasai framework frontend (React/Vue)',
                        'Pelajari backend development dengan Node.js',
                        'Pahami database dan SQL',
                        'Buat portfolio project'
                    ]
                ])
            ],
            [
                'title' => 'Data Scientist',
                'family' => 'Technology',
                'summary' => 'Menganalisis data kompleks dan membangun model machine learning untuk insight bisnis',
                'roadmap' => json_encode([
                    'skills' => ['Python', 'Machine Learning', 'Statistics', 'Data Analysis', 'Pandas'],
                    'steps' => [
                        'Kuasai Python dan library data science',
                        'Pelajari statistik dan probability',
                        'Pahami machine learning algorithms',
                        'Praktik dengan dataset real-world',
                        'Buat portfolio di Kaggle'
                    ]
                ])
            ],
            [
                'title' => 'UI/UX Designer',
                'family' => 'Design',
                'summary' => 'Merancang interface dan experience yang user-friendly dan menarik',
                'roadmap' => json_encode([
                    'skills' => ['UI/UX Design', 'Figma', 'Wireframing', 'Prototyping', 'Adobe Photoshop'],
                    'steps' => [
                        'Pelajari design principles dan color theory',
                        'Kuasai tools design (Figma, Adobe XD)',
                        'Pahami user research dan testing',
                        'Buat case study portfolio',
                        'Networking dengan designer lain'
                    ]
                ])
            ],
            [
                'title' => 'DevOps Engineer',
                'family' => 'Technology',
                'summary' => 'Mengelola infrastructure, automation, dan deployment pipeline',
                'roadmap' => json_encode([
                    'skills' => ['Docker', 'Kubernetes', 'AWS', 'CI/CD', 'Linux'],
                    'steps' => [
                        'Kuasai Linux command line',
                        'Pelajari containerization dengan Docker',
                        'Pahami cloud platforms (AWS/Azure)',
                        'Implementasi CI/CD pipeline',
                        'Praktik dengan real projects'
                    ]
                ])
            ],
            [
                'title' => 'Mobile App Developer',
                'family' => 'Technology',
                'summary' => 'Mengembangkan aplikasi mobile untuk iOS dan Android',
                'roadmap' => json_encode([
                    'skills' => ['Swift', 'Java', 'React', 'REST API', 'UI/UX Design'],
                    'steps' => [
                        'Pilih platform (iOS/Android/Cross-platform)',
                        'Pelajari bahasa pemrograman native',
                        'Pahami mobile UI/UX patterns',
                        'Integrasikan dengan backend API',
                        'Publish app ke store'
                    ]
                ])
            ],
            [
                'title' => 'Backend Developer',
                'family' => 'Technology',
                'summary' => 'Membangun server-side logic dan database architecture',
                'roadmap' => json_encode([
                    'skills' => ['Python', 'Node.js', 'SQL', 'REST API', 'Docker'],
                    'steps' => [
                        'Kuasai satu bahasa backend (Python/Node.js/PHP)',
                        'Pelajari database design dan SQL',
                        'Pahami REST API dan authentication',
                        'Implementasi caching dan optimization',
                        'Deploy ke production'
                    ]
                ])
            ],
            [
                'title' => 'Frontend Developer',
                'family' => 'Technology',
                'summary' => 'Membangun user interface yang responsive dan interactive',
                'roadmap' => json_encode([
                    'skills' => ['JavaScript', 'React', 'HTML/CSS', 'TypeScript', 'Vue.js'],
                    'steps' => [
                        'Master HTML, CSS, dan JavaScript',
                        'Pelajari modern framework (React/Vue/Angular)',
                        'Pahami responsive design',
                        'Optimasi performance',
                        'Build portfolio projects'
                    ]
                ])
            ],
            [
                'title' => 'Product Manager',
                'family' => 'Business',
                'summary' => 'Mengelola product lifecycle dari ideation hingga launch',
                'roadmap' => json_encode([
                    'skills' => ['Project Management', 'Business Analysis', 'Communication', 'Leadership', 'Agile/Scrum'],
                    'steps' => [
                        'Pahami product development lifecycle',
                        'Pelajari user research methods',
                        'Kuasai Agile/Scrum methodology',
                        'Develop stakeholder management skills',
                        'Build product portfolio'
                    ]
                ])
            ],
            [
                'title' => 'Digital Marketing Specialist',
                'family' => 'Business',
                'summary' => 'Mengelola strategi marketing digital dan campaign',
                'roadmap' => json_encode([
                    'skills' => ['Marketing', 'SEO', 'Content Writing', 'Data Analysis', 'Communication'],
                    'steps' => [
                        'Pelajari digital marketing fundamentals',
                        'Kuasai SEO dan SEM',
                        'Pahami social media marketing',
                        'Analisis campaign performance',
                        'Build marketing portfolio'
                    ]
                ])
            ],
            [
                'title' => 'Machine Learning Engineer',
                'family' => 'Technology',
                'summary' => 'Membangun dan deploy model machine learning ke production',
                'roadmap' => json_encode([
                    'skills' => ['Python', 'Machine Learning', 'Deep Learning', 'TensorFlow', 'Docker'],
                    'steps' => [
                        'Kuasai Python dan ML libraries',
                        'Pelajari ML algorithms dan theory',
                        'Pahami deep learning frameworks',
                        'Deploy models ke production',
                        'Contribute ke open source'
                    ]
                ])
            ],
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }
    }

    private function linkJobsWithSkills()
    {
        $jobs = Job::all();
        
        foreach ($jobs as $job) {
            $roadmap = json_decode($job->roadmap, true);
            $skillNames = $roadmap['skills'] ?? [];
            
            foreach ($skillNames as $skillName) {
                $skill = Skill::where('name', $skillName)->first();
                if ($skill) {
                    DB::table('job_skill')->insert([
                        'job_id' => $job->id,
                        'skill_id' => $skill->id,
                    ]);
                }
            }
        }
    }
}
