<?php

namespace Database\Seeders;


use App\Models\Workout;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workouts = [
            'Leg Day',
            'Upper Body Strength',
            'Cardio Blast',
            'Full Body Beginner'
        ];

        foreach ($workouts as $title) {
            Workout::create([
                'user_id' => rand(1, 2),
                'title' => $title,
                'scheduled_date' => now()->addDays(rand(0, 10)), 
                'status' =>  ['pending','completed'][rand(0,1)],
            ]);
        }
    }
}
