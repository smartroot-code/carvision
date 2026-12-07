<?php
namespace App\Jobs;

use App\Domain\Integration\AiEngineClient;
use App\Domain\Processing\Enums\ProcessingStatus;
use App\Domain\Processing\Models\ProcessingRun;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class SubmitAIClassification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public ProcessingRun $run) { $this->onQueue('orchestration'); }

    public function handle(AiEngineClient $client): void
    {
        $geom = DB::selectOne('SELECT ST_AsGeoJSON(geom) AS g FROM cv_regions WHERE id = ?', [$this->run->region_id])->g;

        $client->submit('classifications', [
            'run_id' => $this->run->id,
            'region_geojson' => json_decode($geom, true),
            'period_start' => $this->run->period_start,
            'period_end' => $this->run->period_end,
            'callback_url' => config('carvision.callback_base_url') . "/api/internal/runs/{$this->run->id}/callback",
        ]);
        $this->run->transition(ProcessingStatus::Queued);
    }

    public function failed(\Throwable $e): void
    {
        $this->run->transition(ProcessingStatus::Failed, $e->getMessage());
    }
}
