<x-guest-layout>
    <div class="text-center mb-8">
        <div class="inline-flex h-16 w-16 rounded-2xl bg-gradient-to-br from-brand-600 to-accent-500 items-center justify-center shadow-glow mb-4">
            <span class="text-3xl">🎯</span>
        </div>
        <h1 class="text-3xl font-display font-extrabold text-gradient">Bienvenue</h1>
        <p class="text-slate-500 mt-2">Connectez-vous à votre espace QuizApp</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="label">📧 Adresse email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="input" placeholder="vous@exemple.com" required autofocus>
            @error('email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label">🔒 Mot de passe</label>
            <input type="password" name="password" class="input" placeholder="••••••••" required>
            @error('password') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                <input type="checkbox" name="remember" class="rounded text-brand-600 focus:ring-brand-500">
                Se souvenir de moi
            </label>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-brand-600 hover:text-brand-800 font-semibold">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-primary btn-lg w-full">
            🚀 Se connecter
        </button>
    </form>
</x-guest-layout>