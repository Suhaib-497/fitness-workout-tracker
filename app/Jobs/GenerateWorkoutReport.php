<?php

namespace App\Jobs;

use App\Models\Workout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Request;

class GenerateWorkoutReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected $userId, protected $startDate = null, protected $endDate = null) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $cacheKey = "user:{$this->userId}:workout_report:{$this->startDate}_{$this->endDate}";

        $report = Cache::remember($cacheKey, 3600, function () {
            $query = Workout::where('user_id', $this->userId);

            if ($this->startDate && $this->endDate) {
                $query->whereBetween('scheduled_date', [$this->startDate, $this->endDate]);
            }

            $total = (clone $query)->count();
            $completed = (clone $query)->where('status', 'completed')->count();
            $pending = $total - $completed;
            $completion = $total > 0 ? round(($completed / $total) * 100, 2) : 0;

            return [
                'total_workouts' => $total,
                'completed_workouts' => $completed,
                'pending_workouts' => $pending,
                'completion_percentage' => $completion,
            ];
        });
    }
}
