<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Workout;
use App\Models\WorkoutExercise;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class WorkoutExerciseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workout1 = Workout::first();
        $workout2 = Workout::skip(1)->first();
        $exercises = Exercise::take(5)->get();

        foreach ($exercises as $exercise) {
            WorkoutExercise::create([
                'workout_id'  => $workout1->id,
                'exercise_id' => $exercise->id,
                'sets'        => rand(3, 5),   // random between 3 and 5
                'reps'        => rand(8, 15),  // random between 8 and 15
                'description'    => Str::random(1, 60),
                'notes'    => Str::random(1, 60), // seconds (for cardio/plank)
            ]);
        }

        // Attach exercises to workout2
        foreach ($exercises as $exercise) {
            WorkoutExercise::create([
                'workout_id'  => $workout2->id,
                'exercise_id' => $exercise->id,
                'status' => ['pending', 'done'][rand(0, 1)],
                'sets'        => rand(2, 4),
                'reps'        => rand(10, 20),
                'description'    => Str::random(1, 60),
                'notes'    => Str::random(1, 60),

            ]);
        }
    }
}
