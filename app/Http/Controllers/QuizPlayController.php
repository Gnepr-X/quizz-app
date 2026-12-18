<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Attempt;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizPlayController extends Controller
{
    public function dashboard() {
        $user = Auth::user();
        $quizzes = Quiz::where('role_id', $user->role_id)
            ->where('is_active', true)
            ->withCount('questions')
            ->get();

        $attempts = Attempt::where('user_id', $user->id)
            ->with('quiz')->latest()->get();

        return view('dashboard', compact('quizzes', 'attempts'));
    }

    public function start(Quiz $quiz) {
        // Vérifier que le quiz est bien destiné au rôle de l'utilisateur
        abort_unless($quiz->role_id === Auth::user()->role_id, 403);

        // Créer une tentative
        $attempt = Attempt::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'total_points' => $quiz->questions()->sum('points'),
        ]);

        $quiz->load('categories.questions.options');
        return view('quiz.play', compact('quiz', 'attempt'));
    }

    public function submit(Request $request, Quiz $quiz) {
        $attempt = Attempt::findOrFail($request->attempt_id);

        // Sécurité : temps écoulé ?
        $deadline = $attempt->started_at->addMinutes($quiz->duration);
        // On accepte quand même la soumission mais on tronque le temps
        $finishedAt = now()->min($deadline);

        $score = 0;
        foreach ($request->answers ?? [] as $questionId => $optionId) {
            $option = Option::find($optionId);
            $question = Question::find($questionId);
            $isCorrect = $option && $option->is_correct;

            Answer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $questionId,
                'option_id' => $optionId,
                'is_correct' => $isCorrect,
            ]);

            if ($isCorrect) $score += $question->points;
        }

        $attempt->update([
            'finished_at' => $finishedAt,
            'score' => $score,
        ]);

        return redirect()->route('quiz.result', $quiz);
    }

    public function result(Quiz $quiz) {
        $attempt = Attempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->latest()->firstOrFail();

        return view('quiz.result', [
            'quiz' => $quiz,
            'attempt' => $attempt,
            'message' => $quiz->thank_you_message ?? 'Merci pour votre participation !',
        ]);
    }
}
