<?php

namespace App\Http\Controllers;

use App\Models\WorkoutExercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WorkoutExerciseController extends Controller
{
    public function store(Request $request)
    {
        $rules = [
            'workout_id' => 'required|integer|exists:workouts,id',
            'exercise_id' => 'required|integer|exists:exercises,id',
            'status' => 'sometimes|in:pending,done',
            'description' => 'nullable|string|max:65535',
            'notes' => 'nullable|string|max:65535',
            'sets' => 'nullable|integer|min:1|max:999',
            'reps' => 'nullable|integer|min:1|max:9999',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $workoutExercise = WorkoutExercise::create($validated);

        return response()->json([
            'message' => 'Workout Exercise created successfully',
            'workout_exercise' => $workoutExercise
        ], 201);
    }

    public function update(Request $request, $id, $exerciseId)
    {
        $rules = [
            'status' => 'sometimes|in:pending,done',
            'description' => 'nullable|string|max:65535',
            'notes' => 'nullable|string|max:65535',
            'sets' => 'nullable|integer|min:1|max:999',
            'reps' => 'nullable|integer|min:1|max:9999',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $workoutExercise = WorkoutExercise::where('workout_id', $id)
            ->where('exercise_id', $exerciseId)
            ->first();

        if (!$workoutExercise) {
            return response()->json(['message' => 'Workout Exercise not found'], 404);
        }

        $workoutExercise->update($validated);

        return response()->json([
            'message' => 'Workout Exercise updated successfully',
            'workout_exercise' => $workoutExercise->fresh(),
        ], 200);
    }

    public function destroy($id, $exerciseId)
    {
        $workoutExercise = WorkoutExercise::where('workout_id', $id)
            ->where('exercise_id', $exerciseId)
            ->first();

        if (!$workoutExercise) {
            return response()->json(['message' => 'Workout Exercise not found'], 404);
        }

        $workoutExercise->delete();

        return response()->json([
            'message' => 'Workout Exercise deleted successfully'
        ], 200);
    }
}

