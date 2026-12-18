@extends('layouts.admin')

@section('title', 'Nouveau quiz')

@section('admin-content')

<div class="max-w-3xl">
    <a href="{{ route('admin.quizzes.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-brand-600 mb-4">
        ← Retour aux quiz
    </a>

    <div class="mb-6">
        <h1 class="text-3xl font-display font-extrabold text-slate-800">✨ Créer un questionnaire</h1>
        <p class="text-slate-500">Définissez les paramètres principaux de votre quiz</p>
    </div>

    <form method="POST" action="{{ route('admin.quizzes.store') }}" class="space-y-6">
        @csrf

        @if($errors->any())
            <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4">
                <p class="font-semibold text-rose-800 mb-1">⚠️ Corrigez les erreurs suivantes :</p>
                <ul class="text-sm text-rose-700 list-disc list-inside">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        {{-- Informations --}}
        <div class="card p-6">
            <h2 class="font-display font-bold text-lg text-slate-800 mb-4">📝 Informations générales</h2>

            <div class="space-y-4">
                <div>
                    <label class="label">Titre du quiz <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" class="input" value="{{ old('title') }}"
                           placeholder="Ex : Évaluation procédures caisse" required>
                </div>

                <div>
                    <label class="label">Description</label>
                    <textarea name="description" rows="3" class="input"
                              placeholder="Décrivez brièvement l'objectif de ce quiz">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Paramètres --}}
        <div class="card p-6">
            <h2 class="font-display font-bold text-lg text-slate-800 mb-4">⚙️ Paramètres</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="label">Statut / Rôle ciblé <span class="text-rose-500">*</span></label>
                    <select name="role_id" class="input" required>
                        <option value="">— Choisir —</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Durée (minutes) <span class="text-rose-500">*</span></label>
                    <input type="number" name="duration" class="input" min="1"
                           value="{{ old('duration', 30) }}" required>
                </div>
            </div>
        </div>

        {{-- Message & activation --}}
        <div class="card p-6">
            <h2 class="font-display font-bold text-lg text-slate-800 mb-4">💬 Message & statut</h2>

            <div class="space-y-4">
                <div>
                    <label class="label">Message de remerciement</label>
                    <textarea name="thank_you_message" rows="2" class="input"
                              placeholder="Merci pour votre participation !">{{ old('thank_you_message', 'Merci pour votre participation !') }}</textarea>
                </div>

                <label class="flex items-center gap-3 p-4 rounded-xl bg-slate-50 cursor-pointer hover:bg-slate-100 transition-colors">
                    <input type="checkbox" name="is_active" value="1"
                           class="w-5 h-5 rounded text-brand-600 focus:ring-brand-500" checked>
                    <div>
                        <p class="font-semibold text-slate-800 text-sm">Activer immédiatement</p>
                        <p class="text-xs text-slate-500">Le quiz sera visible aux collaborateurs concernés</p>
                    </div>
                </label>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.quizzes.index') }}" class="btn-ghost">Annuler</a>
            <button type="submit" class="btn-primary btn-lg">
                ✨ Créer le quiz
            </button>
        </div>
    </form>
</div>

@endsection