<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $exercises = [
            ['name' => 'Squat'],
            ['name' => 'Deadlift'],
            ['name' => 'Bench Press'],
            ['name' => 'Pull-up'],
            ['name' => 'Push-up'],
            ['name' => 'Running'],
            ['name' => 'Jump Rope'],
            ['name' => 'Plank'],
            ['name' => 'Lunges'],
            ['name' => 'Shoulder Press'],
        ];

        foreach($exercises as $exercise){
            Exercise::create($exercise);
        }
    }
}
