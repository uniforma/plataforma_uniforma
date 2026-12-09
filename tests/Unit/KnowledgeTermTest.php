<?php

use App\Models\KnowledgeTerm;
use App\Models\Submissao;
use App\Models\User;

it('normalizes catalog terms to uppercase and collapses whitespace', function () {
    expect(KnowledgeTerm::normalize('  gestão   de projetos  '))->toBe('GESTÃO DE PROJETOS');
});

it('stores user expertise and demand areas in uppercase without duplicates', function () {
    $user = new User;
    $user->skills = [' Excel ', 'excel', 'Planejamento'];
    $user->knowledge_areas = ['educação'];
    $demand = new Submissao;
    $demand->knowledge_field = 'gestão pública';

    expect($user->skills)->toBe(['EXCEL', 'PLANEJAMENTO'])
        ->and($user->knowledge_areas)->toBe(['EDUCAÇÃO'])
        ->and($demand->knowledge_field)->toBe('GESTÃO PÚBLICA');
});
