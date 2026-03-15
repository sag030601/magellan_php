<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecordOfSeaServiece extends Model
{
    use HasFactory;
    
    protected $table = 'record_of_sea_services';
    
    protected $fillable = [
        'candidate_id',
        'rank',
        'vessel_name',
        'flag',
        'vessel_type',
        'grt',
        'dwt',
        'bhp',
        'period',
        'engine_type',
        'sign_on_date',
        'sign_off_date',
        'reason_of_sign_off',
        'owner_company',
        'added_by'
    ];
    
    protected $casts = [
        'sign_on_date' => 'date',
        'sign_off_date' => 'date',
    ];
    
    public function rankName()
    {
        return $this->belongsTo(Ranks::class, 'rank');
    }
    
    public function vesselType()
    {
        return $this->belongsTo(VesselType::class, 'vessel_type');
    }
    
    public function user(){
        return $this->belongsTo(User::class, 'added_by');
    }
}
