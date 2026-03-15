<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostSignOffDocs extends Model
{
    protected $dateFormat = 'U';
    protected $table = 'postsignoff_docs';
    protected $primaryKey = 'id';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'candidate_id',
        'country_id',
        'vessel_name',
        'imo_number',
        'sign_off_rank',
        'sign_off_date',
        'sign_off_port',
        'remark',
        'sign_off_reason',
        'sign_on_date',
        'added_by',
        'contract_completion_date',
        'arrival_date'
    ];
    protected $dates = [
        'sign_off_date',
        'sign_on_date',
        'arrival_date',
        'contract_completion_date'
    ];
    
    public function rank()
    {
        return $this->belongsTo(Ranks::class, 'sign_off_rank');
    }
    
    public function user(){
        return $this->belongsTo(User::class, 'added_by');
    }
    
    public function documents()
    {
        return $this->hasMany(SignOffDocuments::class, 'signoff_id', 'id');
    }
    
    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
