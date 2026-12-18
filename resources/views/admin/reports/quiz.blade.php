@extends('layouts.admin')

@section('title', 'Rapport - ' . $quiz->title)

@section('admin-content')

{{-- EN-TÊTE --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('admin.reports.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-brand-600 mb-2">
            ← Retour aux rapports
        </a>
        <h1 class="text-3xl font-display font-extrabold text-slate-800">
            📊 Rapport : {{ $quiz->title }}
        </h1>
        <div class="flex flex-wrap gap-2 mt-2">
            <span class="badge-info">🎖 {{ $quiz->role->name ?? '—' }}</span>
            <span class="badge-brand">⏱ {{ $quiz->duration }} min</span>
            <span class="badge-slate">👥 {{ $attempts->count() }} participant(s)</span>
        </div>
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.reports.ranking-pdf', $quiz) }}"
           class="btn-primary"
           target="_blank">
            🏆 Télécharger le classement
        </a>
    </div>
</div>

{{-- STATISTIQUES --}}
@php
    $finished = $attempts->whereNotNull('finished_at');
    $avgScore = $finished->count() > 0 ? round($finished->avg('score'), 1) : 0;
    $bestScore = $finished->max('score') ?? 0;
    $successRate = $finished->count() > 0
        ? round(
            $finished->filter(fn ($a) => $a->total_points > 0 && ($a->score / $a->total_points) >= 0.5)->count()
            / $finished->count() * 100
        )
        : 0;
@endphp

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="card-hover p-5">
        <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-xl shadow-md mb-3">
            👥
        </div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Participants</p>
        <p class="text-2xl font-display font-extrabold text-slate-800 mt-1">{{ $attempts->count() }}</p>
    </div>

    <div class="card-hover p-5">
        <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center text-xl shadow-md mb-3">
            ✅
        </div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Terminés</p>
        <p class="text-2xl font-display font-extrabold text-slate-800 mt-1">{{ $finished->count() }}</p>
    </div>

    <div class="card-hover p-5">
        <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-violet-500 to-violet-600 flex items-center justify-center text-xl shadow-md mb-3">
            📈
        </div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Score moyen</p>
        <p class="text-2xl font-display font-extrabold text-slate-800 mt-1">{{ $avgScore }}</p>
    </div>

    <div class="card-hover p-5">
        <div class="h-11 w-11 rounded-xl bg-gradient-to-br from-amber-500 to-amber-600 flex items-center justify-center text-xl shadow-md mb-3">
            🏆
        </div>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Meilleur score</p>
        <p class="text-2xl font-display font-extrabold text-slate-800 mt-1">{{ $bestScore }}</p>
    </div>
</div>

{{-- TAUX DE RÉUSSITE --}}
<div class="card p-6 mb-6">
    <div class="flex items-center justify-between mb-3">
        <div>
            <h3 class="font-display font-bold text-lg text-slate-800">🎯 Taux de réussite</h3>
            <p class="text-xs text-slate-500">Pourcentage de participants ayant obtenu ≥ 50%</p>
        </div>
        <p class="text-3xl font-display font-extrabold text-brand-600">{{ $successRate }}%</p>
    </div>
    <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
        <div class="h-full bg-gradient-to-r from-brand-500 to-accent-500 rounded-full transition-all duration-1000"
             style="width: {{ $successRate }}%"></div>
    </div>
</div>

{{-- TABLEAU DES PARTICIPANTS --}}
<div class="flex items-center justify-between mb-4">
    <div>
        <h3 class="font-display font-bold text-lg text-slate-800">👥 Détail des participants</h3>
        <p class="text-xs text-slate-500">Liste complète triée par date</p>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Participant</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Rôle</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Démarré</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Terminé</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Score</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Performance</th>
                    <th class="text-right px-5 py-3 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($attempts as $attempt)
                    @php
                        $pct = $attempt->total_points > 0
                            ? round(($attempt->score / $attempt->total_points) * 100)
                            : 0;

                        if ($pct >= 80) {
                            $badgeClass = 'badge-success';
                            $badgeLabel = '🏆 Excellent';
                            $barColor   = 'emerald';
                        } elseif ($pct >= 60) {
                            $badgeClass = 'badge-info';
                            $badgeLabel = '👍 Bien';
                            $barColor   = 'blue';
                        } elseif ($pct >= 50) {
                            $badgeClass = 'badge-warning';
                            $badgeLabel = '⚠ Passable';
                            $barColor   = 'amber';
                        } else {
                            $badgeClass = 'badge-danger';
                            $badgeLabel = '❌ Insuffisant';
                            $barColor   = 'rose';
                        }
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-brand-500 to-accent-500 flex items-center justify-center text-white font-bold text-sm shadow-md">
                                    {{ strtoupper(substr($attempt->user->name, 0, 1)) }}
                                </div>
                                <span class="font-semibold text-slate-800">{{ $attempt->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="badge-info">{{ $attempt->user->role->name ?? '—' }}</span>
                        </td>
                        <td class="px-5 py-4 text-slate-500 text-xs">
                            {{ $attempt->started_at?->format('d/m/Y H:i') ?? '—' }}
                        </td>
                        <td class="px-5 py-4 text-slate-500 text-xs">
                            {{ $attempt->finished_at?->format('d/m/Y H:i') ?? '—' }}
                        </td>
                        <td class="px-5 py-4">
                            <strong class="text-slate-800">
                                {{ $attempt->score }} / {{ $attempt->total_points }}
                            </strong>
                        </td>
                        <td class="px-5 py-4">
                            @if($attempt->finished_at)
                                <div class="flex items-center gap-3">
                                    <div class="w-20 h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-{{ $barColor }}-500 rounded-full"
                                             style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="{{ $badgeClass }}">{{ $badgeLabel }} ({{ $pct }}%)</span>
                                </div>
                            @else
                                <span class="badge-warning">⏳ En cours</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            @if($attempt->finished_at)
                                <a href="{{ route('admin.reports.pdf', $attempt) }}"
                                   class="btn-ghost btn-sm text-rose-600 hover:bg-rose-50 inline-flex items-center gap-1">
                                    📄 PDF
                                </a>
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-slate-400 py-10">
                            <div class="text-4xl mb-2">📭</div>
                            Aucun participant pour ce quiz
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection