<?php

namespace App\Http\Controllers;

use App\Enums\SubmissaoStatus;
use App\Http\Requests\ReviewTeachingProposalRequest;
use App\Models\TeachingProposal;
use App\Services\DemandWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProposalReviewController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth('admin')->user()->can('review_teaching_proposals'), 403);
        $proposals = TeachingProposal::query()->with(['submissao', 'user'])
            ->whereHas('submissao', fn ($query) => $query->whereIn('status', [SubmissaoStatus::AltaRelevancia->value, SubmissaoStatus::EmCuradoria->value, SubmissaoStatus::Oficializado->value]))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->input('search'));
                $query->where(fn ($matches) => $matches
                    ->whereHas('submissao', fn ($submissions) => $submissions->where('title', 'like', '%'.$search.'%'))
                    ->orWhereHas('user', fn ($users) => $users->where('name', 'like', '%'.$search.'%')));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->latest()->paginate(15)->withQueryString();

        return view('dashboard.proposals', compact('proposals'));
    }

    public function update(ReviewTeachingProposalRequest $request, TeachingProposal $proposal, DemandWorkflow $workflow)
    {
        abort_unless(in_array($proposal->submissao->status, [SubmissaoStatus::AltaRelevancia, SubmissaoStatus::EmCuradoria, SubmissaoStatus::Oficializado], true), 403);
        abort_unless($proposal->status === 'pending', 409);
        $firstApproval = ! $proposal->submissao->proposals()->where('status', 'approved')->exists();
        DB::transaction(function () use ($proposal, $request, $workflow, $firstApproval) {
            $proposal->update($request->validated() + ['reviewer_id' => auth('admin')->id(), 'reviewed_at' => now()]);
            if ($proposal->status === 'approved') {
                $proposal->submissao->update(['status' => SubmissaoStatus::Oficializado, 'curator_id' => auth('admin')->id()]);
                if ($firstApproval) {
                    DB::afterCommit(fn () => $workflow->notifyRegistration($proposal->submissao));
                }
            } elseif ($proposal->submissao->status === SubmissaoStatus::AltaRelevancia) {
                $proposal->submissao->update(['status' => SubmissaoStatus::EmCuradoria, 'curator_id' => auth('admin')->id()]);
            }
        });

        return back()->with('status', 'Proposta analisada.');
    }
}
