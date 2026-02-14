<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Job;

class ImportJobs extends Command
{
    protected $signature = 'jobs:import {path}';
    protected $description = 'Import jobs from CSV (id,title,family,summary,salary_low,salary_high)';

    public function handle(): int
    {
        $path = $this->argument('path');
        if (!file_exists($path)) {
            $this->error("File not found: $path");
            return self::FAILURE;
        }
        $fh = fopen($path, 'r');
        $header = fgetcsv($fh);
        $map = array_flip($header);

        $count = 0;
        while (($row = fgetcsv($fh)) !== false) {
            Job::updateOrCreate(
                ['id' => (int)$row[$map['id']]],
                [
                    'title' => $row[$map['title']] ?? '',
                    'family' => $row[$map['family']] ?? null,
                    'summary' => $row[$map['summary']] ?? null,
                    'salary_low' => $row[$map['salary_low']] ?? null,
                    'salary_high' => $row[$map['salary_high']] ?? null,
                ]
            );
            $count++;
        }
        fclose($fh);
        $this->info("Imported/updated $count jobs.");
        return self::SUCCESS;
    }
}
