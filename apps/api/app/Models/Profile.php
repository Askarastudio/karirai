<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'ocean',
        'interests',
        'extracted_skills',
        'embedding',
    ];
    protected $casts = [
        'ocean' => 'array',
        'extracted_skills' => 'array',
        'deleted_at' => 'datetime',
    ];

    public function matches() { return $this->hasMany(MatchResult::class); }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
