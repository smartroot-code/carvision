<?php
namespace App\Domain\Processing\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ProcessingArtifact extends Model
{
    use HasUuids;

    protected $table = 'cv_processing_artifacts';
    protected $guarded = [];
}
