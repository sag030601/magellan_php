<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Mpdf\Tag\Cite;
use NunoMaduro\Collision\Adapters\Phpunit\State;
use App\Models\nokDocs;



use Illuminate\Support\Collection;
use Carbon\Carbon;


class Candidate extends Model
{
    protected $dateFormat = 'U';
    protected $table = 'candidate';
    protected $primaryKey = 'id';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'surname',
        'given_name',
        'middle_name',
        'gender',
        'religion',
        'marital_status',
        'license',
        'passport_issue_date',
        'passport_expiry_date',
        'passport_number',
        'seaman_book_number',
        'date_of_birth',
        'place_of_birth',
        'residence_address',
        'state_id',
        'city_id',
        'contact_no_1',
        'contact_no_2',
        'email_id',
        'nationality_id',
        'rank_id',
        'indos_number',
        'availability_status_id',
        'vessel_type_id',
        'engine_make_id',
        'usa_visa_status_id',
        'pre_sea_education',
        'ref_from',
        'cv_upload_path',
        'photo_upload',
        'psychometric_test',
        'marline_test',
        'ces_test',
        'csmo_training',
        'pcc_course',
        'hazmat_training_course',
        'nok_name',
        'nok_relationship',
        'nok_contact_number',
        'nok_address',
        'cdc_number',
        'cdc_issue_date',
        'cdc_expiry_date',
        'followup_date',
        'international_airport',
        'domestic_airport',
        'building_name',
        'house_no',
        'nok_gender',
        'nok',
        'nok_beneficiary',
        'nok_emergency_contact',
        'nok_dob',
        'nok_remark',
        'height',
        'weight',
        'eye_color',
        'hair_color',
        'identification_mark',
        'bmi',
        'boiler_suit_size',
        'shoe_size',
        'country_id',
        'nok_upload',
        'added_by',
        'availability_date',
        'aramco_charter'
    ];

    public function nationality()
    {
        return $this->belongsTo(Countries::class, 'nationality_id');
    }

    public function country()
    {
        return $this->belongsTo(Countries::class, 'country_id');
    }

    public function state()
    {
        return $this->belongsTo(States::class, 'state_id');
    }

    public function city()
    {
        return $this->belongsTo(Cities::class, 'city_id');
    }

    public function rank()
    {
        return $this->belongsTo(Ranks::class, 'rank_id');
    }

    public function availabilityStatus()
    {
        return $this->belongsTo(AvailabilityStatus::class, 'availability_status_id');
    }

    public function remarks()
    {
        return $this->hasMany(CandidateRemarks::class, 'candidate_id');
    }

    public function documents()
    {
        return $this->hasMany(SeafarersDocs::class, 'candidate_id');
    }

    public function services()
    {
        return $this->hasMany(RecordOfSeaServiece::class, 'candidate_id');
    }

    public function medicals()
    {
        return $this->hasMany(PrejoiningMedicalDocs::class, 'candidate_id');
    }

    public function flagStateDocs()
    {
        return $this->hasMany(FlagStateCrewDocument::class, 'candidate_id');
    }

    public function travelDocs()
    {
        return $this->hasMany(PrejoiningTravelDocs::class, 'candidate_id');
    }

    public function signOffDocs()
    {
        return $this->hasMany(PostSignOffDocs::class, 'candidate_id');
    }

    public function signOnDocs()
    {
        return $this->hasMany(PostSignOnDoc::class, 'candidate_id');
    }

    public function nokDocs()
    {
        return $this->hasMany(NokDocs::class, 'candidate_id');
    }




























    public function passportStatus()
    {
        if (!$this->passport_expiry_date) return 'no-expiry';

        if (Carbon::parse($this->passport_expiry_date)->isPast())
            return 'expired';

        if (Carbon::now()->diffInDays($this->passport_expiry_date, false) <= 30)
            return 'expiring';

        return 'valid';
    }

    public function cdcStatus()
    {
        if (!$this->cdc_expiry_date) return 'no-expiry';

        if (Carbon::parse($this->cdc_expiry_date)->isPast())
            return 'expired';

        if (Carbon::now()->diffInDays($this->cdc_expiry_date, false) <= 30)
            return 'expiring';

        return 'valid';
    }



    //     public function expiryDocuments()
    //     {
    //         $passportAndCdc = collect([
    //             [
    //                 'doc_type' => 'Passport',
    //                 'expiry'   => $this->passport_expiry_date,
    //                 'status'   => $this->passportStatus(),
    //             ],
    //             [
    //                 'doc_type' => 'CDC',
    //                 'expiry'   => $this->cdc_expiry_date,
    //                 'status'   => $this->cdcStatus(),
    //             ],
    //         ]);

    //         $otherDocs = $this->allExpiryDocuments()->map(function ($doc) {
    //             return [
    //                 'doc_type' => $doc->name ?? class_basename($doc),
    //                 'expiry'   => $doc->expiry_date,
    //                 'status'   => $doc->expiryStatus(), // 🔥 trait
    //             ];
    //         });

    //         return $passportAndCdc->merge($otherDocs);
    //     }









    public function allExpiryDocuments(): Collection
    {
        return collect()
            ->merge($this->documents ?? [])
            ->merge($this->medicals ?? [])
            ->merge($this->flagStateDocs ?? [])
            ->merge($this->travelDocs ?? [])
            ->merge($this->nokDocs ?? []);
    }


    public function expiredDocuments(): Collection
    {
        return $this->allExpiryDocuments()->filter(function ($doc) {
            return $doc->isExpired(); // 🔥 from HasExpiry trait
        });
    }




    public function expiredDocumentsFromQueries(int $candidateId)
    {
        return collect()
            ->merge(SeafarersDocs::where('candidate_id', $candidateId)->get())
            ->merge(PrejoiningMedicalDocs::where('candidate_id', $candidateId)->get())
            ->merge(FlagStateCrewDocument::where('candidate_id', $candidateId)->get())
            ->merge(PrejoiningTravelDocs::where('candidate_id', $candidateId)->get())
            ->filter(fn($doc) => $doc->isExpired());
    }














    public static function allCandidatesPassportCdcStatus(): Collection
    {
        return self::select(
            'id',
            'email_id',
            'passport_expiry_date',
            'cdc_expiry_date'
        )
            ->get()
            ->map(function ($candidate) {
                return [
                    'candidate_id'     => $candidate->id,
                    'candidate_email'  => $candidate->email_id,

                    'passport_expiry'  => $candidate->passport_expiry_date,
                    'passport_status'  => $candidate->passportStatus(),

                    'cdc_expiry'       => $candidate->cdc_expiry_date,
                    'cdc_status'       => $candidate->cdcStatus(),
                ];
            });
    }










    public static function allExpiredDocuments(int $limit = 200): Collection
    {

        // dd(
        //     // SeafarersDocs::select('expiry_date')->whereNotNull('expiry_date')->first()
        // );





        // $now = now();
        $now =        now()->format('Ymd');

        return collect()
            ->merge(
                SeafarersDocs::whereNotNull('expiry_date')
                    ->where('expiry_date', '<', $now)
                    ->with('candidate:id,email_id')
                    // ->limit($limit)
                    ->get()
            )
            ->merge(
                PrejoiningMedicalDocs::whereNotNull('expiry_date')
                    ->where('expiry_date', '<', $now)
                    ->with('candidate:id,email_id')
                    // ->limit($limit)
                    ->get()
            )
            ->merge(
                FlagStateCrewDocument::whereNotNull('expiry_date')
                    ->where('expiry_date', '<', $now)
                    ->with('candidate:id,email_id')
                    ->limit($limit)
                    ->get()
            )
            ->merge(
                PrejoiningTravelDocs::whereNotNull('expiry_date')
                    ->where('expiry_date', '<', $now)
                    ->with('candidate:id,email_id')
                    // ->limit($limit)
                    ->get()
            );
        // ->merge(
        //     PostSignOnDoc::whereNotNull('expiry_date')
        //         ->where('expiry_date', '<', $now)
        //         ->with('candidate:id,email_id')
        //         // ->limit($limit)
        //         ->get()
        // )
        // ->merge(
        //     PostSignOffDocs::whereNotNull('expiry_date')
        //         ->where('expiry_date', '<', $now)
        //         ->with('candidate:id,email_id')
        //         // ->limit($limit)
        //         ->get()
        // );
    }
}
