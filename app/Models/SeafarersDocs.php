<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasExpiry;


class SeafarersDocs extends Model
{

    protected $dateFormat = 'U';
    protected $table = 'seafarers_docs';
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
        'document_type_id',
        'certificate_number',
        'issue_date',
        'expiry_date',
        'file_path',
        'place_of_issue',
        'border_number',
        'visa_arrive_date',
        'visa_entry_type',
        'visa_category',
        'remark',
        'stcw_regulation',
        'visa_country',
        'visa_issue_country',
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
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
