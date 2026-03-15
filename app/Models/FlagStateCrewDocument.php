<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasExpiry;


class FlagStateCrewDocument extends Model
{
    use HasFactory;
    use HasExpiry;


    protected $fillable = [
        'candidate_id',
        'flag_doc_country',
        'flag_doc_name',
        'flag_doc_grade',
        'issue_date',
        'expiry_date',
        'added_by'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date'
    ];

    protected $dates = ['issue_date', 'expiry_date'];


    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
