@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">

    {{-- Sidebar --}}
    <aside class="hidden lg:block">
        <div class="sticky top-24 bg-gradient-to-b from-slate-900 to-slate-800 rounded-2xl p-4 shadow-xl">
            <div class="px-3 py-4 mb-2">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Administration</p>
            </div>

            <nav class="space-y-1">
                <a href="{{ route('admin.quizzes.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.quizzes.*') ? 'active' : '' }}">
                    <span class="text-xl">📚</span>
                    <span>Questionnaires</span>
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <span class="text-xl">👥</span>
                    <span>Utilisateurs</span>
                </a>
                <a href="{{ route('admin.roles.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                    <span class="text-xl">🛡️</span>
                    <span>Rôles / Statuts</span>
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <span class="text-xl">📊</span>
                    <span>Rapports</span>
                </a>
            </nav>

            <div class="mt-6 p-4 rounded-xl bg-gradient-to-br from-brand-500/20 to-accent-500/20 border border-white/10">
                <p class="text-xs text-slate-300 leading-relaxed">
                    💡 <strong class="text-white">Astuce</strong><br>
                    Créez d'abord les rôles, puis les utilisateurs, et enfin les quiz.
                </p>
            </div>
        </div>
    </aside>

    {{-- Contenu --}}
    <main class="min-w-0 animate-fade-in">
        {{-- Sidebar mobile --}}
        <div class="lg:hidden mb-4 overflow-x-auto">
            <div class="flex gap-2 pb-2">
                <a href="{{ route('admin.quizzes.index') }}" class="btn-ghost btn-sm whitespace-nowrap">📚 Quiz</a>
                <a href="{{ route('admin.users.index') }}" class="btn-ghost btn-sm whitespace-nowrap">👥 Users</a>
                <a href="{{ route('admin.roles.index') }}" class="btn-ghost btn-sm whitespace-nowrap">🛡️ Rôles</a>
                <a href="{{ route('admin.reports.index') }}" class="btn-ghost btn-sm whitespace-nowrap">📊 Rapports</a>
            </div>
        </div>

        @yield('admin-content')
    </main>
</div>
@endsection