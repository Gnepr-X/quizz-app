@extends('layouts.admin')

@section('title', 'Questionnaires')

@section('admin-content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-display font-extrabold text-slate-800">📚 Questionnaires</h1>
        <p class="text-sm text-slate-500">Gérez tous vos quiz</p>
    </div>
    <a href="{{ route('admin.quizzes.create') }}" class="btn-primary">
        ✨ Nouveau quiz
    </a>
</div>

@if($quizzes->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach($quizzes as $quiz)
            <div class="card-hover flex flex-col">
                <div class="h-2 bg-gradient-to-r from-brand-500 to-accent-500"></div>
                <div class="p-5 flex flex-col flex-1">
                    <div class="flex items-start justify-between mb-3">
                        <div class="h-11 w-11 rounded-xl bg-brand-100 flex items-center justify-center text-xl">📋</div>
                        <span class="{{ $quiz->is_active ? 'badge-success' : 'badge-slate' }}">
                            {{ $quiz->is_active ? '● Actif' : '○ Inactif' }}
                        </span>
                    </div>

                    <h3 class="font-display font-bold text-slate-800 mb-2 leading-tight">{{ $quiz->title }}</h3>
                    <p class="text-xs text-slate-500 mb-3 line-clamp-2">{{ $quiz->description ?? '—' }}</p>

                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="badge-info">🎖 {{ $quiz->role->name ?? '—' }}</span>
                        <span class="badge-brand">⏱ {{ $quiz->duration }} min</span>
                        <span class="badge-slate">❓ {{ $quiz->questions()->count() }}</span>
                        <span class="badge-slate">👥 {{ $quiz->attempts_count }}</span>
                    </div>

                    <!-- <div class="mt-auto flex gap-2">
                        <a href="{{ route('admin.quizzes.show', $quiz) }}" class="btn-primary btn-sm flex-1">
                            ⚙️ Gérer
                        </a>
                        <a href="{{ route('admin.reports.quiz', $quiz) }}" class="btn-ghost btn-sm">
                            📊
                        </a>
                        <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}"
                              onsubmit="return confirm('Supprimer ce quiz ?')">
                            @csrf @method('DELETE')
                            <button class="btn-ghost btn-sm text-rose-600 hover:bg-rose-50">🗑</button>
                        </form>
                    </div> -->
                    <div class="mt-auto flex gap-2">
                        <a href="{{ route('admin.quizzes.show', $quiz) }}" class="btn-primary btn-sm flex-1">
                            ⚙️ Gérer
                        </a>
                        <a href="{{ route('admin.reports.quiz', $quiz) }}" class="btn-ghost btn-sm" title="Rapports">
                            📊
                        </a>
                        <a href="{{ route('admin.reports.ranking-pdf', $quiz) }}" class="btn-ghost btn-sm" title="Classement PDF" target="_blank">
                            🏆
                        </a>
                        <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}"
                            onsubmit="return confirm('Supprimer ce quiz ?')">
                            @csrf @method('DELETE')
                            <button class="btn-ghost btn-sm text-rose-600 hover:bg-rose-50">🗑</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="card p-12 text-center">
        <div class="text-7xl mb-4">🎯</div>
        <h3 class="font-display font-bold text-2xl text-slate-700 mb-2">Aucun quiz pour l'instant</h3>
        <p class="text-slate-500 mb-6">Commencez par créer votre premier questionnaire</p>
        <a href="{{ route('admin.quizzes.create') }}" class="btn-primary">
            ✨ Créer mon premier quiz
        </a>
    </div>
@endif

@endsection