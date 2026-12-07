<?php
namespace App\Domain\Validation\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ValidationDecision extends Model
{
    use HasUuids;

    protected $table = 'cv_validation_decisions';
    protected $guarded = [];
}
