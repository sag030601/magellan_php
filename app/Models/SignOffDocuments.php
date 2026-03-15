<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignOffDocuments extends Model
{
    use HasFactory;
    
    protected $table = 'signoff_documents';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'signoff_id',
        'file_path',
        'document_id'
    ];
    
    public function postSignOffDoc()
    {
        return $this->belongsTo(PostSignOffDocs::class, 'signoff_id', 'id');
    }
    
    public function document()
    {
        return $this->belongsTo(SignoffDocumentType::class, 'document_id', 'id');
    }
}
