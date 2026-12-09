<?php

namespace App\Http\Controllers;

use App\Enums\SubmissaoStatus;
use App\Models\Registration;
use App\Models\Submissao;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $offers = Submissao::query()->where('status', SubmissaoStatus::Oficializado->value)->whereHas('proposals', fn ($query) => $query->where('status', 'approved'))
            ->when($request->filled('search'), fn ($query) => $query->where('title', 'like', '%'.trim($request->input('search')).'%'))
            ->when($request->filled('knowledge_field'), fn ($query) => $query->where('knowledge_field', $request->input('knowledge_field')))
            ->when($request->filled('type'), fn ($query) => $query->whereHas('proposals', fn ($proposals) => $proposals->where('status', 'approved')->where('type', $request->input('type'))))
            ->when($request->filled('modality'), fn ($query) => $query->whereHas('proposals', fn ($proposals) => $proposals->where('status', 'approved')->where('modality', $request->input('modality'))))
            ->withCount(['proposals' => fn ($query) => $query->where('status', 'approved')])
            ->when($request->input('sort') === 'oldest', fn ($query) => $query->oldest(), fn ($query) => $query->latest())
            ->paginate(12)->withQueryString();

        $knowledgeFields = Submissao::query()->where('status', SubmissaoStatus::Oficializado->value)
            ->whereHas('proposals', fn ($query) => $query->where('status', 'approved'))
            ->distinct()->orderBy('knowledge_field')->pluck('knowledge_field');

        return view('users.offers.index', compact('offers', 'knowledgeFields'));
    }

    public function show(Submissao $submissao)
    {
        $proposals = $submissao->proposals()->where('status', 'approved')->with('user')->get();
        abort_if($submissao->status !== SubmissaoStatus::Oficializado || $proposals->isEmpty(), 404);
        $registration = auth('user')->check() ? Registration::query()->where('submissao_id', $submissao->id)->where('user_id', auth('user')->id())->first() : null;

        return view('users.offers.show', compact('submissao', 'proposals', 'registration'));
    }

    public function store(Request $request, Submissao $submissao)
    {
        $validated = $request->validate([
            'teaching_proposal_id' => ['required', Rule::exists('teaching_proposals', 'id')->where('submissao_id', $submissao->id)->where('status', 'approved')],
        ]);
        abort_unless($submissao->status === SubmissaoStatus::Oficializado && $submissao->proposals()->where('status', 'approved')->exists(), 403);
        Registration::query()->firstOrCreate(['submissao_id' => $submissao->id, 'user_id' => auth('user')->id()], ['teaching_proposal_id' => $validated['teaching_proposal_id']]);

        return back()->with('status', 'Inscrição confirmada.');
    }
}
