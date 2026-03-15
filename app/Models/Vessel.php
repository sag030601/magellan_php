<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vessel extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'employer',
        'ship_name',
        'imo_number',
        'official_number',
        'call_sign',
        'gross_tonnage',
        'kilo_watt',
        'ship_type',
        'ship_flag',
        'sea_document',
        'is_cba',
        'cba_document',
        'policy_number',
        'policy_validity',
        'policy_document',
        'mlc_certificate_number',
        'mlc_issue_date',
        'mlc_certificate',
        'financial_security_document_number',
        'financial_security_document',
        'financial_security_document_validity',
        'dmlc_part_1',
        'dmlc_part_2',
    ];
    
    protected $casts = [
        'is_cba' => 'boolean',
        'mlc_issue_date' => 'date',
        'policy_validity' => 'date',
        'financial_security_document_validity' => 'date',
    ];
}
