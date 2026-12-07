<?php
namespace App\Domain\Classification\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LandCoverClass extends Model
{
    use HasUuids;

    protected $table = 'cv_land_cover_classes';
    protected $guarded = [];
}
