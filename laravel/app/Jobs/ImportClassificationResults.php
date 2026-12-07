<?php
namespace App\Jobs;

use App\Domain\Processing\Enums\ProcessingStatus;
use App\Domain\Processing\Models\ProcessingRun;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Importa FeatureCollection (GeoJSON) para cv_classifications. Idempotente por run_id. */
class ImportClassificationResults implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public string $runId, public array $features, public array $metrics = [])
    {
        $this->onQueue('orchestration');
    }

    public function handle(): void
    {
        $run = ProcessingRun::findOrFail($this->runId);
        $run->transition(ProcessingStatus::Validating);

        DB::transaction(function () use ($run) {
            DB::table('cv_classifications')->where('processing_run_id', $run->id)->delete();
            $classes = DB::table('cv_land_cover_classes')->pluck('id', 'code');

            foreach ($this->features as $f) {
                $p = $f['properties'] ?? [];
                DB::insert(
                    "INSERT INTO cv_classifications (id, processing_run_id, land_cover_class_id, confidence, area_ha, geom, created_at, updated_at)
                     SELECT ?, ?, ?, ?, ST_Area(ST_Transform(g.geom, 5880)) / 10000, g.geom, now(), now()
                     FROM (SELECT ST_Multi(ST_SetSRID(ST_GeomFromGeoJSON(?), 4326)) AS geom) g",
                    [(string) Str::uuid(), $run->id, $classes[$p['class'] ?? ''] ?? null, $p['confidence'] ?? null, json_encode($f['geometry'])]
                );
            }
            $run->update(['metrics' => $this->metrics]);
        });

        $run->transition(ProcessingStatus::Completed);
    }
}
