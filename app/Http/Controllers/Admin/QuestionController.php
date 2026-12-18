<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function store(Request $request, Category $category) {
        $request->validate([
            'question_text' => 'required',
            'points' => 'required|integer|min:1',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct' => 'required|integer',
        ]);

        $question = $category->questions()->create([
            'question_text' => $request->question_text,
            'points' => $request->points,
        ]);

        foreach ($request->options as $i => $text) {
            $question->options()->create([
                'option_text' => $text,
                'is_correct' => ($i == $request->correct),
            ]);
        }
        return back()->with('success', 'Question ajoutée');
    }
    public function destroy(Question $question) { $question->delete(); return back(); }
}
