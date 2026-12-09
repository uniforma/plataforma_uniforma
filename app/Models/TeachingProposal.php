<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingProposal extends Model
{
    protected $fillable = ['submissao_id', 'user_id', 'type', 'workload_hours', 'weekdays', 'hours_per_day', 'resources', 'modality', 'status', 'review_notes', 'reviewer_id', 'reviewed_at'];

    protected $casts = ['weekdays' => 'array', 'reviewed_at' => 'datetime'];

    public function submissao()
    {
        return $this->belongsTo(Submissao::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
