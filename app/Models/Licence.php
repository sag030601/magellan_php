<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Licence extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'candidate_id',
        'type',
        'document_number',
        'capacity',
        'rank',
        'original_issue_date',
        'issue_revalidation_date',
        'expiry_date',
        'issue_place',
        'country_id',
        'upload_file',
        'added_by'
    ];
    
    public function country()
    {
        return $this->belongsTo(Countries::class, 'country_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
    
    protected $casts = [
        'original_issue_date' => 'date',
        'issue_revalidation_date' => 'date',
        'expiry_date' => 'date',
        'rank'        => 'string',
    ];
    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
