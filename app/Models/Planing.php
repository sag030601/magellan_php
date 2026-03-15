<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planing extends Model
{
    use HasFactory;

    protected $table = "planings";
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'candidate_id',
        'rank',
        'vessel_name',
        'contract_duration',
        'tentative_travel_date',
        'tentative_joining_schedule',
        'wages',
        'added_by',
        'upload_file',
        'proposal_date',
        'approval_date',
        'proposal_status'
    ];
    
    public function rank()
    {
        return $this->belongsTo(Ranks::class, 'sign_off_rank');
    }
    
    public function user(){
        return $this->belongsTo(User::class, 'added_by');
    }
}
