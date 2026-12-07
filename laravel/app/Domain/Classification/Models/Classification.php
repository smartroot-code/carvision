<?php
namespace App\Domain\Classification\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Classification extends Model
{
    use HasUuids;

    protected $table = 'cv_classifications';
    protected $guarded = [];
}
