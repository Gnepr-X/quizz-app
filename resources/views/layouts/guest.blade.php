<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'QuizApp') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-600 via-brand-500 to-accent-500 flex items-center justify-center p-4 relative overflow-hidden">

    {{-- Décor --}}
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-20 left-20 w-72 h-72 bg-white/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-accent-400/30 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-10 animate-slide-up">
            {{ $slot }}
        </div>

        <p class="text-center text-white/80 text-sm mt-6">
            © {{ date('Y') }} QuizApp — Tous droits réservés
        </p>
    </div>
</body>
</html>