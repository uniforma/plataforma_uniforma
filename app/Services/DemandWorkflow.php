<?php

namespace App\Services;

use App\Enums\SubmissaoStatus;
use App\Models\Submissao;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DemandWorkflow
{
    /** Advance once, keeping the milestone even when a vote is later withdrawn. */
    public function advanceAtThreshold(Submissao $demand): void
    {
        DB::transaction(function () use ($demand) {
            $locked = Submissao::query()->lockForUpdate()->findOrFail($demand->id);
            if ($locked->status !== SubmissaoStatus::EmVotacao || $locked->votes()->count() < 10) {
                return;
            }
            $locked->update(['status' => SubmissaoStatus::AltaRelevancia]);
            DB::afterCommit(fn () => $this->notifyThreshold($locked));
        });
    }

    public function notifyThreshold(Submissao $demand): void
    {
        foreach ($demand->teachingInterests()->with('user')->get() as $interest) {
            if ($interest->user && ! $interest->user->trashed()) {
                $this->sendOnce($demand, $interest->user, 'threshold', 'Sua demanda pode receber proposta', 'A demanda "'.$demand->title.'" atingiu 10 votos. Envie sua proposta: '.route('demands.show', $demand));
            }
        }

        $field = mb_strtolower(trim($demand->knowledge_field));
        User::query()->where('recommendation_emails_enabled', true)->whereHas('roles', fn ($query) => $query->where('guard_name', 'user'))->get()->each(function (User $user) use ($demand, $field) {
            $terms = array_merge($user->skills ?? [], $user->knowledge_areas ?? []);
            if ($field !== '' && collect($terms)->contains(fn ($term) => mb_strtolower(trim((string) $term)) === $field)) {
                $this->sendOnce($demand, $user, 'recommendation', 'Sugestão para ministrar na UniForma', 'A demanda "'.$demand->title.'" combina com seus conhecimentos. Veja: '.route('demands.show', $demand));
            }
        });
    }

    public function notifyRegistration(Submissao $demand): void
    {
        foreach ($demand->votes()->with('user')->get() as $vote) {
            if ($vote->user && ! $vote->user->trashed()) {
                $this->sendOnce($demand, $vote->user, 'registration', 'Inscrições abertas na UniForma', 'A demanda "'.$demand->title.'" já aceita inscrições: '.route('offers.show', $demand));
            }
        }
    }

    public function notifyNewVoter(Submissao $demand, User $user): void
    {
        if ($demand->proposals()->where('status', 'approved')->exists()) {
            $this->sendOnce($demand, $user, 'registration', 'Inscrições abertas na UniForma', 'Inscreva-se em "'.$demand->title.'": '.route('offers.show', $demand));
        }
    }

    private function sendOnce(Submissao $demand, User $user, string $kind, string $subject, string $body): void
    {
        $created = DB::table('notification_deliveries')->insertOrIgnore([
            'submissao_id' => $demand->id, 'user_id' => $user->id, 'kind' => $kind,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        if ($created) {
            try {
                Mail::raw($body, fn ($message) => $message->to($user->email)->subject($subject));
            } catch (\Throwable $exception) {
                DB::table('notification_deliveries')->where('submissao_id', $demand->id)->where('user_id', $user->id)->where('kind', $kind)->delete();
                report($exception);
            }
        }
    }
}
