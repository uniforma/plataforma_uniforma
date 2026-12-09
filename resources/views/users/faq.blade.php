@extends('layouts.user-layout')

@section('title', 'Perguntas frequentes — UniForma')

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-[#142c59] p-7 text-white shadow-xl shadow-blue-950/10 sm:p-10 lg:p-14">
        <div class="pointer-events-none absolute -right-16 -top-32 h-80 w-80 rounded-full border border-white/15"></div>
        <div class="relative max-w-3xl"><span class="inline-flex rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#4be0bc]">Ajuda e informações</span><h1 class="mt-5 text-3xl font-bold sm:text-4xl">Perguntas frequentes</h1><p class="mt-4 leading-8 text-blue-100">Encontre respostas sobre demandas, propostas de ministração e inscrições na UniForma.</p></div>
    </section>

    <div class="grid gap-7 py-10 lg:grid-cols-[220px_minmax(0,1fr)]">
        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="font-bold text-[#142c59]">Nesta página</h2><nav aria-label="Assuntos das perguntas frequentes" class="mt-4 grid gap-3 text-sm font-semibold text-blue-700"><a href="#demandas">Demandas e votos</a><a href="#ministracao">Ministração</a><a href="#inscricoes">Inscrições</a></nav></aside>
        <div class="space-y-8">
            @foreach ([
                ['demandas', 'Demandas e votos', 'ph-lightbulb', [
                    ['Quem pode criar uma demanda?', 'Alunos e servidores com conta podem cadastrar demandas de formação.'],
                    ['Quando a demanda avança?', 'Ao atingir dez votos, a demanda avança para a busca de ministrantes. A retirada posterior de votos não desfaz esse avanço.'],
                    ['Posso apoiar minha própria demanda?', 'Não. Os votos são destinados às demandas de outras pessoas.'],
                ]],
                ['ministracao', 'Ministração', 'ph-chalkboard-teacher', [
                    ['Quem pode enviar uma proposta?', 'Alunos e servidores podem demonstrar interesse e enviar uma proposta, mesmo antes de a demanda atingir dez votos. A coordenação analisa após esse marco.'],
                    ['Quais formatos de formação posso propor?', 'Minicurso, palestra, monitoria ou oficina. A proposta também informa carga horária, dias da semana, modalidade e recursos necessários.'],
                    ['E se a coordenação pedir mais informações?', 'Você pode editar a proposta e reenviá-la para análise.'],
                    ['Uma demanda pode ter mais de uma proposta aprovada?', 'Sim. A coordenação pode aprovar várias propostas de ministração para a mesma demanda.'],
                ]],
                ['inscricoes', 'Inscrições', 'ph-ticket', [
                    ['Quem pode se inscrever?', 'Qualquer usuário autenticado pode se inscrever em uma formação aprovada. Quem votou recebe um convite por e-mail.'],
                    ['Posso escolher entre várias propostas?', 'Sim. Se houver várias propostas aprovadas, escolha uma ao fazer a inscrição. Cada pessoa pode se inscrever uma vez por demanda.'],
                ]],
            ] as [$id, $heading, $icon, $questions])
                <section id="{{ $id }}" class="scroll-mt-28"><div class="mb-4 flex items-center gap-3"><span class="grid h-11 w-11 place-items-center rounded-xl bg-blue-50 text-xl text-blue-700"><i class="ph {{ $icon }}" aria-hidden="true"></i></span><h2 class="text-xl font-bold text-[#142c59]">{{ $heading }}</h2></div><div class="space-y-3">@foreach ($questions as [$question, $answer])<details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm open:border-blue-200"><summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900 focus-visible:outline-2 focus-visible:outline-blue-700">{{ $question }}<i class="ph ph-caret-down shrink-0 text-blue-700 transition-transform group-open:rotate-180" aria-hidden="true"></i></summary><p class="mt-3 border-t border-slate-100 pt-3 text-sm leading-7 text-slate-600">{{ $answer }}</p></details>@endforeach</div></section>
            @endforeach
        </div>
    </div>

    <section class="mb-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><div><h2 class="text-lg font-bold text-[#142c59]">Pronto para participar?</h2><p class="mt-1 text-sm text-slate-600">Explore as demandas da comunidade e as formações aprovadas.</p></div><a href="{{ route('offers.index') }}" class="rounded-xl bg-[#142c59] px-5 py-3 text-sm font-semibold text-white hover:bg-blue-900">Ver formações</a></section>
@endsection
