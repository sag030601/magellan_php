<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasExpiry;


class PrejoiningTravelDocs extends Model
{
    protected $dateFormat = 'U';
    protected $table = 'prejoining_travel_docs';
    protected $primaryKey = 'id';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    use HasExpiry;

    protected $fillable = [
        'candidate_id',
        'country_id',
        'document_id',
        'issue_date',
        'expiry_date',
        'file_path',
        'added_by'
    ];
    protected $dates = [
        'issue_date',
        'expiry_date',
    ];
}
