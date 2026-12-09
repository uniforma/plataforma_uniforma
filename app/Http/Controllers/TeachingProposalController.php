<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeachingProposalRequest;
use App\Models\Submissao;
use App\Models\TeachingProposal;

class TeachingProposalController extends Controller
{
    public function create(Submissao $submissao)
    {
        abort_unless(auth('user')->user()->roles()->whereIn('name', ['docente', 'tecnico', 'servidor'])->exists(), 403);
        abort_if($submissao->status->value === 'Arquivado', 403);

        return view('users.proposals.form', ['demand' => $submissao, 'proposal' => null]);
    }

    public function store(TeachingProposalRequest $request, Submissao $submissao)
    {
        abort_if($submissao->status->value === 'Arquivado', 403);
        $submissao->teachingInterests()->withTrashed()->firstOrCreate(['user_id' => auth('user')->id()])->restore();
        $submissao->proposals()->create($request->validated() + ['user_id' => auth('user')->id()]);

        return redirect()->route('demands.show', $submissao)->with('status', 'Proposta enviada.');
    }

    public function edit(TeachingProposal $proposal)
    {
        abort_unless($proposal->user_id === auth('user')->id() && $proposal->status === 'needs_information', 403);

        return view('users.proposals.form', ['demand' => $proposal->submissao, 'proposal' => $proposal]);
    }

    public function update(TeachingProposalRequest $request, TeachingProposal $proposal)
    {
        abort_unless($proposal->user_id === auth('user')->id() && $proposal->status === 'needs_information', 403);
        $proposal->update($request->validated() + ['status' => 'pending', 'review_notes' => null, 'reviewer_id' => null, 'reviewed_at' => null]);

        return redirect()->route('demands.show', $proposal->submissao)->with('status', 'Proposta reenviada.');
    }
}
