<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentVerification extends Model
{
    use HasFactory;
    
    protected $table = 'document_verifications';
    protected $primaryKey = 'id';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'candidate_id',
        'document_id',
        'document_number',
        'verification_date',
        'verification_mode',
        'verified',
        'remark',
        'file_upload',
        'added_by'
    ];
    protected $dates = [
        'verification_date'
    ];
    
    public function document()
    {
        return $this->belongsTo(GlobalLookup::class, 'document_id', 'id');
    }
}
