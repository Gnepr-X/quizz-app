@extends('layouts.admin')

@section('title', $quiz->title)

@section('admin-content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('admin.quizzes.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-brand-600 mb-2">
            ← Retour
        </a>
        <h1 class="text-3xl font-display font-extrabold text-slate-800">{{ $quiz->title }}</h1>
        <div class="flex flex-wrap gap-2 mt-2">
            <span class="badge-info">🎖 {{ $quiz->role->name }}</span>
            <span class="badge-brand">⏱ {{ $quiz->duration }} min</span>
            <span class="badge-slate">❓ {{ $quiz->questions()->count() }} questions</span>
            <span class="badge-slate">🎯 {{ $quiz->questions()->sum('points') }} pts</span>
        </div>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.reports.quiz', $quiz) }}" class="btn-ghost">
            📊 Résultats détaillés
        </a>
        <a href="{{ route('admin.reports.ranking-pdf', $quiz) }}" class="btn-primary" target="_blank">
            🏆 Classement PDF
        </a>
    </div>
</div>

{{-- Ajouter une catégorie --}}
<div class="card p-6 mb-6">
    <h2 class="font-display font-bold text-lg text-slate-800 mb-4">📁 Ajouter une catégorie</h2>
    <form method="POST" action="{{ route('admin.categories.store', $quiz) }}" class="flex flex-wrap gap-3">
        @csrf
        <input type="text" name="title" class="input flex-1 min-w-[200px]"
               placeholder="Ex : Connaissance produit, Procédures…" required>
        <button class="btn-primary">➕ Ajouter</button>
    </form>
</div>

{{-- Catégories --}}
@forelse($quiz->categories as $catIndex => $cat)
    <div class="card mb-6 overflow-hidden">
        <div class="bg-gradient-to-r from-slate-800 to-slate-700 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3 text-white">
                <div class="h-9 w-9 rounded-lg bg-white/20 flex items-center justify-center font-bold">
                    {{ $catIndex + 1 }}
                </div>
                <div>
                    <h3 class="font-display font-bold">{{ $cat->title }}</h3>
                    <p class="text-xs text-slate-300">{{ count($cat->questions) }} question(s)</p>
                    
                </div>
            </div>
            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                  onsubmit="return confirm('Supprimer cette catégorie ?')">
                @csrf @method('DELETE')
                <button class="text-rose-300 hover:text-rose-100 text-sm font-semibold">🗑 Supprimer</button>
            </form>
        </div>

        <div class="p-6 space-y-4">
            @foreach($cat->questions as $q)
                <div class="rounded-2xl border border-slate-100 bg-slate-50/50 p-4">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <p class="font-semibold text-slate-800 flex-1">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-brand-100 text-brand-700 text-xs font-bold mr-2">
                                {{ $loop->iteration }}
                            </span>
                            {{ $q->question_text }}
                        </p>
                        <div class="flex items-center gap-2">
                            <span class="badge-info">{{ $q->points }} pt(s)</span>
                            <form method="POST" action="{{ route('admin.questions.destroy', $q) }}"
                                  onsubmit="return confirm('Supprimer cette question ?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-500 hover:text-rose-700 text-sm">✕</button>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        @foreach($q->options as $opt)
                            <div class="flex items-center gap-2 px-3 py-2 rounded-lg
                                        {{ $opt->is_correct ? 'bg-emerald-50 border border-emerald-200' : 'bg-white border border-slate-100' }}">
                                <span>{{ $opt->is_correct ? '✅' : '⚪' }}</span>
                                <span class="text-sm {{ $opt->is_correct ? 'font-semibold text-emerald-700' : 'text-slate-600' }}">
                                    {{ $opt->option_text }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Ajouter une question --}}
            <div x-data="{ open: false }" class="border-t border-slate-100 pt-4">
                <button @click="open = !open" class="btn-ghost btn-sm">
                    <span x-text="open ? '− Fermer' : '➕ Ajouter une question'"></span>
                </button>

                <div x-show="open" x-transition class="mt-4 p-4 rounded-2xl bg-brand-50/50 border border-brand-100">
                    <form method="POST" action="{{ route('admin.questions.store', $cat) }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-[1fr_120px] gap-3">
                            <input type="text" name="question_text" class="input" placeholder="Énoncé de la question" required>
                            <input type="number" name="points" class="input" value="1" min="1" placeholder="Points" required>
                        </div>

                        @for($i = 0; $i < 4; $i++)
                            <div class="flex items-center gap-3">
                                <input type="radio" name="correct" value="{{ $i }}" {{ $i === 0 ? 'checked' : '' }}
                                       class="w-5 h-5 text-brand-600 focus:ring-brand-500">
                                <input type="text" name="options[]" class="input flex-1"
                                       placeholder="Option {{ $i + 1 }}"
                                       {{ $i < 2 ? 'required' : '' }}>
                            </div>
                        @endfor

                        <p class="text-xs text-slate-500">💡 Sélectionnez la bonne réponse via le bouton radio</p>

                        <button class="btn-success w-full">💾 Enregistrer la question</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card p-12 text-center">
        <div class="text-7xl mb-4">📁</div>
        <h3 class="font-display font-bold text-2xl text-slate-700 mb-2">Aucune catégorie</h3>
        <p class="text-slate-500">Ajoutez une catégorie pour commencer à créer des questions.</p>
    </div>
@endforelse

@endsection