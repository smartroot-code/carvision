<?php
namespace App\Domain\Geospatial\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasUuids;

    protected $table = 'cv_regions';
    protected $guarded = [];
}
