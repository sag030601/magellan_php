<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignOnDocuments extends Model
{
    use HasFactory;
    
    protected $table = 'signon_documents';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'signon_id',
        'file_path',
        'document_id'
    ];
    
    public function postSignOnDoc()
    {
        return $this->belongsTo(PostSignOnDoc::class, 'signon_id', 'id');
    }
    
    public function document()
    {
        return $this->belongsTo(GlobalLookup::class, 'document_id', 'id');
    }
}
