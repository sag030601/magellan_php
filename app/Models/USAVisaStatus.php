<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class USAVisaStatus extends Model
{
    protected $dateFormat = 'U';
    protected $table = 'usa_visa_status';
    protected $primaryKey = 'id';
}
