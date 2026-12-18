@extends('layouts.admin')

@section('title', 'Utilisateurs')

@section('admin-content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-display font-extrabold text-slate-800">👥 Utilisateurs</h1>
        <p class="text-sm text-slate-500">{{ $users->count() }} utilisateur(s) enregistré(s)</p>
    </div>

    <div x-data="{ open: false }">
        <button @click="open = true" class="btn-primary">
            ✨ Nouvel utilisateur
        </button>

        {{-- MODAL --}}
        <div x-show="open" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4"
             x-transition.opacity>

            {{-- Overlay --}}
            <div @click="open = false"
                 class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

            {{-- Contenu --}}
            <div x-show="open"
                 x-transition.scale.origin.center
                 class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6 animate-slide-up">

                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xl font-display font-extrabold text-slate-800">
                        ✨ Nouvel utilisateur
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

                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="label">Nom complet</label>
                        <input type="text" name="name" class="input" value="{{ old('name') }}" required>
                    </div>

                    <div>
                        <label class="label">Adresse email</label>
                        <input type="email" name="email" class="input" value="{{ old('email') }}" required>
                    </div>

                    <div>
                        <label class="label">Mot de passe</label>
                        <input type="text" name="password" class="input" minlength="6" required>
                        <p class="text-xs text-slate-500 mt-1">Minimum 6 caractères</p>
                    </div>

                    <div>
                        <label class="label">Rôle / Statut</label>
                        <select name="role_id" class="input" required>
                            <option value="">— Choisir —</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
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
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Nom</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Email</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Rôle</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Créé le</th>
                    <th class="text-right px-5 py-3 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-brand-500 to-accent-500 flex items-center justify-center text-white font-bold text-sm shadow-md">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="font-semibold text-slate-800">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-500">{{ $user->email }}</td>
                        <td class="px-5 py-4">
                            @if($user->role)
                                <span class="badge-info">🎖 {{ $user->role->name }}</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-slate-500">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-4 text-right">
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('Supprimer cet utilisateur ?')"
                                  class="inline">
                                @csrf @method('DELETE')
                                <button class="btn-ghost btn-sm text-rose-600 hover:bg-rose-50"
                                        {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                    🗑
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-400 py-10">
                            <div class="text-4xl mb-2">👤</div>
                            Aucun utilisateur enregistré
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection