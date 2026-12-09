
@extends('layouts.user-layout')

@section('title', 'UniForma — Vitrine de Submissões')

@section('content')
    <section class="relative overflow-hidden rounded-3xl bg-[#142c59] text-white shadow-xl shadow-blue-950/10">
        <div class="pointer-events-none absolute -right-20 -top-32 h-96 w-96 rounded-full border border-white/15"></div>
        <div class="pointer-events-none absolute -bottom-48 right-1/4 h-[30rem] w-[30rem] rounded-full border border-white/10"></div>
        <div class="relative grid gap-10 p-7 sm:p-12 lg:grid-cols-[1.2fr_.8fr] lg:items-center lg:p-16">
            <div>
                <span class="inline-flex rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#4be0bc]">Vitrine colaborativa</span>
                <h1 class="mt-6 max-w-2xl text-4xl font-bold leading-tight sm:text-5xl">Transforme suas ideias em impacto acadêmico</h1>
                <p class="mt-5 max-w-2xl leading-8 text-blue-100">Proponha, apoie e ajude a ministrar formações que fazem sentido para a comunidade.</p>
                @if (auth('admin')->check())
                    <span class="mt-7 inline-flex cursor-not-allowed rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-500" title="Disponível para usuários comuns">+ Nova Demanda</span>
                @else
                    <a href="{{ route('user.submissions.create') }}" class="mt-8 inline-flex rounded-xl bg-[#3bd5aa] px-6 py-3 text-sm font-bold text-[#142c59] transition hover:bg-[#6ee6c4]">+ Nova Demanda</a>
                @endif
            </div>

            <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                <div class="flex items-center gap-4 rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-white/15 text-xl text-[#4be0bc]"><i class="ph ph-files"></i></span>
                    <div><p class="text-xs font-bold uppercase tracking-wider text-blue-200">Demandas ativas</p><p class="text-2xl font-bold">{{ number_format($metrics['active'], 0, ',', '.') }}</p></div>
                </div>
                <div class="flex items-center gap-4 rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-[#765fe9]/40 text-xl text-white"><i class="ph ph-thumbs-up"></i></span>
                    <div><p class="text-xs font-bold uppercase tracking-wider text-blue-200">Votos realizados</p><p class="text-2xl font-bold">{{ number_format($metrics['votes'], 0, ',', '.') }}</p></div>
                </div>
                <div class="flex items-center gap-4 rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur-sm">
                    <span class="grid h-12 w-12 place-items-center rounded-full bg-[#3bd5aa]/25 text-xl text-[#4be0bc]"><i class="ph ph-seal-check"></i></span>
                    <div><p class="text-xs font-bold uppercase tracking-wider text-blue-200">Oficializadas</p><p class="text-2xl font-bold">{{ number_format($metrics['official'], 0, ',', '.') }}</p></div>
                </div>
            </div>
        </div>
    </section>

    @if ($recommendations->isNotEmpty())<section class="mt-10"><h2 class="mb-5 text-2xl font-bold text-[#142c59]">Recomendadas para você</h2><div class="grid gap-5">@foreach ($recommendations as $demand)@include('users.partials.demand-card', ['demand' => $demand])@endforeach</div></section>@endif
    <section id="submissoes" x-data="{ tab: 'voted' }" class="scroll-mt-28 py-10">
        <div class="flex flex-col gap-4 border-b border-slate-200 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-blue-700">Demandas da comunidade</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-950">Encontre uma iniciativa para apoiar</h2>
            </div>
            <div class="flex gap-5">
                <button @click="tab = 'voted'" :class="tab === 'voted' ? 'border-blue-700 text-blue-700' : 'border-transparent text-slate-500'" class="border-b-2 pb-3 text-sm font-semibold">Mais votadas</button>
                <button @click="tab = 'recent'" :class="tab === 'recent' ? 'border-blue-700 text-blue-700' : 'border-transparent text-slate-500'" class="border-b-2 pb-3 text-sm font-semibold">Mais recentes</button>
            </div>
        </div>

        <div x-show="tab === 'voted'" class="mt-6 grid gap-5">
            @forelse ($voteDemands as $demand)
                @include('users.partials.demand-card', ['demand' => $demand])
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">Ainda não há demandas disponíveis.</div>
            @endforelse
        </div>

        <div x-show="tab === 'recent'" x-cloak class="mt-6 grid gap-5">
            @forelse ($recentDemands as $demand)
                @include('users.partials.demand-card', ['demand' => $demand])
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">Ainda não há demandas recentes.</div>
            @endforelse
        </div>
    </section>
    <section class="mb-10 rounded-3xl bg-white p-7 shadow-sm sm:p-10">
        <p class="text-sm font-bold text-primary-600">Participe da comunidade</p>
        <h2 class="mt-2 text-2xl font-bold text-[#142c59]">Como uma ideia ganha força</h2>
        <div class="mt-7 grid gap-5 md:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 p-6"><span class="grid h-12 w-12 place-items-center rounded-xl bg-primary-50 text-2xl text-primary-600"><i class="ph ph-lightbulb"></i></span><h3 class="mt-4 font-bold text-slate-900">Proponha</h3><p class="mt-2 text-sm leading-6 text-slate-600">Compartilhe uma necessidade de formação com a comunidade.</p></div>
            <div class="rounded-2xl border border-slate-200 p-6"><span class="grid h-12 w-12 place-items-center rounded-xl bg-blue-50 text-2xl text-blue-700"><i class="ph ph-users-three"></i></span><h3 class="mt-4 font-bold text-slate-900">Apoie</h3><p class="mt-2 text-sm leading-6 text-slate-600">Ajude a destacar os temas mais relevantes para todos.</p></div>
            <div class="rounded-2xl border border-slate-200 p-6"><span class="grid h-12 w-12 place-items-center rounded-xl bg-emerald-50 text-2xl text-emerald-700"><i class="ph ph-chalkboard-teacher"></i></span><h3 class="mt-4 font-bold text-slate-900">Compartilhe</h3><p class="mt-2 text-sm leading-6 text-slate-600">Se você é servidor, demonstre interesse em ministrar.</p></div>
        </div>
    </section>
@endsection
