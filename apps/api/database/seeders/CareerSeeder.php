<?php 

// database/seeders/CareerSeeder.php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CareerSeeder extends Seeder {
  public function run(): void {
    $careers = [
      ['Backend Developer','Information Technology','Mengembangkan API & sistem server (Laravel/Node/Python).', 0.7,0.8,0.4,0.5,0.3,
        ['skills'=>['PHP/Laravel','REST API','SQL','Docker','CI/CD'],
         'steps'=>['Bangun REST API sederhana','Deploy ke VPS','Tambah testing']]],
      ['Data Analyst','Data Science','Analisis data bisnis (Excel, SQL, Python, BI).', 0.6,0.7,0.4,0.6,0.4,
        ['skills'=>['SQL','Excel','Pandas','DataViz (Power BI)','Statistik dasar'],
         'steps'=>['Portofolio 3 dashboard','Kuasai SQL join/agg']]],
      ['Frontend Developer','Information Technology','Antarmuka web (Vue/HTML/CSS).', 0.7,0.6,0.5,0.6,0.3,
        ['skills'=>['Vue 3','TypeScript','Tailwind','State mgmt','Accessibility']]],
      ['Business Analyst','Business','Analisis proses & rekomendasi strategi.', 0.6,0.7,0.5,0.7,0.4,
        ['skills'=>['BPMN/UML','SQL dasar','Communication','Requirement Elicitation']]],
      ['AI Engineer','Data Science','Bangun sistem AI (Python, PyTorch).', 0.8,0.7,0.4,0.5,0.4,
        ['skills'=>['Python','PyTorch','LLM ops','Vector DB','MLOps']]],
      ['Customer Support Specialist','Service','Tangani pertanyaan pelanggan multi-channel.', 0.5,0.6,0.6,0.8,0.4,
        ['skills'=>['Helpdesk','SLA','Empathy','Ticketing']]],
      ['Mobile Developer','Information Technology','Aplikasi Android/iOS (Flutter/React Native).', 0.7,0.7,0.5,0.5,0.3,
        ['skills'=>['Flutter','State mgmt','REST','Play Store release']]],
      ['Content Writer','Marketing','Tulis artikel & copy kreatif.', 0.7,0.6,0.4,0.7,0.4,
        ['skills'=>['SEO','Copywriting','Research','Editorial calendar']]],
      ['Accountant','Finance','Pembukuan & laporan keuangan.', 0.5,0.8,0.3,0.6,0.4,
        ['skills'=>['Excel','Jurnal','PSAK dasar','Rekonsiliasi']]],
      ['Network Engineer','Information Technology','Rancang & rawat jaringan.', 0.5,0.8,0.4,0.5,0.3,
        ['skills'=>['TCP/IP','Routing/Switching','Firewall','Monitoring']]],
    ];

    foreach ($careers as [$name,$fam,$desc,$o,$c,$e,$a,$n,$roadmap]) {
      DB::table('careers')->updateOrInsert(
        ['name'=>$name],
        compact('name','fam','desc','o','c','e','a','n') + [
          'family'=>$fam,
          'description'=>$desc,
          'roadmap'=>json_encode($roadmap),
          'updated_at'=>now(),'created_at'=>now()
        ]
      );
    }
  }
}
