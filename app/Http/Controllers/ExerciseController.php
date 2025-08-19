<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ExerciseController extends Controller
{
    
    public function index()
    {
        $exercises = Exercise::with('workouts')->get();

        return response()->json([
            'message' => 'Success',
            'exercises' => $exercises
        ], 200);
    }


    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        $exercise = Exercise::create($validated);

        return response()->json([
            'message' => 'Exercise created successfully',
            'exercise' => $exercise
        ], 201);
    }

        public function show($id)
    {
        $exercise = Exercise::with('workouts')->find($id);

        if (!$exercise) {
            return response()->json(['message' => 'Exercise not found'], 404);
        }

        return response()->json([
            'message' => 'Success',
            'exercise' => $exercise
        ], 200);
    }

   
    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|max:100',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        $exercise = Exercise::find($id);

        if (!$exercise) {
            return response()->json(['message' => 'Exercise not found'], 404);
        }

        $exercise->update($validated);

        return response()->json([
            'message' => 'Exercise updated successfully',
            'exercise' => $exercise->fresh()->load('workouts')
        ], 200);
    }

    // Delete an exercise
    public function destroy($id)
    {
        $exercise = Exercise::with('workouts')->find($id);

        if (!$exercise) {
            return response()->json(['message' => 'Exercise not found'], 404);
        }

        $exercise->delete(); 

        return response()->json([
            'message' => 'Exercise deleted successfully'
        ], 200);
    }
}
