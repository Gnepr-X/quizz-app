<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Quiz</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { text-align: center; color: #0d6efd; }
        .header-info { margin: 20px 0; padding: 15px; background: #f4f6f9; border-radius: 8px; }
        .header-info p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background: #0d6efd; color: white; }
        .correct { color: #198754; font-weight: bold; }
        .incorrect { color: #dc3545; font-weight: bold; }
        .score-box { margin-top: 20px; padding: 15px; background: #e7f1ff; border-left: 5px solid #0d6efd; }
        .footer { margin-top: 30px; font-size: 10px; text-align: center; color: #888; }
    </style>
</head>
<body>

<h1>Rapport de Quiz</h1>

<div class="header-info">
    <p><strong>Participant :</strong> {{ $attempt->user->name }}</p>
    <p><strong>Rôle :</strong> {{ $attempt->user->role->name ?? '-' }}</p>
    <p><strong>Email :</strong> {{ $attempt->user->email }}</p>
    <p><strong>Quiz :</strong> {{ $attempt->quiz->title }}</p>
    <p><strong>Date de passage :</strong> {{ $attempt->created_at->format('d/m/Y à H:i') }}</p>
    <p><strong>Durée du quiz :</strong> {{ $attempt->quiz->duration }} minutes</p>
</div>

<div class="score-box">
    <h2>Score final : {{ $attempt->score }} / {{ $attempt->total_points }}
        ({{ $attempt->total_points > 0 ? round(($attempt->score / $attempt->total_points) * 100) : 0 }}%)
    </h2>
</div>

<h3>Détail des réponses</h3>
<table>
    <thead>
        <tr>
            <th style="width: 50%;">Question</th>
            <th>Réponse donnée</th>
            <th style="width: 15%;">Résultat</th>
        </tr>
    </thead>
    <tbody>
        @foreach($attempt->answers as $a)
            <tr>
                <td>{{ $a->question->question_text }}</td>
                <td>{{ $a->option->option_text ?? 'Non répondu' }}</td>
                <td class="{{ $a->is_correct ? 'correct' : 'incorrect' }}">
                    {{ $a->is_correct ? '✅ Correct' : '❌ Incorrect' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Document généré automatiquement le {{ now()->format('d/m/Y à H:i') }}
</div>

</body>
</html>