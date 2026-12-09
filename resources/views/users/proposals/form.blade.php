@extends('layouts.user-layout')

@section('title', 'Proposta de ministração — UniForma')

@section('content')
<div class="mx-auto max-w-3xl rounded-2xl bg-white p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-[#142c59]">{{ $proposal ? 'Reenviar proposta' : 'Proposta de ministração' }}</h1>
    <p class="mt-2 text-slate-600">{{ $demand->title }}</p>
    @if ($proposal?->review_notes)<p class="mt-4 rounded-xl bg-amber-50 p-4 text-amber-900">Coordenação: {{ $proposal->review_notes }}</p>@endif
    <form class="mt-7 grid gap-5" method="POST" action="{{ $proposal ? route('user.proposals.update', $proposal) : route('user.proposals.store', $demand) }}">
        @csrf
        @if ($proposal) @method('PUT') @endif
        <label>Tipo
            <x-select name="type" required class="mt-1 w-full rounded-xl border-slate-300">
                @foreach (['minicurso' => 'Minicurso', 'palestra' => 'Palestra', 'monitoria' => 'Monitoria', 'oficina' => 'Oficina'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $proposal?->type) === $value)>{{ $label }}</option>
                @endforeach
            </x-select>
        </label>
        <div class="grid gap-4 sm:grid-cols-2">
            <label>Carga horária total <input name="workload_hours" type="number" min="1" max="1000" required value="{{ old('workload_hours', $proposal?->workload_hours) }}" class="mt-1 w-full rounded-xl border-slate-300"></label>
            <label>Horas por dia <input name="hours_per_day" type="number" min="0.5" max="24" step="0.5" required value="{{ old('hours_per_day', $proposal?->hours_per_day) }}" class="mt-1 w-full rounded-xl border-slate-300"></label>
        </div>
        <fieldset><legend>Dias da semana</legend><div class="mt-2 flex flex-wrap gap-3">
            @foreach (['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'] as $day => $label)
                <label class="rounded-lg bg-slate-100 px-3 py-2"><input type="checkbox" name="weekdays[]" value="{{ $day }}" @checked(in_array($day, old('weekdays', $proposal?->weekdays ?? [])))> {{ $label }}</label>
            @endforeach
        </div></fieldset>
        <label>Modalidade <x-select name="modality" class="mt-1 w-full rounded-xl border-slate-300">
            @foreach (['ead' => 'EAD', 'presencial' => 'Presencial', 'hibrido' => 'Híbrido'] as $value => $label)
                <option value="{{ $value }}" @selected(old('modality', $proposal?->modality) === $value)>{{ $label }}</option>
            @endforeach
        </x-select></label>
        <label>Recursos necessários <textarea name="resources" required rows="4" class="mt-1 w-full rounded-xl border-slate-300">{{ old('resources', $proposal?->resources) }}</textarea></label>
        @if ($errors->any())<div class="rounded-xl bg-red-50 p-4 text-red-700">{{ $errors->first() }}</div>@endif
        <button class="rounded-xl bg-[#142c59] px-5 py-3 font-semibold text-white">Enviar proposta</button>
    </form>
</div>
@endsection
