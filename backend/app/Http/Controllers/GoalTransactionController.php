<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Models\GoalTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GoalTransactionController extends Controller
{
    public function store (Request $request) {
        $validated = $request->validate([
            'goal_id' => 'required|integer|exists:goals,id',
            'nominal' => 'required|integer|min:1',
            'note' => 'required|string',
            'type' => 'required|in:in,out'
        ]);

        $data = DB::transaction(function () use ($validated) {
            $goal = Goal::whereKey($validated['goal_id'])->where('user_id', auth()->id())->firstOrFail();

            $remainingTarget = $goal->target - $goal->amount;

            if ($validated['nominal'] > $remainingTarget) {
                throw ValidationException::withMessages([
                    'message' => 'amount exceeds the target'
                ]);
            }

            if ($validated['type'] === 'in') {
                $goal->increment('amount', $validated['nominal']);

                $data = GoalTransaction::create([
                    'goal_id' => $validated['goal_id'],
                    'nominal' => $validated['nominal'],
                    'note' => $validated['note'],
                    'type' => $validated['type']
                ]);
            } else if ($validated['type'] === 'out') {
                if ($validated['nominal'] > $goal->amount) {
                    throw ValidationException::withMessages([
                        'message' => 'Withdrawal amount exceeds the current goal balance'
                    ]);
                }

                $goal->decrement('amount', $validated['nominal']);

                $data = GoalTransaction::create([
                    'goal_id' => $validated['goal_id'],
                    'nominal' => $validated['nominal'],
                    'note' => $validated['note'] ?? null,
                    'type' => $validated['type']
                ]);
            }
            
            return $data;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Goal transaction successfully created',
            'data' => $data
        ], 201);
    }

    public function update (Request $request, $id) {
        $validated = $request->validate([
            'note' => 'nullable|string'
        ]);

        $data = GoalTransaction::whereKey($id)->whereHas('goal', function ($query) { $query->where('user_id', auth()->id()); })->firstOrFail();
        $data->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Goal transaction successfully updated',
            'data' => $data
        ]);
    }

    public function destroy ($id) {
        $data = GoalTransaction::findOrFail($id);
        $goal = Goal::whereKey($data->goal_id)->where('user_id', auth()->user())->first();

        if (!$goal) {
            return response()->json([
                'status' => 'success',
                'message' => 'The goal for this transaction cannot be found',
            ], 404);
        }

        $goal->decrement('amount', $data->nominal);
        $data->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Goal transaction successfully deleted',
            'data' => $data
        ]);
    }
}
