<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AvailabilityStatus extends Model
{
    use SoftDeletes;
    protected $table = 'availability_status';
    protected $primaryKey = 'id';
}
