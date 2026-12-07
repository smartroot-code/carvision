<?php
namespace App\Domain\Geospatial\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class RuralProperty extends Model
{
    use HasUuids;

    protected $table = 'cv_rural_properties';
    protected $guarded = [];
}
