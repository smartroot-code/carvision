<?php
namespace App\Domain\Validation\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ValidationTask extends Model
{
    use HasUuids;

    protected $table = 'cv_validation_tasks';
    protected $guarded = [];
}
