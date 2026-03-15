<?php

namespace App\Models;

use App\Models\candidate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasExpiry;


class NokDocs extends Model
{
    use HasFactory;
    use HasExpiry;


    protected $table = "nok_docs";
    protected $primaryKey = 'id';


    protected $fillable = [
        "name",
        "remark",
        "dob",
        "nok",
        "emergency_contact",
        "beneficiary",
        "gender",
        "contact_number",
        "address",
        "file_path",
        "candidate_id",
        "relationship_id",
    ];

    // protected $dates = ['issue_date', 'expiry_date'];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function nomineeRelationship()
    {
        return $this->belongsTo(NomineeRelationship::class, 'relationship_id', 'id');
    }
}
