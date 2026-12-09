@extends('layouts.user-layout')

@section('title', 'Sobre o projeto — UniForma')

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-[#142c59] text-white shadow-xl shadow-blue-950/10">
        <div class="pointer-events-none absolute -right-20 -top-32 h-80 w-80 rounded-full border border-white/15"></div>
        <div class="relative grid gap-8 p-7 sm:p-10 lg:grid-cols-[1.3fr_.7fr] lg:items-center lg:p-14">
            <div>
                <span class="inline-flex rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#4be0bc]">Sobre a UniForma</span>
                <h1 class="mt-5 text-3xl font-bold leading-tight sm:text-4xl">Ideias da comunidade viram oportunidades de formação</h1>
                <p class="mt-5 max-w-2xl leading-8 text-blue-100">A UniForma aproxima alunos e servidores da Unimontes para identificar necessidades, compartilhar conhecimentos e construir formações relevantes.</p>
            </div>
            <div class="grid grid-cols-2 gap-3" aria-label="Etapas do projeto">
                @foreach ([['ph-lightbulb', 'Proponha'], ['ph-thumbs-up', 'Apoie'], ['ph-chalkboard-teacher', 'Ministre'], ['ph-users-three', 'Participe']] as [$icon, $label])
                    <div class="rounded-2xl border border-white/20 bg-white/10 p-4"><i class="ph {{ $icon }} text-2xl text-[#4be0bc]" aria-hidden="true"></i><p class="mt-3 text-sm font-semibold">{{ $label }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-10">
        <p class="text-sm font-semibold text-blue-700">Como funciona</p>
        <h2 class="mt-1 text-2xl font-bold text-[#142c59]">Da demanda à inscrição</h2>
        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['01', 'Cadastre uma demanda', 'Alunos e servidores descrevem o tema e a necessidade de formação.', 'ph-file-plus'],
                ['02', 'A comunidade apoia', 'Outras pessoas votam. Com dez votos, a demanda avança para buscar ministrantes.', 'ph-thumbs-up'],
                ['03', 'Envie uma proposta', 'Pessoas interessadas definem formato, modalidade, carga horária e recursos. A coordenação analisa.', 'ph-chalkboard-teacher'],
                ['04', 'Participe da formação', 'Após a aprovação, qualquer usuário com conta pode escolher uma proposta e se inscrever.', 'ph-ticket'],
            ] as [$number, $title, $description, $icon])
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between"><span class="text-sm font-bold text-blue-700">{{ $number }}</span><i class="ph {{ $icon }} text-2xl text-primary-600" aria-hidden="true"></i></div>
                    <h3 class="mt-5 font-bold text-slate-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $description }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mb-8 grid gap-5 rounded-3xl border border-slate-200 bg-white p-7 shadow-sm sm:p-9 lg:grid-cols-[1fr_auto] lg:items-center">
        <div><p class="text-sm font-bold text-primary-600">Faça parte</p><h2 class="mt-2 text-2xl font-bold text-[#142c59]">Encontre uma ideia para apoiar ou uma formação para cursar</h2><p class="mt-3 text-sm leading-7 text-slate-600">Você também pode sugerir uma demanda ou compartilhar uma habilidade de ministração.</p></div>
        <div class="flex flex-wrap gap-3"><a href="{{ route('home') }}#submissoes" class="rounded-xl border border-blue-700 px-5 py-3 text-sm font-semibold text-blue-700 hover:bg-blue-50">Ver demandas</a><a href="{{ route('offers.index') }}" class="rounded-xl bg-[#142c59] px-5 py-3 text-sm font-semibold text-white hover:bg-blue-900">Formações aprovadas</a></div>
    </section>
@endsection
