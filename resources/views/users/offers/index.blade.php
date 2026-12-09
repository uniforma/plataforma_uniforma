@extends('layouts.user-layout')
@section('title', 'Formações aprovadas — UniForma')
@section('content')
<section class="rounded-3xl bg-[#142c59] p-6 text-white sm:p-9">
    <p class="text-sm font-semibold text-[#4be0bc]">Aprenda com a comunidade</p>
    <h1 class="mt-2 text-3xl font-bold sm:text-4xl">Formações aprovadas</h1>
    <p class="mt-3 max-w-2xl text-sm leading-7 text-blue-100">Explore as propostas aprovadas pela coordenação e escolha uma formação para participar.</p>
</section>

<form method="GET" action="{{ route('offers.index') }}" class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
    <x-search name="search" placeholder="Pesquise pelo título da formação">
        <x-slot:filters>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-select name="knowledge_field" label="Área de conhecimento">
                    <option value="">Todas as áreas</option>
                    @foreach ($knowledgeFields as $field)<option value="{{ $field }}" @selected(request('knowledge_field') === $field)>{{ $field }}</option>@endforeach
                </x-select>
                <x-select name="type" label="Tipo">
                    <option value="">Todos os tipos</option>
                    @foreach (['minicurso' => 'Minicurso', 'palestra' => 'Palestra', 'monitoria' => 'Monitoria', 'oficina' => 'Oficina'] as $value => $label)<option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>@endforeach
                </x-select>
                <x-select name="modality" label="Modalidade">
                    <option value="">Todas as modalidades</option>
                    @foreach (['ead' => 'EAD', 'presencial' => 'Presencial', 'hibrido' => 'Híbrido'] as $value => $label)<option value="{{ $value }}" @selected(request('modality') === $value)>{{ $label }}</option>@endforeach
                </x-select>
                <x-select name="sort" label="Ordenar por">
                    <option value="latest">Mais recentes</option><option value="oldest" @selected(request('sort') === 'oldest')>Mais antigas</option>
                </x-select>
            </div>
            <div class="mt-4 flex flex-wrap items-center gap-3"><button type="submit" class="rounded-xl bg-[#142c59] px-5 py-2.5 text-sm font-semibold text-white">Aplicar filtros</button><a href="{{ route('offers.index') }}" class="text-sm font-semibold text-blue-700 hover:underline">Limpar filtros</a></div>
        </x-slot:filters>
    </x-search>
</form>

<p class="mt-6 text-sm text-slate-600">{{ $offers->total() }} formação(ões) encontrada(s)</p>
<div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($offers as $offer)
        <a href="{{ route('offers.show', $offer) }}" class="flex min-w-0 flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <span class="self-start rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Inscrições abertas</span>
            <h2 class="mt-4 text-lg font-bold text-[#142c59]">{{ $offer->title }}</h2>
            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-600">{{ $offer->background }}</p>
            <p class="mt-4 text-xs text-slate-500">{{ $offer->knowledge_field }} · {{ $offer->proposals_count }} proposta(s) aprovada(s)</p>
            <span class="mt-4 text-sm font-semibold text-blue-700">Ver formação e inscrição →</span>
        </a>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600 sm:col-span-2 lg:col-span-3">Nenhuma formação encontrada com esses filtros. <a href="{{ route('offers.index') }}" class="font-semibold text-blue-700">Limpar filtros</a></div>
    @endforelse
</div>
<div class="mt-6">{{ $offers->links() }}</div>
@endsection
