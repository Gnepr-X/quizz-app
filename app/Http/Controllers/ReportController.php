<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Quiz;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Liste des quiz avec compteur de tentatives
     */
    public function index()
    {
        $quizzes = Quiz::with('role')
            ->withCount('attempts')
            ->latest()
            ->get();

        return view('admin.reports.index', compact('quizzes'));
    }

    /**
 * PDF du classement d'un quiz
 */
    public function rankingPdf(Quiz $quiz)
    {
        // Récupère uniquement les tentatives terminées, triées par score décroissant
        $attempts = Attempt::where('quiz_id', $quiz->id)
            ->whereNotNull('finished_at')
            ->with('user.role')
            ->orderByDesc('score')
            ->orderBy('finished_at')
            ->get();

        // Statistiques
        $stats = [
            'total_participants' => $attempts->count(),
            'average_score'      => $attempts->avg('score') ?? 0,
            'best_score'         => $attempts->max('score') ?? 0,
            'worst_score'        => $attempts->min('score') ?? 0,
            'success_rate'       => $attempts->count() > 0
                ? round(
                    $attempts->filter(fn ($a) => $a->total_points > 0 && ($a->score / $a->total_points) >= 0.5)->count()
                    / $attempts->count() * 100
                )
                : 0,
        ];

        // Classement avec rang
        $ranking = $attempts->values()->map(function ($attempt, $index) {
            $attempt->rank = $index + 1;
            return $attempt;
        });

        $pdf = Pdf::loadView('admin.reports.ranking-pdf', [
            'quiz'    => $quiz,
            'ranking' => $ranking,
            'stats'   => $stats,
        ]);

        $filename = 'classement-' . str_replace(' ', '-', $quiz->title) . '.pdf';

        return $pdf->download($filename);
    }
    /**
     * Rapport détaillé pour un quiz
     */
    public function quizReport(Quiz $quiz)
    {
        $attempts = Attempt::where('quiz_id', $quiz->id)
            ->with('user.role')
            ->latest()
            ->get();

        return view('admin.reports.quiz', compact('quiz', 'attempts'));
    }

    /**
     * Génération PDF pour une tentative
     */
    public function pdf(Attempt $attempt)
    {
        $attempt->load('user.role', 'quiz', 'answers.question', 'answers.option');

        $pdf = Pdf::loadView('admin.reports.pdf', compact('attempt'));

        $filename = 'rapport-' . str_replace(' ', '-', $attempt->user->name) . '-' . $attempt->quiz->id . '.pdf';

        return $pdf->download($filename);
    }
}