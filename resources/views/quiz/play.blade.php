@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Sticky header avec chrono --}}
    <div class="sticky top-20 z-30 mb-6">
        <div class="card p-5 flex items-center justify-between shadow-xl border-brand-100">
            <div class="min-w-0">
                <h1 class="text-lg md:text-xl font-display font-extrabold text-slate-800 truncate">
                    {{ $quiz->title }}
                </h1>
                <p class="text-xs text-slate-500">
                    {{ $quiz->questions()->count() }} questions · {{ $quiz->questions()->sum('points') }} points
                </p>
            </div>
            <div id="timer" class="flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-bold shadow-lg shadow-amber-500/30">
                <span>⏱</span>
                <span id="time-display" class="font-mono text-lg">--:--</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('quiz.submit', $quiz) }}" id="quizForm">
        @csrf
        <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">

        @php $globalIndex = 0; @endphp

        @foreach($quiz->categories as $catIndex => $cat)
            <div class="mb-8">
                {{-- En-tête catégorie --}}
                <div class="flex items-center gap-3 mb-4">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-violet-500 to-brand-500 flex items-center justify-center text-white font-bold shadow-md">
                        {{ $catIndex + 1 }}
                    </div>
                    <div>
                        <h2 class="font-display font-bold text-lg text-slate-800">{{ $cat->title }}</h2>
                        <p class="text-xs text-slate-500">{{ $cat->questions->count() }} question(s)</p>
                    </div>
                </div>

                {{-- Questions --}}
                @foreach($cat->questions as $q)
                    @php $globalIndex++; @endphp
                    <div class="card p-6 mb-4 animate-slide-up" style="animation-delay: {{ $globalIndex * 30 }}ms">
                        <div class="flex items-start justify-between gap-3 mb-4">
                            <p class="font-semibold text-slate-800 leading-relaxed">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-brand-100 text-brand-700 text-xs font-bold mr-2">
                                    {{ $globalIndex }}
                                </span>
                                {{ $q->question_text }}
                            </p>
                            <span class="badge-brand whitespace-nowrap">{{ $q->points }} pt(s)</span>
                        </div>

                        <div class="space-y-2">
                            @foreach($q->options as $opt)
                                <label class="flex items-center gap-3 p-4 rounded-xl border-2 border-slate-100 cursor-pointer
                                              hover:border-brand-300 hover:bg-brand-50/50 transition-all
                                              has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $opt->id }}"
                                           class="w-5 h-5 text-brand-600 focus:ring-brand-500 border-slate-300">
                                    <span class="text-sm font-medium text-slate-700">{{ $opt->option_text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        {{-- Submit --}}
        <div class="sticky bottom-4 mt-8">
            <div class="card p-4 flex items-center justify-between bg-white/95 backdrop-blur border-brand-100 shadow-xl">
                <p class="text-sm text-slate-600 hidden md:block">
                    ✏️ Vérifiez vos réponses avant de soumettre
                </p>
                <button type="submit" id="submitBtn" class="btn-success btn-lg">
                    ✅ Terminer le quiz
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const durationSec = {{ $quiz->duration }} * 60;
    const startedAt = new Date("{{ $attempt->started_at->toIso8601String() }}").getTime();
    const deadline = startedAt + durationSec * 1000;
    let submitted = false;

    function tick() {
        if (submitted) return;
        const remaining = Math.max(0, Math.floor((deadline - Date.now()) / 1000));
        const m = String(Math.floor(remaining / 60)).padStart(2, '0');
        const s = String(remaining % 60).padStart(2, '0');

        document.getElementById('time-display').textContent = `${m}:${s}`;

        const timer = document.getElementById('timer');
        if (remaining <= 60) {
            timer.className = 'flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-rose-500 to-red-600 text-white font-bold shadow-lg shadow-rose-500/30 animate-pulse';
        }

        if (remaining <= 0) {
            submitted = true;
            Swal.fire({
                icon: 'warning',
                title: '⏰ Temps écoulé !',
                text: 'Vos réponses vont être soumises automatiquement.',
                timer: 2000,
                showConfirmButton: false,
                willClose: () => document.getElementById('quizForm').submit()
            });
        }
    }
    tick();
    setInterval(tick, 1000);

    window.addEventListener('beforeunload', (e) => {
        if (!submitted) { e.preventDefault(); e.returnValue = ''; }
    });

    document.getElementById('quizForm').addEventListener('submit', function(e) {
        if (submitted) return;
        e.preventDefault();
        const unanswered = document.querySelectorAll('input[type="radio"]:checked').length;
        const total = {{ $quiz->questions()->count() }};
        const msg = unanswered < total
            ? `Vous avez répondu à ${unanswered}/${total} questions. Continuer ?`
            : 'Voulez-vous vraiment soumettre le quiz ?';

        Swal.fire({
            title: 'Confirmation',
            text: msg,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Oui, soumettre',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#6366f1',
        }).then((r) => {
            if (r.isConfirmed) {
                submitted = true;
                e.target.submit();
            }
        });
    });
</script>
@endpush