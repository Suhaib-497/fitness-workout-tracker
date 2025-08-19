<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutExercise extends Model
{

    protected $fillable=[
         'workout_id',
        'exercise_id',
        'status',
        'description',
        'notes',
        'sets',
        'reps',
    ];

    public function workout():BelongsTo
    {
        return $this->belongsTo(Workout::class,'workout_id');
    }
    public function exercise():BelongsTo
    {
        return $this->belongsTo(Exercise::class,'exercise_id');
    }
}
