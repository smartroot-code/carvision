<?php
namespace App\Domain\ArtificialIntelligence\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AIModel extends Model
{
    use HasUuids;

    protected $table = 'cv_ai_models';
    protected $guarded = [];
}
