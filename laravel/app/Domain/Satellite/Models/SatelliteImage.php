<?php
namespace App\Domain\Satellite\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class SatelliteImage extends Model
{
    use HasUuids;

    protected $table = 'cv_satellite_images';
    protected $guarded = [];
}
