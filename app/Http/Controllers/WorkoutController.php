<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateWorkoutReport;
use App\Models\Workout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class WorkoutController extends Controller
{

    public function index(Request $request)
    {
        $query = Workout::with('exercises.exercise')
            ->where('user_id', Auth::id());

        $workouts = $query->orderBy('scheduled_date', 'asc')->get();

        return response()->json([
            'message' => 'Success',
            'workouts' => $workouts
        ], 200);
    }


    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'status' => 'required|in:pending,completed'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();


        $workout = Workout::create([
            'user_id' => Auth::id(), // get the logged-in user
            'title' => $validated['title'],
            'scheduled_date' => $validated['scheduled_date'],
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Workout created successfully',
            'workout' => $workout
        ], 201);
    }

    public function show($id)
    {
        $workout = Workout::with('exercises.exercise')
            ->where('user_id', Auth::id())
            ->find($id);

        if (!$workout) {
            return response()->json(['message' => 'Workout not found or not authorized'], 404);
        }

        return response()->json([
            'message' => 'success',
            'data' => $workout,
        ], 200);
    }


    public function update(Request $request, $id)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'status' => 'required|in:pending,completed'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        $workout = Workout::where('user_id', Auth::id())
            ->find($id);

        if (!$workout) {
            return response()->json(['message' => 'Workout not found or not authorized'], 404);
        }

        $workout->update($validated);

        return response()->json([
            'message' => 'updated successfully',
            'workout' => $workout->fresh()->load('exercises.exercise'),
        ], 200);
    }

    public function destroy($id)
    {
        $workout = Workout::with('exercises.exercise')
            ->where('user_id', Auth::id())
            ->find($id);

        if (!$workout) {
            return response()->json(['message' => 'Workout not found or not authorized'], 404);
        }
        $workout->delete();

        return response()->json([
            'message' => 'Workout deleted successfully'
        ], 200);
    }

    public function report(Request $request)
    {
        $userId = Auth::id();
        $start = $request->start_date ?? 'all';
        $end = $request->end_date ?? 'all';
        $cacheKey = "user:{$userId}:workout_report:{$start}_{$end}";
        
        if(!Cache::has($cacheKey)){
            GenerateWorkoutReport::dispatch($userId,$start,$end);

            return response()->json([
            'message' => 'Report is being generated. Please try again in a few seconds.'
        ], 202);
        }
        

        $report=Cache::get($cacheKey);
        


        return response()->json($report);
    }
}
