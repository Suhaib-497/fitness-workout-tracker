<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class Workout extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'scheduled_date',
        'status',

    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function exercises()
    {
        return $this->hasMany(WorkoutExercise::class);
    }


     protected static function booted()
    {
        
        static::saved(function ($workout) {
            static::clearUserWorkoutReportCache($workout->user_id);
        });

        static::deleted(function ($workout) {
            static::clearUserWorkoutReportCache($workout->user_id);
        });
    }

    // Clear all cached reports for a user
    protected static function clearUserWorkoutReportCache($userId)
    {
        // Redis keys pattern for this user
        $pattern = "user:{$userId}:workout_report*";

         $redis = Cache::store('redis')->connection();
        // Get all matching keys
        $keys = $redis->keys($pattern);
        

        // Delete all keys
        foreach ($keys as $key) {
            Cache::forget(str_replace(config('cache.prefix') . ':', '', $key));
        }
    }
}
