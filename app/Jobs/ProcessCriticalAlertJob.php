<?php

namespace App\Jobs;

use App\Enums\AlertSeverity;
use App\Enums\AlertType;
use App\Events\CriticalTemperatureDetected;
use App\Models\Alert;
use App\Models\Refrigerator;
use App\Services\CacheInvalidationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;

class ProcessCriticalAlertJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $refrigeratorId,
        public float $triggerTemperature,
        public string $startedAt,
        public string $endedAt,
        public int $durationMinutes,
    ) {}

    public function handle(CacheInvalidationService $cacheInvalidation): void
    {
        $refrigerator = Refrigerator::with('bloodBank')->findOrFail($this->refrigeratorId);

        $alert = Alert::create([
            'refrigerator_id' => $refrigerator->id,
            'type' => AlertType::Temperature,
            'severity' => AlertSeverity::Critical,
            'message' => sprintf(
                'Refrigerator %s exceeded 8°C continuously for %d minutes (latest %.2f°C).',
                $refrigerator->code,
                $this->durationMinutes,
                $this->triggerTemperature
            ),
            'trigger_temperature' => $this->triggerTemperature,
            'duration_minutes' => $this->durationMinutes,
            'started_at' => Carbon::parse($this->startedAt),
            'ended_at' => Carbon::parse($this->endedAt),
        ]);

        CriticalTemperatureDetected::dispatch($refrigerator, $alert);

        $cacheInvalidation->forgetAfterAlert(
            $refrigerator->id,
            $refrigerator->blood_bank_id
        );
    }
}
