@extends('layouts.app')

@section('title', 'Résultat — ' . $quiz->title)

@section('content')
<div class="max-w-3xl mx-auto">
    @php
        $pct = $attempt->total_points > 0 ? round($attempt->score / $attempt->total_points * 100) : 0;
        $config = $pct >= 80
            ? ['🎉', 'Excellent !', 'from-emerald-500 to-teal-500', 'emerald']
            : ($pct >= 60
                ? ['👍', 'Bien joué !', 'from-blue-500 to-indigo-500', 'blue']
                : ($pct >= 50
                    ? ['😊', 'Passable', 'from-amber-500 to-orange-500', 'amber']
                    : ['😅', 'Peut mieux faire', 'from-rose-500 to-red-500', 'rose']));
    @endphp

    {{-- Carte résultat --}}
    <div class="card overflow-hidden animate-slide-up">
        <div class="bg-gradient-to-br {{ $config[2] }} p-8 text-center text-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 text-[200px] leading-none flex items-center justify-center pointer-events-none">
                {{ $config[0] }}
            </div>
            <div class="relative">
                <div class="text-6xl mb-3">{{ $config[0] }}</div>
                <h1 class="font-display font-extrabold text-3xl mb-1">{{ $config[1] }}</h1>
                <p class="text-white/90">{{ $message }}</p>
            </div>
        </div>

        <div class="p-8">
            {{-- Score circulaire --}}
            <div class="flex justify-center mb-8">
                <div class="relative w-48 h-48">
                    <svg class="w-full h-full -rotate-90">
                        <circle cx="96" cy="96" r="88" stroke="#e2e8f0" stroke-width="14" fill="none"/>
                        <circle cx="96" cy="96" r="88" stroke="currentColor" stroke-width="14" fill="none"
                                stroke-linecap="round" stroke-dasharray="553"
                                stroke-dashoffset="{{ 553 - (553 * $pct / 100) }}"
                                class="text-{{ $config[3] }}-500 transition-all duration-1000"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <p class="text-5xl font-display font-extrabold text-slate-800">{{ $pct }}%</p>
                        <p class="text-sm text-slate-500 font-medium">{{ $attempt->score }} / {{ $attempt->total_points }} pts</p>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-4 mb-8">
                <div class="text-center p-4 rounded-2xl bg-slate-50">
                    <p class="text-2xl font-display font-extrabold text-emerald-600">{{ $attempt->score }}</p>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Bonnes réponses</p>
                </div>
                <div class="text-center p-4 rounded-2xl bg-slate-50">
                    <p class="text-2xl font-display font-extrabold text-rose-600">{{ $attempt->total_points - $attempt->score }}</p>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Manqués</p>
                </div>
                <div class="text-center p-4 rounded-2xl bg-slate-50">
                    <p class="text-2xl font-display font-extrabold text-brand-600">
                        @if($attempt->finished_at)
                            {{ $attempt->started_at->diffInMinutes($attempt->finished_at) }}
                        @else
                            —
                        @endif
                    </p>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Minutes</p>
                </div>
            </div>

            <div class="flex gap-3 justify-center">
                <a href="{{ route('dashboard') }}" class="btn-primary">
                    🏠 Retour à mon espace
                </a>
            </div>
        </div>
    </div>
</div>
@endsection