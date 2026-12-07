<?php
namespace App\Domain\Processing\Models;

use App\Domain\Processing\Enums\ProcessingStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ProcessingRun extends Model
{
    use HasUuids;

    protected $table = 'cv_processing_runs';
    protected $guarded = [];
    protected $casts = [
        'status' => ProcessingStatus::class,
        'parameters' => 'array',
        'metrics' => 'array',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function transition(ProcessingStatus $to, ?string $error = null): void
    {
        $this->update([
            'status' => $to,
            'error' => $error,
            'finished_at' => in_array($to, [ProcessingStatus::Completed, ProcessingStatus::Failed, ProcessingStatus::Cancelled]) ? now() : null,
        ]);
    }
}
