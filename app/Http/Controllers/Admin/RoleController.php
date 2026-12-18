<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index() { return view('admin.roles.index', ['roles' => Role::all()]); }
    public function store(Request $request) {
        $request->validate(['name' => 'required|unique:roles']);
        Role::create($request->only('name'));
        return back()->with('success', 'Rôle créé');
    }
    public function destroy(Role $role) { $role->delete(); return back(); }
}
