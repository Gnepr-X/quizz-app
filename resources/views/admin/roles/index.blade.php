@extends('layouts.admin')

@section('title', 'Rôles')

@section('admin-content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-display font-extrabold text-slate-800">🛡️ Statuts / Rôles</h1>
        <p class="text-sm text-slate-500">{{ $roles->count() }} rôle(s) défini(s)</p>
    </div>

    <div x-data="{ open: false }">
        <button @click="open = true" class="btn-primary">
            ✨ Nouveau rôle
        </button>

        {{-- MODAL --}}
        <div x-show="open" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-transition.opacity>

            <div @click="open = false"
                 class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            <div x-show="open"
                 x-transition.scale.origin.center
                 class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 animate-slide-up">

                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-display font-extrabold text-slate-800">
                        ✨ Nouveau rôle
                    </h2>
                    <button @click="open = false"
                            class="text-slate-400 hover:text-slate-600 text-2xl leading-none">
                        ×
                    </button>
                </div>

                @if($errors->any())
                    <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
                        ⚠️ {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.roles.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="label">Nom du rôle</label>
                        <input type="text" name="name" class="input"
                               placeholder="Ex : CC, RA, CAISSIERE, ADMIN"
                               value="{{ old('name') }}" required>
                        <p class="text-xs text-slate-500 mt-1">
                            Utilisez des majuscules pour uniformiser
                        </p>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" @click="open = false" class="btn-ghost">
                            Annuler
                        </button>
                        <button type="submit" class="btn-primary">
                            ✅ Créer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- TABLEAU --}}
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">#</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Nom</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Utilisateurs</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Quiz assignés</th>
                    <th class="text-right px-5 py-3 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($roles as $role)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-5 py-4 text-slate-400 font-mono">#{{ $role->id }}</td>
                        <td class="px-5 py-4">
                            <span class="badge-brand">🎖 {{ $role->name }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="font-semibold text-slate-700">{{ $role->users()->count() }}</span>
                            <span class="text-slate-400 text-xs">utilisateur(s)</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="font-semibold text-slate-700">{{ $role->quizzes()->count() }}</span>
                            <span class="text-slate-400 text-xs">quiz</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                  onsubmit="return confirm('Supprimer ce rôle ?')"
                                  class="inline">
                                @csrf @method('DELETE')
                                <button class="btn-ghost btn-sm text-rose-600 hover:bg-rose-50">
                                    🗑
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-400 py-10">
                            <div class="text-4xl mb-2">🛡️</div>
                            Aucun rôle défini
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection