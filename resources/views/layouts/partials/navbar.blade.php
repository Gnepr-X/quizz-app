<nav x-data="{ open: false }" class="sticky top-0 z-40 backdrop-blur-lg bg-white/80 border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-brand-600 to-accent-500 flex items-center justify-center shadow-lg shadow-brand-500/30 group-hover:scale-105 transition-transform">
                    <span class="text-white text-xl">🎯</span>
                </div>
                <div>
                    <span class="text-xl font-display font-extrabold text-gradient">QuizApp</span>
                    <p class="text-[10px] text-slate-400 font-medium tracking-widest uppercase -mt-1">Organisation</p>
                </div>
            </a>

            {{-- Liens desktop --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 rounded-xl text-sm font-semibold transition-all
                          {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    🏠 Mon espace
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.quizzes.index') }}"
                       class="px-4 py-2 rounded-xl text-sm font-semibold transition-all
                              {{ request()->routeIs('admin.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100' }}">
                        ⚙️ Administration
                    </a>
                @endif
            </div>

            {{-- Menu utilisateur --}}
            <div class="hidden md:flex items-center gap-3">
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="flex items-center gap-3 rounded-full pl-1 pr-4 py-1 bg-slate-100 hover:bg-slate-200 transition-colors">
                        <div class="h-9 w-9 rounded-full bg-gradient-to-br from-brand-500 to-accent-500 flex items-center justify-center text-white font-bold shadow-md">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-800 leading-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-slate-500 leading-tight">{{ auth()->user()->role?->name ?? 'Utilisateur' }}</p>
                        </div>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" @click.outside="open = false" x-transition
                         class="absolute right-0 mt-2 w-56 rounded-2xl bg-white shadow-xl border border-slate-100 overflow-hidden py-2">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                            👤 Mon profil
                        </a>
                        <hr class="my-1 border-slate-100">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50">
                                🚪 Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Mobile toggle --}}
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Menu mobile --}}
        <div x-show="open" x-transition class="md:hidden border-t border-slate-200 py-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-100">🏠 Mon espace</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.quizzes.index') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-100">⚙️ Administration</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-4 py-2 rounded-lg text-rose-600 hover:bg-rose-50">🚪 Déconnexion</button>
            </form>
        </div>
    </div>
</nav>