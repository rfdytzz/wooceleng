<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class GoalController extends Controller
{
    public function index (Request $request) {
        $sort = $request->query('sort');

        $query = Goal::query();
        $query->with('transactions')->where('user_id', auth()->id());

        if ($sort === 'longest') {
            $query->oldest();
        } else if ($sort === 'largest') {
            $query->orderBy('target', 'desc');
        } else if ($sort === 'smallest') {
            $query->orderBy('target', 'asc');
        } else {
            $query->latest();
        }

        $data = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function show ($id) {
        $data = Goal::with('transactions')->where('user_id', auth()->id())->whereKey($id)->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function store (Request $request) {
        $validated = $request->validate([
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png,webp',
            'title' => 'required',
            'description' => 'nullable',
            'nominal' => 'required|min:1|lt:target',
            'target' => 'required|min:1',
            'currency' => 'nullable',
            'frequency' => 'required|in:daily,weekly,monthly',
        ]);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $data = Goal::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Goal successfully created',
            'data' => $data
        ]);
    }

    public function update (Request $request, $id) {
        $validated = $request->validate([
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png,webp',
            'title' => 'required',
            'description' => 'nullable',
            'nominal' => 'required|min:1|lt:target',
            'target' => 'required|min:1',
            'currency' => 'nullable',
            'frequency' => 'required|in:daily,weekly,monthly',
        ]);

        $data = Goal::whereKey($id)->where('user_id', $request->user())->firstOrFail();

        if ($validated['target'] < $data->amount) {
            throw ValidationException::withMessages([
                'message' => 'The target must be greater than the amount collected'
            ]);
        }

        if ($request->hasFile('thumbnail')) {
            if ($data->thumbnail && Storage::disk('public')->exists($data->thumbnail)) {
                Storage::disk('public')->delete($data->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $data->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Goal successfully updated',
            'data' => $data
        ]);
    }

    public function destroy ($id) {
        $data = Goal::whereKey($id)->where('user_id', auth()->user())->firstOrFail();
        $data->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Goal successfully deleted',
            'data' => $data
        ]);
    }
}
