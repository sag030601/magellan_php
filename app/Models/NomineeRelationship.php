<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NomineeRelationship extends Model
{
    protected $table = 'nominee_relationship';
    protected $PrimaryKey = 'id';
    
    protected $fillable = [
      "relationship", 
    ];
    use HasFactory;
    
    
    public function nokDoc(){
      $this->hasOne(NokDocs::class, 'relationship_id');
    }
}
