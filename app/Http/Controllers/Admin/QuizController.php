<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index() { return view('admin.quizzes.index', ['quizzes' => Quiz::with('role')->get()]); }
    public function create()
{
    return view('admin.quizzes.create', [
        'roles' => \App\Models\Role::all(),
    ]);
}
    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required',
            'role_id' => 'required|exists:roles,id',
            'duration' => 'required|integer|min:1',
            'thank_you_message' => 'nullable|string',
            'description' => 'nullable|string',
        ]);
        Quiz::create($data);
        return redirect()->route('admin.quizzes.index')->with('success', 'Quiz créé');
    }

    public function show(Quiz $quiz) {
        $quiz->load('categories.questions.options');
        return view('admin.quizzes.show', compact('quiz'));
    }
    public function destroy(Quiz $quiz) { $quiz->delete(); return back()->with('success', 'Quiz supprimé'); }
}
