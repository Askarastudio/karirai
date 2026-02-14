<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = ['title','family','summary','salary_low','salary_high','job_embedding'];
    protected $casts = [
        'job_embedding' => 'array',
    ];

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'job_skill');
    }
}