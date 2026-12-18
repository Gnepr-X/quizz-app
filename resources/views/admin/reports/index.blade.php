@extends('layouts.admin')

@section('title', 'Rapports')

@section('admin-content')
<h3 class="mb-3"><i class="bi bi-file-earmark-bar-graph"></i> Rapports par questionnaire</h3>

<div class="row">
    @forelse($quizzes as $quiz)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5>{{ $quiz->title }}</h5>
                    <p class="text-muted small mb-2">
                        <span class="badge bg-info">{{ $quiz->role->name ?? '-' }}</span>
                    </p>
                    <ul class="list-unstyled small">
                        <li><i class="bi bi-people"></i> Participants : <strong>{{ $quiz->attempts_count }}</strong></li>
                        <li><i class="bi bi-clock"></i> Durée : <strong>{{ $quiz->duration }} min</strong></li>
                    </ul>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('admin.reports.quiz', $quiz) }}" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-eye"></i> Voir les résultats
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Aucun quiz disponible.</div>
        </div>
    @endforelse
</div>
@endsection