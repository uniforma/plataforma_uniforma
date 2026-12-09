<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = ['submissao_id', 'teaching_proposal_id', 'user_id'];

    public function proposal()
    {
        return $this->belongsTo(TeachingProposal::class, 'teaching_proposal_id');
    }

    public function submissao()
    {
        return $this->belongsTo(Submissao::class);
    }
}
