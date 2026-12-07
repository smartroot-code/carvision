<?php
namespace App\Domain\Classification\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ChangeDetection extends Model
{
    use HasUuids;

    protected $table = 'cv_change_detections';
    protected $guarded = [];
}
