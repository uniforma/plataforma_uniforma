<?php

use App\Models\KnowledgeTerm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('registers a servidor with expertise and email consent', function () {
    $this->post(route('register'), [
        'name' => 'Maria Silva',
        'email' => 'maria@example.com',
        'role' => 'servidor',
        'cpf' => '529.982.247-25',
        'gender' => 'feminino',
        'skills' => ['Planejamento', 'Excel'],
        'knowledge_areas' => ['Gestão'],
        'recommendation_emails_enabled' => '1',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/');

    $user = User::where('email', 'maria@example.com')->firstOrFail();
    expect($user->hasRole('servidor', 'user'))->toBeTrue()
        ->and($user->cpf)->toBe('52998224725')
        ->and($user->skills)->toBe(['PLANEJAMENTO', 'EXCEL'])
        ->and($user->knowledge_areas)->toBe(['GESTÃO'])
        ->and(KnowledgeTerm::where('kind', 'skill')->where('name', 'EXCEL')->exists())->toBeTrue()
        ->and(KnowledgeTerm::where('kind', 'area')->where('name', 'GESTÃO')->exists())->toBeTrue()
        ->and($user->recommendation_emails_enabled)->toBeTrue();
});

it('rejects a CPF with invalid check digits during registration', function () {
    $this->post(route('register'), [
        'name' => 'Pessoa de Teste',
        'email' => 'cpf-invalido@example.com',
        'cpf' => '529.982.247-26',
        'gender' => 'nao_informar',
        'role' => 'aluno',
        'skills' => ['Escrita'],
        'knowledge_areas' => ['Educação'],
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors('cpf');
});

it('requires expertise and leaves email consent disabled by default', function () {
    $data = [
        'name' => 'Ana Silva',
        'email' => 'ana@example.com',
        'role' => 'aluno',
        'cpf' => '111.444.777-35',
        'gender' => 'feminino',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ];

    $this->post(route('register'), $data)->assertSessionHasErrors(['skills', 'knowledge_areas']);

    $this->post(route('register'), $data + ['skills' => ['Escrita'], 'knowledge_areas' => ['Educação']])
        ->assertRedirect('/');

    $user = User::where('email', 'ana@example.com')->firstOrFail();
    expect($user->hasRole('aluno', 'user'))->toBeTrue()
        ->and($user->recommendation_emails_enabled)->toBeFalse();
});

it('updates and revokes email consent in the user profile', function () {
    $user = User::factory()->create(['recommendation_emails_enabled' => true]);
    $user->assignRole('servidor');

    $this->actingAs($user, 'user')->patch(route('user.profile.update'), [
        'name' => $user->name,
        'email' => $user->email,
        'cpf' => '390.533.447-05',
        'gender' => 'feminino',
        'skills' => ['Facilitação'],
        'knowledge_areas' => ['Educação'],
        'recommendation_emails_enabled' => '0',
    ])->assertRedirect(route('user.profile.edit'));

    expect($user->fresh()->skills)->toBe(['FACILITAÇÃO'])
        ->and($user->fresh()->recommendation_emails_enabled)->toBeFalse();
});
