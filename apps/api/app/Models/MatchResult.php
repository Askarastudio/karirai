<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchResult extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $table = 'matches';
    protected $fillable = ['profile_id','job_id','score','gap_skills'];
    protected $casts = [
        'gap_skills' => 'array',
        'deleted_at' => 'datetime',
    ];

    public function job() { return $this->belongsTo(Job::class); }
    public function profile() { return $this->belongsTo(Profile::class); }
    public function user(){ return $this->belongsTo(User::class); }
    public function career(){ return $this->belongsTo(Career::class); } // opsional
    public function recommendation(){ return $this->hasOne(Recommendation::class, 'match_id'); }
}
