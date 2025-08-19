<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',

    ];

    public function workouts()
    {
        return $this->belongsToMany(Workout::class, 'workout_exercises')
            ->withPivot('user_id','status', 'description', 'notes', 'sets', 'reps')
            ->withTimestamps();
    }
}
