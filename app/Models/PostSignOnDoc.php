<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostSignOnDoc extends Model
{
    use HasFactory;
    
    protected $dateFormat = 'U';
    protected $table = 'postsignon_docs';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'candidate_id',
        'country_id',
        'issue_date',
        'vessel_name',
        'imo_number',
        'sign_on_rank',
        'sign_on_date',
        'sign_on_port',
        'remark',
        'sign_off_due',
        'added_by',
        'contract_start_date'
    ];
    protected $dates = [
        'issue_date',
        'sign_on_date',
        'sign_off_due',
        'contract_start_date'
    ];
    
    public function rank()
    {
        return $this->belongsTo(Ranks::class, 'sign_on_rank');
    }
    
    public function user(){
        return $this->belongsTo(User::class, 'added_by');
    }
    
    public function country()
    {
        return $this->belongsTo(Countries::class, 'country_id');
    }
    
    public function documents()
    {
        return $this->hasMany(SignOnDocuments::class, 'signon_id', 'id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
}
