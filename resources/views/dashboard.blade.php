@extends('layouts.app')

@section('title', 'Mon espace')

@section('content')

{{-- HERO --}}
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-600 via-brand-500 to-accent-500 p-8 md:p-10 mb-8 shadow-glow animate-slide-up">
    <div class="absolute top-0 right-0 text-[180px] opacity-10 leading-none select-none">🎯</div>
    <div class="relative">
        <p class="text-brand-100 font-medium mb-1">Bonjour 👋</p>
        <h1 class="text-3xl md:text-4xl font-display font-extrabold text-white mb-2">
            {{ auth()->user()->name }}
        </h1>
        <p class="text-brand-50/90 max-w-xl">
            Prêt à relever vos défis du jour ? Découvrez vos questionnaires disponibles ci-dessous.
        </p>

        @if(auth()->user()->role)
            <div class="mt-4 inline-flex items-center gap-2 bg-white/20 backdrop-blur rounded-full px-4 py-2 text-white text-sm font-semibold">
                🎖️ Statut : {{ auth()->user()->role->name }}
            </div>
        @endif
    </div>
</div>

{{-- STATS RAPIDES --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @php
        $finished = $attempts->whereNotNull('finished_at');
        $avgPct = $finished->count() > 0
            ? round($finished->avg(fn($a) => $a->total_points > 0 ? $a->score / $a->total_points * 100 : 0))
            : 0;
        $best = $finished->max('score') ?? 0;
        $available = $quizzes->count();
        $done = $finished->count();
    @endphp

    @foreach([
        ['📚', 'Quiz disponibles', $available, 'from-blue-500 to-blue-600'],
        ['✅', 'Quiz complétés', $done, 'from-emerald-500 to-emerald-600'],
        ['📈', 'Score moyen', $avgPct . '%', 'from-violet-500 to-violet-600'],
        ['🏆', 'Meilleur score', $best, 'from-amber-500 to-amber-600'],
    ] as $s)
        <div class="card-hover p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="h-11 w-11 rounded-xl bg-gradient-to-br {{ $s[3] }} flex items-center justify-center text-xl shadow-md">
                    {{ $s[0] }}
                </div>
            </div>
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ $s[1] }}</p>
            <p class="text-2xl font-display font-extrabold text-slate-800 mt-1">{{ $s[2] }}</p>
        </div>
    @endforeach
</div>

{{-- QUIZ DISPONIBLES --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <h2 class="text-2xl font-display font-extrabold text-slate-800">📝 Questionnaires disponibles</h2>
        <p class="text-sm text-slate-500">Sélectionnez un quiz pour commencer</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">
    @forelse($quizzes as $quiz)
        @php
            $alreadyDone = $attempts->where('quiz_id', $quiz->id)->whereNotNull('finished_at')->count() > 0;
        @endphp
        <div class="card-hover group flex flex-col">
            {{-- Bandeau décoratif --}}
            <div class="h-2 bg-gradient-to-r from-brand-500 via-violet-500 to-accent-500"></div>

            <div class="p-6 flex flex-col flex-1">
                <div class="flex items-start justify-between mb-3">
                    <div class="h-12 w-12 rounded-xl bg-brand-100 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        📋
                    </div>
                    @if($alreadyDone)
                        <span class="badge-success">✓ Terminé</span>
                    @else
                        <span class="badge-warning">⏳ À faire</span>
                    @endif
                </div>

                <h3 class="font-display font-bold text-lg text-slate-800 mb-1">{{ $quiz->title }}</h3>
                <p class="text-sm text-slate-500 line-clamp-2 mb-4">
                    {{ $quiz->description ?? 'Aucune description fournie.' }}
                </p>

                <div class="flex flex-wrap gap-2 mb-5">
                    <span class="badge-brand">⏱ {{ $quiz->duration }} min</span>
                    <span class="badge-info">❓ {{ $quiz->questions_count }} questions</span>
                    <span class="badge-slate">🎯 {{ $quiz->questions()->sum('points') }} pts</span>
                </div>

                <div class="mt-auto">
                    @if($alreadyDone)
                        <a href="{{ route('quiz.result', $quiz) }}" class="btn-ghost w-full">
                            👁 Voir mon résultat
                        </a>
                    @else
                        <a href="{{ route('quiz.start', $quiz) }}" class="btn-primary w-full">
                            ▶ Commencer le quiz
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full card p-10 text-center">
            <div class="text-6xl mb-4">🗂️</div>
            <h3 class="font-display font-bold text-xl text-slate-700 mb-2">Aucun questionnaire disponible</h3>
            <p class="text-slate-500">Revenez plus tard ou contactez votre administrateur.</p>
        </div>
    @endforelse
</div>

{{-- HISTORIQUE --}}
<div class="mb-5">
    <h2 class="text-2xl font-display font-extrabold text-slate-800">📜 Historique</h2>
    <p class="text-sm text-slate-500">Vos dernières tentatives</p>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Quiz</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Date</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Score</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Statut</th>
                    <th class="text-right px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($attempts as $attempt)
                    @php
                        $pct = $attempt->total_points > 0 ? round($attempt->score / $attempt->total_points * 100) : 0;
                        $color = $pct >= 70 ? 'emerald' : ($pct >= 50 ? 'amber' : 'rose');
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-5 py-4 font-semibold text-slate-800">{{ $attempt->quiz->title }}</td>
                        <td class="px-5 py-4 text-slate-500">{{ $attempt->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4">
                            @if($attempt->finished_at)
                                <div class="flex items-center gap-3">
                                    <div class="w-24 h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-{{ $color }}-500 rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="text-{{ $color }}-600 font-bold text-sm">{{ $pct }}%</span>
                                </div>
                            @else
                                <span class="badge-warning">En cours</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($attempt->finished_at)
                                <span class="badge-success">✓ Terminé</span>
                            @else
                                <span class="badge-warning">⏳ Non terminé</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            @if($attempt->finished_at)
                                <a href="{{ route('quiz.result', $attempt->quiz) }}"
                                   class="text-brand-600 hover:text-brand-800 font-semibold text-sm">
                                    Détails →
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-400 py-10">
                            <div class="text-4xl mb-2">📭</div>
                            Aucune tentative enregistrée
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection