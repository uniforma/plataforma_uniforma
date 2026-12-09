<?php

use App\Enums\SubmissaoStatus;
use App\Models\Submissao;
use App\Models\TeachingProposal;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(PermissionSeeder::class);
    $this->seed(RolesSeeder::class);
});

it('advances after ten votes and keeps the milestone after a vote is removed', function () {
    Mail::fake();
    $author = User::factory()->create();
    $author->assignRole('aluno');
    $demand = Submissao::factory()->create(['autor_id' => $author->id, 'status' => SubmissaoStatus::EmVotacao]);
    $voters = User::factory()->count(10)->create();
    foreach ($voters as $voter) {
        $voter->assignRole('aluno');
        $this->actingAs($voter, 'user')->post(route('user.submissions.support', $demand))->assertRedirect();
    }
    expect($demand->fresh()->status)->toBe(SubmissaoStatus::AltaRelevancia);
    $this->actingAs($voters->first(), 'user')->delete(route('user.submissions.support.destroy', $demand))->assertRedirect();
    expect($demand->fresh()->status)->toBe(SubmissaoStatus::AltaRelevancia);
});

it('allows several approved proposals and one registration per user', function () {
    Mail::fake();
    $user = User::factory()->create();
    $user->assignRole('aluno');
    $coordinator = User::factory()->create();
    $coordinator->assignRole(Role::findByName('coordenador', 'admin'));
    $demand = Submissao::factory()->create(['status' => SubmissaoStatus::AltaRelevancia]);
    $data = ['type' => 'oficina', 'workload_hours' => 12, 'weekdays' => [1, 3], 'hours_per_day' => 2, 'resources' => 'Projetor', 'modality' => 'presencial'];
    $this->actingAs($user, 'user')->post(route('user.proposals.store', $demand), $data)->assertRedirect();
    $this->actingAs($user, 'user')->post(route('user.proposals.store', $demand), $data)->assertRedirect();
    $proposals = TeachingProposal::where('submissao_id', $demand->id)->get();
    foreach ($proposals as $proposal) {
        $this->actingAs($coordinator, 'admin')->patch(route('admin.proposals.update', $proposal), ['status' => 'approved'])->assertRedirect();
    }
    expect($demand->fresh()->proposals()->where('status', 'approved')->count())->toBe(2);
    $this->actingAs($user, 'user')->post(route('user.registrations.store', $demand), ['teaching_proposal_id' => $proposals[0]->id])->assertRedirect();
    $this->actingAs($user, 'user')->post(route('user.registrations.store', $demand), ['teaching_proposal_id' => $proposals[1]->id])->assertRedirect();
    expect($demand->registrations()->where('user_id', $user->id)->count())->toBe(1);
});

it('lets a student revise a proposal after a coordinator asks for information', function () {
    $student = User::factory()->create();
    $student->assignRole('aluno');
    $coordinator = User::factory()->create();
    $coordinator->assignRole(Role::findByName('coordenador', 'admin'));
    $demand = Submissao::factory()->create(['status' => SubmissaoStatus::AltaRelevancia]);
    $proposal = TeachingProposal::create([
        'submissao_id' => $demand->id, 'user_id' => $student->id, 'type' => 'palestra',
        'workload_hours' => 4, 'weekdays' => [2], 'hours_per_day' => 2,
        'resources' => 'Sala', 'modality' => 'presencial', 'status' => 'pending',
    ]);

    $this->actingAs($coordinator, 'admin')->patch(route('admin.proposals.update', $proposal), [
        'status' => 'needs_information', 'review_notes' => 'Detalhe os recursos.',
    ])->assertRedirect();
    expect($proposal->fresh()->status)->toBe('needs_information');

    $this->actingAs($student, 'user')->put(route('user.proposals.update', $proposal), [
        'type' => 'palestra', 'workload_hours' => 4, 'weekdays' => [2],
        'hours_per_day' => 2, 'resources' => 'Sala com projetor', 'modality' => 'presencial',
    ])->assertRedirect();
    expect($proposal->fresh()->status)->toBe('pending')
        ->and($proposal->fresh()->resources)->toBe('Sala com projetor');
});
