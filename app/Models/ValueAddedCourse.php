<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValueAddedCourse extends Model
{
    use HasFactory;
    
    protected $table = 'value_added_courses';
    protected $primaryKey = 'id';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'candidate_id',
        'country_id',
        'document_id',
        'certificate_number',
        'issue_date',
        'expiry_date',
        'file_upload',
        'place_of_issue',
    ];
    protected $dates = [
        'issue_date',
        'expiry_date',
        'visa_arrive_date',
    ];
    
    public function country()
    {
        return $this->belongsTo(Countries::class, 'country_id');
    }
    
    public function documentType()
    {
        return $this->belongsTo(DocumentType::class, 'document_id');
    }
    
    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
