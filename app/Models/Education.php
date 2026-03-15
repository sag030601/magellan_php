<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;
    
    protected $table = 'educations';
    
    protected $fillable = [
        'candidate_id',
        'type',
        'name',
        'from_year',
        'to_year',
        'qualification_attained',
        'address',
        'remark',
        'upload_file',
        'added_by'
    ];
    
    protected $casts = [
        "from_year" => 'date',
        "to_year" => 'date',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
