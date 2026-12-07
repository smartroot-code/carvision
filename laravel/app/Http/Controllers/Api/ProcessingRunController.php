<?php
namespace App\Http\Controllers\Api;

use App\Domain\Processing\Enums\ProcessingStatus;
use App\Domain\Processing\Models\ProcessingRun;
use App\Http\Controllers\Controller;
use App\Jobs\ImportClassificationResults;
use App\Jobs\SubmitAIClassification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProcessingRunController extends Controller
{
    public function regions()
    {
        return DB::select('SELECT id, name, ST_AsGeoJSON(geom)::json AS geometry FROM cv_regions ORDER BY name');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'region_id' => 'required|uuid|exists:cv_regions,id',
            'period_start' => 'nullable|date',
            'period_end' => 'nullable|date',
        ]);
        $region = DB::table('cv_regions')->find($data['region_id']);
        $run = ProcessingRun::create($data + [
            'project_id' => $region->project_id,
            'type' => 'classification',
            'status' => ProcessingStatus::Pending,
            'code_version' => config('carvision.code_version'),
        ]);
        SubmitAIClassification::dispatch($run);
        return response()->json($run, 202);
    }

    public function show(ProcessingRun $run) { return $run; }

    /** Resultado do motor Python (autenticado por HMAC). */
    public function callback(Request $r, ProcessingRun $run)
    {
        if ($r->input('status') === 'failed') {
            $run->transition(ProcessingStatus::Failed, $r->input('error'));
        } else {
            $run->transition(ProcessingStatus::Processing);
            ImportClassificationResults::dispatch($run->id, $r->input('features', []), $r->input('metrics', []));
        }
        return response()->noContent();
    }

    public function geojson(ProcessingRun $run)
    {
        $rows = DB::select(
            'SELECT c.id, ST_AsGeoJSON(c.geom)::json AS geometry, c.confidence, c.area_ha, c.validated, k.code, k.name, k.color
             FROM cv_classifications c LEFT JOIN cv_land_cover_classes k ON k.id = c.land_cover_class_id
             WHERE c.processing_run_id = ?', [$run->id]);
        return ['type' => 'FeatureCollection', 'features' => array_map(fn ($x) => [
            'type' => 'Feature', 'id' => $x->id, 'geometry' => $x->geometry,
            'properties' => ['id' => $x->id, 'class' => $x->code, 'name' => $x->name, 'color' => $x->color,
                'confidence' => $x->confidence, 'area_ha' => round($x->area_ha, 2), 'validated' => (bool) $x->validated],
        ], $rows)];
    }

    public function stats(ProcessingRun $run)
    {
        return DB::select(
            'SELECT k.name, k.color, ROUND(SUM(c.area_ha)::numeric, 1) AS area_ha, COUNT(*) AS polygons
             FROM cv_classifications c JOIN cv_land_cover_classes k ON k.id = c.land_cover_class_id
             WHERE c.processing_run_id = ? GROUP BY k.name, k.color ORDER BY area_ha DESC', [$run->id]);
    }

    public function classes() { return DB::table('cv_land_cover_classes')->orderBy('name')->get(); }

    /** Validação humana: registra decisão e aplica correção. */
    public function validateClassification(Request $r, string $id)
    {
        $data = $r->validate(['class' => 'required|string|exists:cv_land_cover_classes,code', 'comment' => 'nullable|string']);
        $cls = DB::table('cv_classifications')->find($id);
        abort_unless($cls, 404);
        $new = DB::table('cv_land_cover_classes')->where('code', $data['class'])->first();

        DB::transaction(function () use ($cls, $new, $data) {
            DB::table('cv_validation_decisions')->insert([
                'id' => (string) Str::uuid(),
                'classification_id' => $cls->id,
                'previous_class_id' => $cls->land_cover_class_id,
                'new_class_id' => $new->id,
                'comment' => $data['comment'] ?? null,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('cv_classifications')->where('id', $cls->id)
                ->update(['land_cover_class_id' => $new->id, 'validated' => true]);
        });
        return response()->noContent();
    }
}
