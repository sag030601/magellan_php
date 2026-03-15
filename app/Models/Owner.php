<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'registered_ship_owner',
        'ship_owner_representative',
        'principle_name',
        'email',
        'registered_ship_owner_address',
        'ship_owner_representative_address',
        'principle_address',
        'contact_number',
        'validity_type',
        'validity_date',
        'agreement_type',
        'agreement',
        'manager_chain_agreement',
        'other_document',
    ];
    
    protected $casts = [
        'validity_date' => 'date'
    ];
}
