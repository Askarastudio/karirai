<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommendation extends Model
{
  protected $fillable = ['match_id','summary','study_plan','meta','is_manual'];
  protected $casts = ['study_plan'=>'array','meta'=>'array','is_manual'=>'boolean'];
    public function match() { return $this->belongsTo(MatchResult::class, 'match_id'); }
}