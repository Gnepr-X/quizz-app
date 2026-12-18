<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Classement — {{ $quiz->title }}</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 20px;
        }

        /* ---- Header ---- */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #6366f1;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 20px;
            margin: 0 0 4px;
            color: #4338ca;
        }
        .header .subtitle {
            color: #64748b;
            font-size: 11px;
        }
        .header .meta {
            text-align: right;
            font-size: 10px;
            color: #64748b;
        }
        .header .meta strong {
            color: #1e293b;
            font-size: 11px;
        }

        /* ---- Stats ---- */
        .stats {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 6px 0;
        }
        .stats td {
            background: #f1f5f9;
            padding: 10px 12px;
            border-left: 4px solid #6366f1;
            border-radius: 4px;
            width: 25%;
        }
        .stats .label {
            font-size: 9px;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
        }
        .stats .value {
            font-size: 18px;
            font-weight: bold;
            color: #4338ca;
            margin-top: 2px;
        }

        /* ---- Podium ---- */
        .podium {
            width: 100%;
            margin: 0 auto 20px;
            border-collapse: separate;
            border-spacing: 8px 0;
        }
        .podium td {
            width: 33.33%;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            vertical-align: top;
        }
        .podium .gold   { background: linear-gradient(135deg, #fef3c7, #fde68a); border: 2px solid #f59e0b; }
        .podium .silver { background: linear-gradient(135deg, #f1f5f9, #e2e8f0); border: 2px solid #94a3b8; }
        .podium .bronze { background: linear-gradient(135deg, #fed7aa, #fdba74); border: 2px solid #ea580c; }
        .podium .medal  { font-size: 24px; }
        .podium .name   { font-weight: bold; font-size: 12px; margin-top: 4px; }
        .podium .role   { font-size: 9px; color: #64748b; text-transform: uppercase; }
        .podium .score  { font-weight: bold; font-size: 14px; margin-top: 6px; color: #4338ca; }

        /* ---- Tableau classement ---- */
        table.ranking {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.ranking thead th {
            background: #4338ca;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table.ranking tbody tr {
            border-bottom: 1px solid #e2e8f0;
        }
        table.ranking tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        table.ranking tbody td {
            padding: 7px 10px;
        }

        /* Badges de rang */
        .rank {
            display: inline-block;
            width: 24px;
            height: 24px;
            line-height: 24px;
            text-align: center;
            border-radius: 50%;
            font-weight: bold;
            background: #e2e8f0;
            color: #475569;
            font-size: 10px;
        }
        .rank-1 { background: #f59e0b; color: #fff; }
        .rank-2 { background: #94a3b8; color: #fff; }
        .rank-3 { background: #ea580c; color: #fff; }

        /* Badges de performance */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-excellent { background: #d1fae5; color: #065f46; }
        .badge-bien      { background: #dbeafe; color: #1e40af; }
        .badge-passable  { background: #fef3c7; color: #92400e; }
        .badge-faible    { background: #fee2e2; color: #991b1b; }

        /* Barre de progression */
        .progress {
            width: 80px;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            display: inline-block;
            vertical-align: middle;
            margin-right: 6px;
        }
        .progress-bar {
            height: 100%;
            border-radius: 3px;
        }
        .progress-bar.green  { background: #10b981; }
        .progress-bar.blue   { background: #3b82f6; }
        .progress-bar.amber  { background: #f59e0b; }
        .progress-bar.red    { background: #ef4444; }

        /* Footer */
        .footer {
            margin-top: 30px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <div>
            <h1>🏆 Classement Final</h1>
            <div class="subtitle">{{ $quiz->title }}</div>
            <div class="subtitle">
                Rôle ciblé : <strong>{{ $quiz->role->name ?? '—' }}</strong>
                &nbsp;•&nbsp;
                Durée : <strong>{{ $quiz->duration }} min</strong>
            </div>
        </div>
        <div class="meta">
            <div>Généré le</div>
            <strong>{{ now()->format('d/m/Y à H:i') }}</strong>
        </div>
    </div>

    {{-- STATISTIQUES --}}
    <table class="stats">
        <tr>
            <td>
                <div class="label">Participants</div>
                <div class="value">{{ $stats['total_participants'] }}</div>
            </td>
            <td>
                <div class="label">Score moyen</div>
                <div class="value">{{ round($stats['average_score'], 1) }}</div>
            </td>
            <td>
                <div class="label">Meilleur score</div>
                <div class="value">{{ $stats['best_score'] }}</div>
            </td>
            <td>
                <div class="label">Taux de réussite</div>
                <div class="value">{{ $stats['success_rate'] }}%</div>
            </td>
        </tr>
    </table>

    {{-- PODIUM --}}
    @if($ranking->count() >= 3)
        <table class="podium">
            <tr>
                <td class="silver">
                    <div class="medal">🥈</div>
                    <div class="name">{{ $ranking[1]->user->name }}</div>
                    <div class="role">{{ $ranking[1]->user->role->name ?? '—' }}</div>
                    <div class="score">{{ $ranking[1]->score }} pts</div>
                </td>
                <td class="gold">
                    <div class="medal">🥇</div>
                    <div class="name">{{ $ranking[0]->user->name }}</div>
                    <div class="role">{{ $ranking[0]->user->role->name ?? '—' }}</div>
                    <div class="score">{{ $ranking[0]->score }} pts</div>
                </td>
                <td class="bronze">
                    <div class="medal">🥉</div>
                    <div class="name">{{ $ranking[2]->user->name }}</div>
                    <div class="role">{{ $ranking[2]->user->role->name ?? '—' }}</div>
                    <div class="score">{{ $ranking[2]->score }} pts</div>
                </td>
            </tr>
        </table>
    @endif

    {{-- TABLEAU DU CLASSEMENT --}}
    <table class="ranking">
        <thead>
            <tr>
                <th style="width: 50px;">Rang</th>
                <th>Participant</th>
                <th style="width: 100px;">Rôle</th>
                <th style="width: 100px;">Score</th>
                <th style="width: 180px;">Performance</th>
                <th style="width: 110px;">Terminé le</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ranking as $attempt)
                @php
                    $pct = $attempt->total_points > 0
                        ? round(($attempt->score / $attempt->total_points) * 100)
                        : 0;

                    if ($pct >= 80) {
                        $badgeClass = 'badge-excellent';
                        $badgeLabel = '🏆 Excellent';
                        $barClass   = 'green';
                    } elseif ($pct >= 60) {
                        $badgeClass = 'badge-bien';
                        $badgeLabel = '👍 Bien';
                        $barClass   = 'blue';
                    } elseif ($pct >= 50) {
                        $badgeClass = 'badge-passable';
                        $badgeLabel = '⚠ Passable';
                        $barClass   = 'amber';
                    } else {
                        $badgeClass = 'badge-faible';
                        $badgeLabel = '❌ Insuffisant';
                        $barClass   = 'red';
                    }
                @endphp
                <tr>
                    <td>
                        <span class="rank rank-{{ $attempt->rank <= 3 ? $attempt->rank : '' }}">
                            {{ $attempt->rank }}
                        </span>
                    </td>
                    <td><strong>{{ $attempt->user->name }}</strong></td>
                    <td>{{ $attempt->user->role->name ?? '—' }}</td>
                    <td><strong>{{ $attempt->score }} / {{ $attempt->total_points }}</strong></td>
                    <td>
                        <div class="progress">
                            <div class="progress-bar {{ $barClass }}" style="width: {{ $pct }}%"></div>
                        </div>
                        <span class="badge {{ $badgeClass }}">{{ $badgeLabel }} ({{ $pct }}%)</span>
                    </td>
                    <td>{{ $attempt->finished_at?->format('d/m/Y H:i') ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #94a3b8;">
                        Aucun participant n'a terminé ce quiz.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Rapport généré automatiquement par QuizApp — {{ config('app.name') }}
    </div>

</body>
</html>