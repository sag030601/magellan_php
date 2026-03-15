<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateRemarks extends Model
{
    protected $dateFormat = 'U';
    protected $table = 'candidate_remarks';
    protected $primaryKey = 'id';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'candidate_id',
        'remarks',
        'added_by',
        'file_upload'
    ];
    
    public function candidate(){
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
    
    public function user(){
        return $this->belongsTo(User::class, 'added_by');
    }
}
