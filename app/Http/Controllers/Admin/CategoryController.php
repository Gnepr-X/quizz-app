<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request, Quiz $quiz) {
        $request->validate(['title' => 'required']);
        $quiz->categories()->create($request->only('title'));
        return back();
    }
    public function destroy(Category $category) { $category->delete(); return back(); }
}
