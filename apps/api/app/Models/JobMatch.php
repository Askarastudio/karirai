<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobMatch extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'matches';

    protected $fillable = [
        'profile_id',
        'job_id',
        'score',
        'gap_skills',
    ];

    protected $casts = [
        'gap_skills' => 'array',
        'score' => 'float',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function job()
    {
        return $this->belongsTo(Job::class);
    }
}

