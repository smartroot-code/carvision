<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private function geom(string $table, string $type, string $col = 'geom', bool $nullable = false): void
    {
        DB::statement("ALTER TABLE {$table} ADD COLUMN {$col} geometry({$type}, 4326)" . ($nullable ? '' : ' NOT NULL'));
        DB::statement("CREATE INDEX {$table}_{$col}_idx ON {$table} USING GIST ({$col})");
    }

    public function up(): void
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');

        Schema::create('cv_projects', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('name');
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('cv_regions', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('project_id')->constrained('cv_projects')->cascadeOnDelete();
            $t->string('name');
            $t->timestamps();
        });
        $this->geom('cv_regions', 'MultiPolygon');

        Schema::create('cv_satellite_images', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('source');            // sentinel-2, landsat...
            $t->string('scene_id')->unique();
            $t->timestamp('acquired_at')->nullable();
            $t->float('cloud_cover')->nullable();
            $t->string('storage_path')->nullable(); // MinIO/S3 (COG)
            $t->jsonb('metadata')->nullable();
            $t->timestamps();
        });
        $this->geom('cv_satellite_images', 'Polygon', 'footprint', true);

        Schema::create('cv_ai_models', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('name')->unique();   // unet, deeplabv3, siamese...
            $t->string('task');             // classification | segmentation | change_detection
            $t->timestamps();
        });

        Schema::create('cv_ai_model_versions', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('ai_model_id')->constrained('cv_ai_models')->cascadeOnDelete();
            $t->string('version');
            $t->jsonb('metrics')->nullable();   // F1, IoU, acurácia...
            $t->string('artifact_path')->nullable();
            $t->timestamps();
            $t->unique(['ai_model_id', 'version']);
        });

        Schema::create('cv_processing_runs', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('project_id')->constrained('cv_projects');
            $t->foreignUuid('region_id')->constrained('cv_regions');
            $t->foreignUuid('model_version_id')->nullable()->constrained('cv_ai_model_versions');
            $t->string('type');
            $t->string('status')->index();
            $t->date('period_start')->nullable();
            $t->date('period_end')->nullable();
            $t->jsonb('parameters')->nullable();
            $t->jsonb('metrics')->nullable();
            $t->string('code_version')->nullable();
            $t->text('error')->nullable();
            $t->timestamp('started_at')->nullable();
            $t->timestamp('finished_at')->nullable();
            $t->timestamps();
        });

        Schema::create('cv_processing_artifacts', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('processing_run_id')->constrained('cv_processing_runs')->cascadeOnDelete();
            $t->string('kind');
            $t->string('storage_path');
            $t->timestamps();
        });

        Schema::create('cv_land_cover_classes', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('code')->unique();
            $t->string('name');
            $t->string('color', 9);
            $t->string('catalog_version')->default('v1');
            $t->timestamps();
        });

        Schema::create('cv_classifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('processing_run_id')->constrained('cv_processing_runs')->cascadeOnDelete();
            $t->foreignUuid('land_cover_class_id')->nullable()->constrained('cv_land_cover_classes');
            $t->float('confidence')->nullable();
            $t->double('area_ha')->nullable();
            $t->boolean('validated')->default(false);
            $t->timestamps();
        });
        $this->geom('cv_classifications', 'MultiPolygon');

        Schema::create('cv_change_detections', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('processing_run_id')->constrained('cv_processing_runs')->cascadeOnDelete();
            $t->foreignUuid('from_class_id')->nullable()->constrained('cv_land_cover_classes');
            $t->foreignUuid('to_class_id')->nullable()->constrained('cv_land_cover_classes');
            $t->float('confidence')->nullable();
            $t->timestamps();
        });
        $this->geom('cv_change_detections', 'MultiPolygon');

        Schema::create('cv_validation_tasks', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('classification_id')->constrained('cv_classifications')->cascadeOnDelete();
            $t->string('status')->default('open');
            $t->timestamps();
        });

        Schema::create('cv_validation_decisions', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('classification_id')->constrained('cv_classifications')->cascadeOnDelete();
            $t->foreignUuid('previous_class_id')->nullable()->constrained('cv_land_cover_classes');
            $t->foreignUuid('new_class_id')->constrained('cv_land_cover_classes');
            $t->unsignedBigInteger('decided_by')->nullable();
            $t->text('comment')->nullable();
            $t->timestamps();
        });

        Schema::create('cv_rural_properties', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('car_code')->unique();
            $t->timestamps();
        });
        $this->geom('cv_rural_properties', 'MultiPolygon');
    }

    public function down(): void
    {
        foreach (['cv_rural_properties','cv_validation_decisions','cv_validation_tasks','cv_change_detections','cv_classifications','cv_land_cover_classes','cv_processing_artifacts','cv_processing_runs','cv_ai_model_versions','cv_ai_models','cv_satellite_images','cv_regions','cv_projects'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
