<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index () {
        $data = User::latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function show ($id) {
        $data = User::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function store (Request $request) {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user'
        ]);

        $data = User::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'User successfully created',
            'data' => $data
        ], 201);
    }

    public function destroy ($id) {
        $data = User::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'message' => 'User successfully deleted',
            'data' => $data
        ]);
    }
}
