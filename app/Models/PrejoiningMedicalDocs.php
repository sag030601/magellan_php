<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasExpiry;


class PrejoiningMedicalDocs extends Model
{
    protected $dateFormat = 'U';
    protected $table = 'prejoining_medical_docs';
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
        'medical_id',
        'issue_date',
        'expiry_date',
        'file_path',
        'certificate_number',
        'added_by'
    ];
    protected $dates = [
        'issue_date',
        'expiry_date',
    ];

    public function country()
    {
        return $this->belongsTo(Countries::class, 'country_id');
    }

    public function docsTypes()
    {
        return $this->belongsTo(PreMedicalDocumentType::class, 'medical_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
