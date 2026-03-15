<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AvailabilityStatus;
use App\Models\Candidate;
use App\Models\CandidateRemarks;
use App\Models\Cities;
use App\Models\Countries;
use App\Models\DceDoc;
use App\Models\DocumentType;
use App\Models\DocumentVerification;
use App\Models\Education;
use App\Models\EngineMake;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\File;
use App\Models\FlagStateCrewDocument;
use App\Models\GlobalLookup;
use App\Models\Licence;
use App\Models\PostSignOffDocs;
use App\Models\PostSignOnDoc;
use App\Models\PrejoiningMedicalDocs;
use App\Models\PrejoiningTravelDocs;
use App\Models\PreMedicalDocumentType;
use App\Models\Ranks;
use App\Models\RecordOfSeaServiece;
use App\Models\SeafarersDocs;
use App\Models\SignOffDocuments;
use App\Models\SignoffDocumentType;
use App\Models\SignOnDocuments;
use App\Models\VesselType;
use App\Models\States;
use App\Models\TravelDocumentType;
use App\Models\USAVisaStatus;
use App\Models\User;
use App\Models\Vessel;
use App\Models\NokDocs;
use App\Models\NomineeRelationship;
use App\Models\Planing;
use App\Models\ValueAddedCourse;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class CandidateController extends Controller
{
    
    public $from_date, $_date_to;
    
    public $capacities = [
        'master' => 'Master',
        'chief_officer' => 'Chief Officer',
        'officer_in_charge_of_navigational_watch' => 'Officer In Charge Of Navigational Watch',
        'chief_engineer' => 'Chief Engineer',
        'other_na_as_per_stcw95' => 'Other, N/A as per STCW95',
        'second_engineer' => '2nd Engineer',
        'officer_in_charge_of_engineering_watch' => 'Officer In Charge Of Engineering Watch',
        'radio_officer' => 'Radio-officer',
        'gmdss_radio_operator' => 'GMDSS Radio Operator',
        'rating_forming_part_of_navigational_watch' => 'Rating Forming Part Of Navigational Watch',
        'rating_forming_part_of_engineering_watch' => 'Rating Forming Part Of Engineering Watch',
        'rating_as_an_able_seafarer_deck' => 'Rating as an Able Seafarer Deck',
        'ships_mechanic_qualification' => 'Ships Mechanic Qualification',
        'chief_cook' => 'Chief Cook',
        'electro_technical_officer' => 'Electro Technical Officer',
        'electro_technical_rating' => 'Electro-technical Rating',
        'electrical_system_engineer' => 'Electrical System Engineer',
        'gas_engineer' => 'Gas Engineer',
        'general_steward' => 'General Steward',
    ];
        
    public function addRemark(Request $request)
    {
        $fields = $request->validate([
            'candidate_id' => 'required|exists:App\Models\Candidate,id',
            'remark' => 'required',
            'file_upload' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048', // Adjust MIME types and size as needed
        ]);

        $user = Auth::user();

        $filePath = null;
        if ($request->hasFile('file_upload')) {
            $filePath = $request->file('file_upload')->store('candidate_remarks', 'public');
        }

        CandidateRemarks::create([
            'candidate_id' => $fields['candidate_id'],
            'remarks'      => $fields['remark'],
            'file_upload'    => $filePath,
            'added_by'     => $user->id,
        ]);

        $request->session()->flash('success', 'Remark added successfully.');
        return back();
    }
    
    public function candidates(Request $request)
    {
        $state_id = $request->input('state');
        $city_id = $request->input('city');
        $given_name = $request->input('given_name');
        $surname = $request->input('surname');
        $email = $request->input('email');
        $rank = $request->input('rank');
        $passport_number = $request->input('passport_number');
        $ref_from = $request->input('ref_from');
        $engine_make = $request->input('engine_make');
        $vessel_type = $request->input('vessel_type');
        $availability_status = $request->input('availability_status');
        $USAvisa_status = $request->input('USAvisa_status');
        $aramco_charter = $request->input('aramco_charter');
        $contact_no = $request->input('contact_no');
        $candidate_id = $request->input('candidate_id');
        $cdc_number = $request->input('cdc_number');
        $indos_number = $request->input('indos_number');
        $nationality = $request->input('nationality');
        $license_authority = $request->input('license_authority');
        $availability_from = $request->input('availability_from');
        $availability_to = $request->input('availability_to');

        $candidate = Candidate::with(['services','signOnDocs'])->select([
            'candidate.id',
            'candidate.surname',
            'candidate.given_name',
            'candidate.email_id',
            'candidate.contact_no_1',
            'candidate.cv_upload_path',
            'candidate.followup_date',
            'candidate.availability_date',
            'vessel_type.name as vessel_name',
            'countries.name as nationality',
            'ranks.name as rank',
            'availability_status.name as availability_status',
            'states.name as state',
            'cities.name as city',
        ])->leftjoin('countries', function ($join) {
            $join->on('candidate.nationality_id', '=', 'countries.id');
        })->leftjoin('vessel_type', function ($join) {
            $join->on('candidate.vessel_type_id', '=', 'vessel_type.id');
        })->leftjoin('ranks', function ($join) {
            $join->on('candidate.rank_id', '=', 'ranks.id');
        })->leftjoin('availability_status', function ($join) {
            $join->on('candidate.availability_status_id', '=', 'availability_status.id');
        })->leftjoin('states', function ($join) {
            $join->on('candidate.state_id', '=', 'states.id');
        })->leftjoin('cities', function ($join) {
            $join->on('candidate.city_id', '=', 'cities.id');
        })->when($candidate_id, function ($q, $candidate_id) {
            return $q->where('candidate.id', '=', $candidate_id);
        })->when($contact_no, function ($q, $contact_no) {
            return $q->where('candidate.contact_no_1', '=', $contact_no)->orWhere('candidate.contact_no_2', '=', $contact_no);
        })->when($USAvisa_status, function ($q, $USAvisa_status) {
            return $q->where('candidate.usa_visa_status_id', '=', $USAvisa_status);
        })->when($vessel_type, function ($q, $vessel_type) {
            return $q->where('candidate.vessel_type_id', '=', $vessel_type);
        })->when($availability_status, function ($q, $availability_status) {
            return $q->where('candidate.availability_status_id', '=', $availability_status);
        })->when($engine_make, function ($q, $engine_make) {
            return $q->where('candidate.engine_make_id', '=', $engine_make);
        })->when($ref_from, function ($q, $ref_from) {
            return $q->where('candidate.ref_from', '=', $ref_from);
        })->when($passport_number, function ($q, $passport_number) {
            return $q->where('candidate.passport_number', '=', $passport_number);
        })->when($aramco_charter, function ($q, $aramco_charter) {
            return $q->where('candidate.aramco_charter', '=', $aramco_charter);
        })->when($rank, function ($q, $rank) {
            return $q->where('candidate.rank_id', '=', $rank);
        })->when($email, function ($q, $email) {
            return $q->where('candidate.email_id', '=', $email);
        })->when($surname, function ($q, $surname) {
            return $q->whereRaw('MATCH (candidate.surname) AGAINST (? IN BOOLEAN MODE)', $surname);
        })->when($given_name, function ($q, $given_name) {
            return $q->whereRaw('MATCH (candidate.given_name) AGAINST (? IN BOOLEAN MODE)', $given_name);
        })->when($state_id, function ($q, $state_id) {
            return $q->where('candidate.state_id', '=', $state_id);
        })->when($city_id, function ($q, $city_id) {
            return $q->where('candidate.city_id', '=', $city_id);
        })->when($cdc_number, function ($q, $cdc_number) {
            return $q->where('candidate.cdc_number', '=', $cdc_number);
        })->when($indos_number, function ($q, $indos_number) {
            return $q->where('candidate.indos_number', '=', $indos_number);
        })->when($license_authority, function ($q, $license_authority) {
            return $q->where('candidate.license', '=', $license_authority);
        })->when($nationality, function ($q, $nationality) {
            return $q->where('candidate.country_id', '=', $nationality);
        })->when($availability_from && $availability_to, function ($q) use ($availability_from, $availability_to) {
            return $q->whereBetween('candidate.availability_date', [$availability_from, $availability_to]);
        })->orderby('id', 'desc')->paginate(20)->withQueryString();


        $_candidateRemarks = [];
        foreach ($candidate as $key => $value) {
            $candidateRemarks = CandidateRemarks::leftjoin('user', function ($join) {
                $join->on('user.id', '=', 'candidate_remarks.added_by');
            })->where('candidate_id', $value->id)->orderBy('candidate_remarks.id', 'desc')->limit(1)->first([
                'candidate_remarks.candidate_id',
                'candidate_remarks.created_at',
                'candidate_remarks.added_by',
                'user.fname',
                'user.lname'
            ]);
            if ($candidateRemarks) {
                $_candidateRemarks[$candidateRemarks->candidate_id] = $candidateRemarks;
            }
        }

        $states = States::where('country_id', 101)->orderBy('name', 'asc')->get();

        $city = Cities::where('state_id', $state_id)->orderBy('name', 'asc')->get();
        $ranks = Ranks::orderBy('name', 'asc')->get();
        $engineMakes = EngineMake::orderBy('name', 'asc')->get();
        $vesselTypes = VesselType::orderBy('name', 'asc')->get();
        $availabilityStatus = AvailabilityStatus::orderBy('name', 'asc')->get();
        $USAVisaStatus = USAVisaStatus::orderBy('name', 'asc')->get();
        $countries = Countries::orderBy('name', 'asc')->get();
        return view('candidates', [
            'candidates' => $candidate,
            'states' => $states,
            'cities' => $city,
            'ranks' => $ranks,
            'engineMakes' => $engineMakes,
            'vesselTypes' => $vesselTypes,
            'availabilityStatus' => $availabilityStatus,
            'USAVisaStatus' => $USAVisaStatus,
            'CandidateRemarks' => $_candidateRemarks,
            'countries' => $countries,
        ]);
    }
    public function editCandidateForm(Request $request)
    {
        #$password = $request->input('password');
        #$request->session()->put('user_id', '1');

        $countries = Countries::orderBy('name', 'asc')->get();
        $states = States::orderBy('name', 'asc')->get();
        $cities = Cities::orderBy('name', 'asc')->get();

        $ranks = Ranks::orderBy('name', 'asc')->get();
        $engineMake = EngineMake::orderBy('name', 'asc')->get();
        $availabilityStatus = AvailabilityStatus::orderBy('name', 'asc')->get();
        $USAVisaStatus = USAVisaStatus::orderBy('name', 'asc')->get();
        $vesselType = VesselType::orderBy('name', 'asc')->get();
        $documentType = DocumentType::select(['id', 'name'])->orderBy('name', 'asc')->get();

        $candidate = Candidate::with('nationality','city', 'state', 'availabilityStatus')->where('id', $request->id)->first();
        $remarks = CandidateRemarks::leftjoin('user', function ($join) {
            $join->on('user.id', '=', 'candidate_remarks.added_by');
        })->where('candidate_id', $request->id)->orderby('candidate_remarks.id', 'desc')->get([
            'candidate_remarks.id',
            'candidate_remarks.remarks',
            'candidate_remarks.created_at',
            'candidate_remarks.added_by',
            'candidate_remarks.file_upload',
            'user.fname',
            'user.lname',
        ]);

        $seafarersDocs = SeafarersDocs::select([
            'seafarers_docs.id',
            'countries.name as country_name',
            'document_type.name as document_name',
            'seafarers_docs.issue_date',
            'seafarers_docs.visa_category',
            'seafarers_docs.visa_entry_type',
            'seafarers_docs.visa_country',
            'seafarers_docs.stcw_regulation',
            'seafarers_docs.border_number',
            'seafarers_docs.visa_arrive_date',
            'seafarers_docs.visa_issue_country',
            'seafarers_docs.remark',
            'seafarers_docs.country_id',
            'seafarers_docs.document_type_id',
            'seafarers_docs.certificate_number',
            'seafarers_docs.place_of_issue',
            'seafarers_docs.expiry_date',
            'seafarers_docs.file_path'
        ])->leftjoin('countries', function ($join) {
            $join->on('seafarers_docs.country_id', '=', 'countries.id');
        })->leftjoin('document_type', function ($join) {
            $join->on('seafarers_docs.document_type_id', '=', 'document_type.id');
        })->where('seafarers_docs.candidate_id', $request->id)->get();
        
        $dceDocs = DceDoc::select([
            'dce_docs.id',
            'countries.name as country_name',
            'document_type.name as document_name',
            'dce_docs.issue_date',
            'dce_docs.country_id',
            'dce_docs.document_id',
            'dce_docs.certificate_number',
            'dce_docs.place_of_issue',
            'dce_docs.expiry_date',
            'dce_docs.file_upload'
        ])->leftjoin('countries', function ($join) {
            $join->on('dce_docs.country_id', '=', 'countries.id');
        })->leftjoin('document_type', function ($join) {
            $join->on('dce_docs.document_id', '=', 'document_type.id');
        })->where('dce_docs.candidate_id', $request->id)->get();
        
        $valueCourses = ValueAddedCourse::select([
            'value_added_courses.id',
            'countries.name as country_name',
            'document_type.name as document_name',
            'value_added_courses.issue_date',
            'value_added_courses.country_id',
            'value_added_courses.document_id',
            'value_added_courses.certificate_number',
            'value_added_courses.place_of_issue',
            'value_added_courses.expiry_date',
            'value_added_courses.file_upload'
        ])->leftjoin('countries', function ($join) {
            $join->on('value_added_courses.country_id', '=', 'countries.id');
        })->leftjoin('document_type', function ($join) {
            $join->on('value_added_courses.document_id', '=', 'document_type.id');
        })->where('value_added_courses.candidate_id', $request->id)->get();
        
        $documentVerifications = DocumentVerification::select([
            'document_verifications.id',
            'document_type.name as document_name',
            'user.fname as fname',
            'user.lname as lname',
            'document_verifications.document_id',
            'document_verifications.document_number',
            'document_verifications.verification_date',
            'document_verifications.verification_mode',
            'document_verifications.verified',
            'document_verifications.remark',
            'document_verifications.file_upload',
            'document_verifications.created_at',
            'document_verifications.updated_at',
            'document_verifications.added_by'
        ])->leftjoin('document_type', function ($join) {
            $join->on('document_verifications.document_id', '=', 'document_type.id');
        })->leftjoin('user', function ($join) {
            $join->on('document_verifications.added_by', '=', 'user.id');
        })->where('document_verifications.candidate_id', $request->id)->get();

        $added_by = [];
        if ($candidate->added_by) {
            $added_by = User::where('id', $candidate->added_by)->first(['fname', 'lname']);
        }
        $edited_by = [];
        if ($candidate->edited_by) {
            $edited_by = User::where('id', $candidate->edited_by)->first(['fname', 'lname']);
        }

        $data = [];
        $data['candidate'] = $candidate;


        $prejoiningMedicalDocs = PrejoiningMedicalDocs::select([
            'prejoining_medical_docs.id',
            'user.fname as fname',
            'user.lname as lname',
            'countries.name as country_name',
            'prejoining_medical_docs.country_id',
            'prejoining_medical_docs.certificate_number',
            'prejoining_medical_docs.medical_id',
            'prejoining_medical_docs.added_by',
            'prejoining_medical_docs.issue_date',
            'prejoining_medical_docs.expiry_date',
            'prejoining_medical_docs.file_path',
            'prejoining_medical_docs.created_at',
            'prejoining_medical_docs.updated_at',
        ])->leftjoin('countries', function ($join) {
            $join->on('prejoining_medical_docs.country_id', '=', 'countries.id');
        })->leftjoin('user', function ($join) {
            $join->on('prejoining_medical_docs.added_by', '=', 'user.id');
        })->where('prejoining_medical_docs.candidate_id', $request->id)->get();
        
        $flagStateCrewDocuments = FlagStateCrewDocument::select([
            'flag_state_crew_documents.id',
            'user.fname as fname',
            'user.lname as lname',
            'flag_state_crew_documents.flag_doc_country',
            'flag_state_crew_documents.added_by',
            'flag_state_crew_documents.flag_doc_name',
            'flag_state_crew_documents.flag_doc_grade',
            'flag_state_crew_documents.issue_date',
            'flag_state_crew_documents.expiry_date',
            'flag_state_crew_documents.created_at',
            'flag_state_crew_documents.updated_at',
        ])->leftjoin('user', function ($join) {
            $join->on('flag_state_crew_documents.added_by', '=', 'user.id');
        })->where('flag_state_crew_documents.candidate_id', $request->id)->get();

        $prejoiningTravelDocs = PrejoiningTravelDocs::select([
            'prejoining_travel_docs.id',
            'user.fname as fname',
            'user.lname as lname',
            'countries.name as country_name',
            'prejoining_travel_docs.document_id',
            'prejoining_travel_docs.issue_date',
            'prejoining_travel_docs.expiry_date',
            'prejoining_travel_docs.file_path',
            'prejoining_travel_docs.created_at',
            'prejoining_travel_docs.updated_at',
            'prejoining_travel_docs.added_by'
        ])->leftjoin('countries', function ($join) {
            $join->on('prejoining_travel_docs.country_id', '=', 'countries.id');
        })->leftjoin('user', function ($join) {
            $join->on('prejoining_travel_docs.added_by', '=', 'user.id');
        })->where('prejoining_travel_docs.candidate_id', $request->id)->get();

        $postSignOffDocs = PostSignOffDocs::with('rank', 'user')->select([
            'postsignoff_docs.id',
            'postsignoff_docs.country_id',
            'user.fname as fname',
            'user.lname as lname',
            'countries.name as country_name',
            'postsignoff_docs.sign_off_rank',
            'postsignoff_docs.sign_off_reason',
            'postsignoff_docs.vessel_name',
            'postsignoff_docs.imo_number',
            'postsignoff_docs.sign_off_port',
            'postsignoff_docs.remark',
            'postsignoff_docs.sign_off_date',
            'postsignoff_docs.sign_on_date',
            'postsignoff_docs.arrival_date',
            'postsignoff_docs.contract_completion_date',
            'postsignoff_docs.created_at',
            'postsignoff_docs.updated_at',
            'postsignoff_docs.added_by',
        ])->leftjoin('countries', function ($join) {
            $join->on('postsignoff_docs.country_id', '=', 'countries.id');
        })->leftjoin('user', function ($join) {
            $join->on('postsignoff_docs.added_by', '=', 'user.id');
        })->where('postsignoff_docs.candidate_id', $request->id)->get();
        
        $planings = Planing::with('rank', 'user')->select([
            'planings.id',
            'planings.rank',
            'user.fname as fname',
            'user.lname as lname',
            'planings.vessel_name',
            'planings.contract_duration',
            'planings.tentative_travel_date',
            'planings.tentative_joining_schedule',
            'planings.wages',
            'planings.created_at',
            'planings.upload_file',
            'planings.approval_date',
            'planings.proposal_status',
            'planings.proposal_date',
            'planings.updated_at',
        ])->leftjoin('user', function ($join) {
            $join->on('planings.added_by', '=', 'user.id');
        })->where('planings.candidate_id', $request->id)->get();
        
        $postSignOnDocs = PostSignOnDoc::with('rank', 'user')->select([
            'postsignon_docs.id',
            'postsignon_docs.country_id',
            'countries.name as country_name',
            'user.fname as fname',
            'user.lname as lname',
            'postsignon_docs.issue_date',
            'postsignon_docs.sign_on_rank',
            'postsignon_docs.vessel_name',
            'postsignon_docs.imo_number',
            'postsignon_docs.sign_on_port',
            'postsignon_docs.contract_start_date',
            'postsignon_docs.remark',
            'postsignon_docs.sign_on_date',
            'postsignon_docs.sign_off_due',
            'postsignon_docs.created_at',
            'postsignon_docs.updated_at',
        ])->leftjoin('countries', function ($join) {
            $join->on('postsignon_docs.country_id', '=', 'countries.id');
        })->leftjoin('user', function ($join) {
            $join->on('postsignon_docs.added_by', '=', 'user.id');
        })->where('postsignon_docs.candidate_id', $request->id)->get();
        
        $RecordOfSeaServieces = RecordOfSeaServiece::select([
            'record_of_sea_services.id',
            'user.fname as fname',
            'user.lname as lname',
            'record_of_sea_services.added_by',
            'record_of_sea_services.rank',
            'record_of_sea_services.vessel_name',
            'record_of_sea_services.flag',
            'record_of_sea_services.vessel_type',
            'record_of_sea_services.grt',
            'record_of_sea_services.dwt',
            'record_of_sea_services.bhp',
            'record_of_sea_services.engine_type',
            'record_of_sea_services.sign_on_date',
            'record_of_sea_services.sign_off_date',
            'record_of_sea_services.period',
            'record_of_sea_services.reason_of_sign_off',
            'record_of_sea_services.owner_company',
            'record_of_sea_services.created_at',
            'record_of_sea_services.updated_at',
        ])->leftjoin('user', function ($join) {
            $join->on('record_of_sea_services.added_by', '=', 'user.id');
        })->where('record_of_sea_services.candidate_id', $request->id)->orderBy('record_of_sea_services.sign_on_date', 'desc')->get();
        
        $educations = Education::with('user')->where('candidate_id', $request->id)->get();
        
        $licences = Licence::with('country', 'user')->where('candidate_id', $request->id)->get();
        
        $reasonOfSignOffs = GlobalLookup::where('type', 'Sign Off Reason')->get()->pluck('option');
        
        $verification_document = GlobalLookup::where('type', 'Document Verification')->get()->pluck('option', 'id');

        $travel_document = TravelDocumentType::orderBy('name', 'asc')->get(['id', 'name']);
        $_travel_document = [];
        foreach ($travel_document as $key => $value) {
            $_travel_document[$value->id] = $value->name;
        }
        $preMedicalDocumentType = PreMedicalDocumentType::orderBy('name', 'asc')->get(['id', 'name']);
        $_preMedicalDocumentType = [];
        foreach ($preMedicalDocumentType as $key => $value) {
            $_preMedicalDocumentType[$value->id] = $value->name;
        }
        $post_sign_on_documents = GlobalLookup::where('type', 'Sign On Document')->get()->pluck('option','id')->toArray();
        $post_sign_off_documents = SignoffDocumentType::orderBy('name', 'asc')->get(['id', 'name']);
        $vessel_details = Vessel::where('ship_name', '!=', null)->where('imo_number', '!=', null)->get()->pluck('imo_number', 'ship_name')->toArray();
        $signon_details = PostSignOnDoc::whereNotNull('vessel_name')
        ->select('vessel_name', 'imo_number', 'country_id', 'sign_on_rank', 'sign_on_port')
        ->distinct()
        ->get()
        ->toArray();

        $dueDate = PostSignOnDoc::where('candidate_id', $request->id)->latest()->first();
        $vesselTypes = VesselType::whereIn('id', explode(",", $data['candidate']['vessel_type_id']))->pluck('name')->toArray();
        $_sign_off_documents = [];
        foreach ($post_sign_off_documents as $key => $value) {
            $_sign_off_documents[$value->id] = $value->name;
        }
        
        $nokDocs = NokDocs::where('candidate_id', $request->id)->with('nomineeRelationship')->get();
        $relationships = NomineeRelationship::all();
        
        return view('candidate_edit', [
            'countries' => $countries->toArray(),
            'states' => $states,
            'cities' => $cities,
            'ranks' => $ranks,
            'engineMakes' => $engineMake->toArray(),
            'availabilityStatus' => $availabilityStatus->toArray(),
            'USAVisaStatus' => $USAVisaStatus->toArray(),
            'vesselType' => $vesselType->toArray(),
            'documentType' => $documentType->toArray(),
            'seafarersDocs' => $seafarersDocs,
            'remarks' => $remarks,
            'data' => $data,
            'added_by' => $added_by,
            'edited_by' => $edited_by,
            'pre_joining_medicals' => $_preMedicalDocumentType,
            'pre_joining_travel_documents' => $_travel_document,
            'post_sign_off_documents' => $_sign_off_documents,
            'prejoiningMedicalDocs' => $prejoiningMedicalDocs,
            'prejoiningTravelDocs' => $prejoiningTravelDocs,
            'postSignOffDocs' => $postSignOffDocs,
            'RecordOfSeaServieces' => $RecordOfSeaServieces,
            'flagStateCrewDocuments' => $flagStateCrewDocuments,
            'educations' => $educations,
            'capacities' => $this->capacities,
            'licences' => $licences,
            'reasonOfSignOffs' => $reasonOfSignOffs,
            'postSignOnDocs' => $postSignOnDocs,
            'post_sign_on_documents' => $post_sign_on_documents,
            'vessel_details' => $vessel_details,
            'dueDate' => $dueDate,
            'vesselTypes' => $vesselTypes,
            'signon_details' => $signon_details,
            'documentVerifications' => $documentVerifications,
            'verification_document' => $verification_document,
            'nokDocs' => $nokDocs,
            'relationships' => $relationships,
            'planings' => $planings,
            'dceDocs' => $dceDocs,
            'valueCourses' => $valueCourses
        ]);
    }
    
    public function getStates($countryId)
    {
        $states = States::where('country_id', $countryId)->orderBy('name')->get();
        return response()->json($states);
    }

    public function getCities($stateId)
    {
        $cities = Cities::where('state_id', $stateId)->orderBy('name')->get();
        return response()->json($cities);
    }
    
    public function deleteCandidate(Request $request){
        $id = $request->id;
        $candidate = Candidate::find($id);

         if ($candidate) {
            $candidate->remarks()->delete();
            $candidate->documents()->delete();
            $candidate->services()->delete();
            $candidate->medicals()->delete();
            $candidate->flagStateDocs()->delete();
            $candidate->travelDocs()->delete();
            // $candidate->preJoinDocs()->delete();
            $candidate->signOffDocs()->delete();
            $candidate->delete();
            return redirect()->back()->with('success', 'Candidate deleted successfully.');
        }
        return redirect()->back()->with('error', 'Candidate not found.');
    }
    
    public function addCandidateForm(Request $request)
    {
        #$password = $request->input('password');
        #$request->session()->put('user_id', '1');
        $countries = Countries::orderBy('name', 'asc')->get();
        $states = States::where('country_id', 101)->orderBy('name', 'asc')->get();
        $ranks = Ranks::orderBy('name', 'asc')->get();
        $engineMake = EngineMake::orderBy('name', 'asc')->get();
        $availabilityStatus = AvailabilityStatus::orderBy('name', 'asc')->get();
        $USAVisaStatus = USAVisaStatus::orderBy('name', 'asc')->get();
        $vesselType = VesselType::orderBy('name', 'asc')->get();
        $documentType = DocumentType::select(['id', 'name'])->orderBy('name', 'asc')->get();
        $data = [];
        if ($request->id) {
            $candidate = Candidate::where('id', $request->id)->first();
            $data['candidate'] = $candidate->toArray();
        }

        return view('candidate_add', [
            'countries' => $countries->toArray(),
            'states' => $states->toArray(),
            'ranks' => $ranks->toArray(),
            'engineMakes' => $engineMake->toArray(),
            'availabilityStatus' => $availabilityStatus->toArray(),
            'USAVisaStatus' => $USAVisaStatus->toArray(),
            'vesselType' => $vesselType->toArray(),
            'documentType' => $documentType->toArray(),
            'data' => $data
        ]);
    }

    public function addCandidate(Request $request)
    {
        $user = Auth::user();

        $fields = $request->validate([
            'surname' => 'required|max:120',
            'given_name' => 'required|max:120',
            'middle_name' => 'nullable|max:120',
            'rank' => 'required|digits_between:1,5',
            'date_of_birth' => 'nullable|date_format:Y-m-d',
            'place_of_birth' => 'nullable|max:120',
            'nationality' => 'required|exists:App\Models\Countries,id',
            'religion' => 'nullable|max:120',
            'gender' => 'nullable|max:20',
            'marital_status' => 'nullable|max:50',
            'vessel_type' => 'required|nullable|array',
            'vessel_type.*' => 'required|exists:App\Models\VesselType,id',
            'license' => 'nullable|string',
            'passport_number' => 'nullable|unique:candidate,passport_number',
            'passport_issue_date' => 'nullable|date_format:Y-m-d',
            'passport_expiry_date' => 'nullable|date_format:Y-m-d',
            'availability_status' => 'required|digits_between:1,5',
            'indos_number' => 'nullable|unique:candidate,indos_number',
            'cdc_number' => 'required|nullable|max:120|unique:candidate,cdc_number',
            'cdc_issue_date' => 'nullable|date_format:Y-m-d',
            'cdc_expiry_date' => 'nullable|date_format:Y-m-d',
            'followup_date' => 'nullable|date_format:Y-m-d',
            'availability_date' => 'nullable|date_format:Y-m-d',
            'photo_upload' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'cv_upload' => 'nullable|mimes:pdf,xlx,csv,docs,jpg,jpeg,png|max:2048',
            'aramco_charter' => 'nullable'
        ]);

        $column = [
            'surname' => $request->get('surname'),
            'given_name' => $request->get('given_name'),
            'middle_name' => $request->get('middle_name'),
            'rank_id' => $request->get('rank'),
            'date_of_birth' => $request->get('date_of_birth'),
            'place_of_birth' => $request->get('place_of_birth'),
            'nationality_id' => $request->get('nationality'),
            'religion' => $request->get('religion'),
            'gender' => $request->get('gender'),
            'marital_status' => $request->get('marital_status'),
            'vessel_type_id' => implode(',', $request->get('vessel_type', [])),
            'license' => $request->get('license'),
            'passport_number' => $request->get('passport_number'),
            'passport_issue_date' => $request->get('passport_issue_date'),
            'passport_expiry_date' => $request->get('passport_expiry_date'),
            'availability_status_id' => $request->get('availability_status'),
            'cdc_number' => $request->get('cdc_number'),
            'cdc_issue_date' => $request->get('cdc_issue_date'),
            'cdc_expiry_date' => $request->get('cdc_expiry_date'),
            'followup_date' => $request->get('followup_date'),
            'availability_date' => $request->get('availability_date'),
            'indos_number' => $request->get('indos_number'),
            'aramco_charter' => $request->get('aramco_charter'),
            'added_by' =>  auth()->user()->id,
        ];

        $candidate = Candidate::create($column);

        if ($request->hasFile('photo_upload')) {
            $photoPath = $request->file('photo_upload')->store('public/' . $candidate->id);
            $candidate->update(['photo_upload' => $photoPath]);
        }

        if ($request->hasFile('cv_upload')) {
            $cvPath = $request->file('cv_upload')->store('public/' . $candidate->id);
            $candidate->update(['cv_upload_path' => $cvPath]);
        }

        $request->session()->flash('success', 'Candidate added successfully.');
        return redirect()->back();
    }
    
    public function editCandidate(Request $request)
    {
        $fields = $request->validate([
            'surname' => 'required|max:120',
            'given_name' => 'required|max:120',
            'middle_name' => 'nullable|max:120',
            'rank' => 'nullable|digits_between:1,5',
            'date_of_birth' => 'nullable|date_format:Y-m-d',
            'place_of_birth' => 'nullable|max:120',
            'nationality' => 'nullable|exists:App\Models\Countries,id',
            'religion' => 'nullable|max:120',
            'gender' => 'nullable|in:male,female,other',
            'marital_status' => 'nullable|max:50',
            'vessel_type.*' => 'nullable|exists:App\Models\VesselType,id',
            'license' => 'nullable|max:120',
            'passport_number' => 'nullable|unique:candidate,passport_number,' . $request->get('candidate_id'),
            'passport_issue_date' => 'nullable|date_format:Y-m-d',
            'passport_expiry_date' => 'nullable|date_format:Y-m-d',
            'availability_status' => 'nullable|exists:App\Models\AvailabilityStatus,id',
            'cdc_number' => 'nullable|unique:candidate,cdc_number,' . $request->get('candidate_id'),
            'cdc_issue_date' => 'nullable|date_format:Y-m-d',
            'indos_number' => 'nullable',
            'cdc_expiry_date' => 'nullable|date_format:Y-m-d',
            'followup_date' => 'nullable|date_format:Y-m-d',
            'availability_date' => 'nullable|date_format:Y-m-d',
            'photo_upload' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'cv_upload' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
            'aramco_charter' => 'nullable',
        ]);

        $candidate_id = $request->get('candidate_id');

        $column = [
            'surname' => $request->get('surname'),
            'given_name' => $request->get('given_name'),
            'middle_name' => $request->get('middle_name'),
            'rank_id' => $request->get('rank'),
            'date_of_birth' => $request->get('date_of_birth'),
            'place_of_birth' => $request->get('place_of_birth'),
            'nationality_id' => $request->get('nationality'),
            'religion' => $request->get('religion'),
            'gender' => $request->get('gender'),
            'marital_status' => $request->get('marital_status'),
            'vessel_type_id' => implode(',', $request->get('vessel_type', [])),
            'license' => $request->get('license'),
            'passport_number' => $request->get('passport_number'),
            'passport_issue_date' => $request->get('passport_issue_date'),
            'passport_expiry_date' => $request->get('passport_expiry_date'),
            'availability_status_id' => $request->get('availability_status'),
            'cdc_number' => $request->get('cdc_number'),
            'cdc_issue_date' => $request->get('cdc_issue_date'),
            'cdc_expiry_date' => $request->get('cdc_expiry_date'),
            'followup_date' => $request->get('followup_date'),
            'availability_date' => $request->get('availability_date'),
            'indos_number' => $request->get('indos_number'),
            'aramco_charter' => $request->get('aramco_charter'),
        ];

        if ($request->hasFile('photo_upload') && $request->file('photo_upload')->isValid()) {
            $filepath = $request->file('photo_upload')->store('public/' . $candidate_id);
            $column['photo_upload'] = $filepath;
        }

        if ($request->hasFile('cv_upload') && $request->file('cv_upload')->isValid()) {
            $filepath = $request->file('cv_upload')->store('public/' . $candidate_id);
            $column['cv_upload_path'] = $filepath;
        }

        Candidate::where('id', $candidate_id)->update($column);
        $request->session()->flash('success', 'Basic details have been successfully updated.');
        return redirect()->back();
    }
    
    public function saveAddress(Request $request)
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidate,id',
            'house_no' => 'nullable|string|max:255',
            'building_name' => 'nullable|string|max:255',
            'residence_address' => 'nullable|string|max:255',
            'state_id' => 'nullable',
            'city_id' => 'nullable',
            'country_id' => 'nullable',
            'domestic_airport' => 'nullable|string|max:255',
            'international_airport' => 'nullable|string|max:255',
            'email_id' => 'nullable|email',
            'contact_no_1' => 'nullable|string|max:20',
            'contact_no_2' => 'nullable|string|max:20',
            'province' => 'nullable',
        ]);
        $candidate = Candidate::where('id', $request->candidate_id)->first();

        $candidate->house_no = $request->house_no;
        $candidate->building_name = $request->building_name;
        $candidate->residence_address = $request->residence_address;
        $candidate->state_id = $request->state_id;
        $candidate->country_id = $request->country_id;
        $candidate->city_id = $request->city_id;
        $candidate->domestic_airport = $request->domestic_airport;
        $candidate->international_airport = $request->international_airport;
        $candidate->email_id = $request->email_id;
        $candidate->contact_no_1 = $request->contact_no_1;
        $candidate->contact_no_2 = $request->contact_no_2;
        $candidate->province = $request->province;
        
        $candidate->save();

        return redirect()->back()->with('success', 'Address updated successfully.');
    }
    
    
    public function nokDocs(Request $request){
        $fields = $request->validate([
            'candidate_id' => 'required|exists:candidate,id',
            'nok_docs.name.*' => 'nullable|string|max:100',
            'nok_docs.relationship_id.*' => 'nullable|exists:nominee_relationship,id',
            'nok_docs.gender.*' => 'nullable|string|in:male,female,other',
            'nok_docs.nok.*' => 'nullable|string|in:yes,no',
            'nok_docs.beneficiary.*' => 'nullable|string|max:255',
            'nok_docs.emergency_contact.*' => 'nullable|string|max:255',
            'nok_docs.contact_number.*' => 'nullable|string|max:255',
            'nok_docs.dob.*' => 'nullable|date',
            'nok_docs.remark.*' => 'nullable|string|max:1500',
            'nok_docs.file.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);
        $records = $fields['nok_docs'];
        
        $count = count($records['name']);
        
       for($i = 0; $i < $count; $i++){
        NokDocs::create([
            'candidate_id' => $fields['candidate_id'],
            'name' => $records['name'][$i],
            'dob' => $records['dob'][$i] ? date('Y-m-d', strtotime($records['dob'][$i])) : null,
            'beneficiary' => $records['beneficiary'][$i],
            'remark' => $records['remark'][$i],
            'relationship_id' => $records['relationship_id'][$i],
            'gender' => $records['gender'][$i],
            'nok' => $records['nok'][$i],
            'emergency_contact' => $records['emergency_contact'][$i],
            'contact_number' => $records['contact_number'][$i],
            'file_path' => $request->hasFile('nok_docs.file.'.$i) ? ($request->file('nok_docs.file.'.$i)->store('nok_uploads', 'public')) : '',
        ]);
       }

        
        return redirect()->back()->with('success', 'NOK information added successfully.');
        
    }
    
    
    public function saveAdditionalInfo(Request $request)
    {
        $request->validate([
            'candidate_id' => 'required|exists:candidate,id',
            'height' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'eye_color' => 'nullable|string|max:50',
            'hair_color' => 'nullable|string|max:50',
            'identification_mark' => 'nullable|string|max:255',
            'bmi' => 'nullable|string|max:10',
            'boiler_suit_size' => 'nullable|string|max:50',
            'shoe_size' => 'nullable|string|max:50',
        ]);

        $candidate = Candidate::findOrFail($request->candidate_id);

        $candidate->height = $request->height;
        $candidate->weight = $request->weight;
        $candidate->eye_color = $request->eye_color;
        $candidate->hair_color = $request->hair_color;
        $candidate->identification_mark = $request->identification_mark;
        $candidate->bmi = $request->bmi;
        $candidate->boiler_suit_size = $request->boiler_suit_size;
        $candidate->shoe_size = $request->shoe_size;

        $candidate->save();

        return redirect()->back()->with('success', 'Additional information updated successfully.');
    }
    
    public function addDocuments(Request $request)
    {
        $request->validate([
            'candidate_id'            => 'required',
            'country_id'              => 'required',
            'document_type_id'        => 'required',
            'certificate_number'      => 'nullable|string',
            'place_of_issue'          => 'nullable|string',
            'issue_date'              => 'nullable|date',
            'expiry_date'             => 'nullable|date',
            'file_path'               => 'required|file|mimes:pdf,xlx,csv,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $filepath = $request->file('file_path')->store('public/' . $request->candidate_id);

        SeafarersDocs::create([
            'candidate_id'        => $request->candidate_id,
            'country_id'          => $request->country_id,
            'document_type_id'    => $request->document_type_id,
            'certificate_number'  => $request->certificate_number,
            'place_of_issue'      => $request->place_of_issue,
            'issue_date'          => $request->issue_date,
            'expiry_date'         => $request->expiry_date,
            'file_path'           => $filepath,
        ]);

        return back()->with('success', 'Document added successfully.');
    }
    
    public function addVisa(Request $request)
    {
        $request->validate([
            'candidate_id'            => 'required',
            'document_type_id'        => 'required',
            'certificate_number'      => 'nullable|string',
            'place_of_issue'          => 'nullable|string',
            'issue_date'              => 'nullable|date',
            'expiry_date'             => 'nullable|date',
            'visa_arrive_date'        => 'nullable|date',
            'visa_country'            => 'nullable',
            'visa_issue_country'      => 'nullable',
            'visa_category'           => 'nullable',
            'visa_entry_type'         => 'nullable',
            'border_number'           => 'nullable',
            'remark'           => 'nullable',
            'file_path'               => 'required|file|mimes:pdf,xlx,csv,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $filepath = $request->file('file_path')->store('public/' . $request->candidate_id);
        //dd($request->visa_country);

        SeafarersDocs::create([
            'candidate_id'        => $request->candidate_id,
            'document_type_id'    => $request->document_type_id,
            'certificate_number'  => $request->certificate_number,
            'place_of_issue'      => $request->place_of_issue,
            'visa_country'        => $request->visa_country,
            'visa_issue_country'  => $request->visa_issue_country,
            'issue_date'          => $request->issue_date,
            'expiry_date'         => $request->expiry_date,
            'visa_arrive_date'    => $request->visa_arrive_date,
            'visa_category'       => $request->visa_category,
            'visa_entry_type'     => $request->visa_entry_type,
            'border_number'       => $request->border_number,
            'remark'       => $request->remark,
            'file_path'           => $filepath,
        ]);

        return back()->with('success', 'Document added successfully.');
    }
    
    public function addSeafarersDocs(Request $request)
    {
        $messages = [
            'seafarers_documents.country.*.required'       => 'Please choose a country.',
            'seafarers_documents.document_type.*.required' => 'Please choose a document type.',
            'seafarers_documents.file.*.required'          => 'Please choose a document file.',
        ];

        $fields = $request->validate([
            'candidate_id'                                => 'required|exists:App\Models\Candidate,id',
            'seafarers_documents.country.*'               => 'required|exists:App\Models\Countries,id',
            'seafarers_documents.document_type.*'         => 'required|exists:App\Models\DocumentType,id',
            'seafarers_documents.certificate_number.*'    => 'nullable',
            'seafarers_documents.stcw_regulation.*'    => 'nullable',
            'seafarers_documents.place_of_issue.*'        => 'nullable|string',
            'seafarers_documents.issue_date.*'            => 'nullable|date_format:m/d/Y',
            'seafarers_documents.expiry_date.*'           => 'nullable|date_format:m/d/Y',
            'seafarers_documents.file.*'                  => 'required|mimes:pdf,xlx,csv,docs,jpg,jpeg,png|max:2048',
        ], $messages);

        if ($request->hasFile('seafarers_documents.file')) {
            $files = $request->file('seafarers_documents.file');
            foreach ($files as $key => $file) {
                $filepath = $file->store('public/' . $fields['candidate_id']);

                SeafarersDocs::create([
                    'candidate_id'       => $fields['candidate_id'],
                    'country_id'         => $fields['seafarers_documents']['country'][$key],
                    'document_type_id'   => $fields['seafarers_documents']['document_type'][$key],
                    'certificate_number' => $fields['seafarers_documents']['certificate_number'][$key],
                    'place_of_issue'     => $fields['seafarers_documents']['place_of_issue'][$key],
                    'stcw_regulation'     => $fields['seafarers_documents']['stcw_regulation'][$key],
                    'issue_date'         => empty($fields['seafarers_documents']['issue_date'][$key])
                                            ? null
                                            : strtotime($fields['seafarers_documents']['issue_date'][$key]),
                    'expiry_date'        => empty($fields['seafarers_documents']['expiry_date'][$key])
                                            ? null
                                            : strtotime($fields['seafarers_documents']['expiry_date'][$key]),
                    'file_path'          => $filepath,
                ]);
            }
        }

        $request->session()->flash('success', 'Seafarers Documents added successfully.');
        return back();
    }
    
    public function addDceDoc(Request $request)
    {
        $messages = [
            'dce_docs.country.*.required'       => 'Please choose a country.',
            'dce_docs.document_type.*.required' => 'Please choose a document type.',
            'dce_docs.file.*.required'          => 'Please choose a document file.',
        ];

        $fields = $request->validate([
            'candidate_id'                                => 'required|exists:App\Models\Candidate,id',
            'dce_docs.country.*'               => 'required|exists:App\Models\Countries,id',
            'dce_docs.document_type.*'         => 'required|exists:App\Models\DocumentType,id',
            'dce_docs.certificate_number.*'    => 'nullable',
            'dce_docs.place_of_issue.*'        => 'nullable|string',
            'dce_docs.issue_date.*'            => 'nullable|date_format:m/d/Y',
            'dce_docs.expiry_date.*'           => 'nullable|date_format:m/d/Y',
            'dce_docs.file.*'                  => 'required|mimes:pdf,xlx,csv,docs,jpg,jpeg,png|max:2048',
        ], $messages);

        if ($request->hasFile('dce_docs.file')) {
            $files = $request->file('dce_docs.file');
            foreach ($files as $key => $file) {
                $filepath = $file->store('public/' . $fields['candidate_id']);

                DceDoc::create([
                    'candidate_id'       => $fields['candidate_id'],
                    'country_id'         => $fields['dce_docs']['country'][$key],
                    'document_id'   => $fields['dce_docs']['document_type'][$key],
                    'certificate_number' => $fields['dce_docs']['certificate_number'][$key],
                    'place_of_issue'     => $fields['dce_docs']['place_of_issue'][$key],
                    'issue_date'         => empty($fields['dce_docs']['issue_date'][$key])
                                            ? null
                                            : strtotime($fields['dce_docs']['issue_date'][$key]),
                    'expiry_date'        => empty($fields['dce_docs']['expiry_date'][$key])
                                            ? null
                                            : strtotime($fields['dce_docs']['expiry_date'][$key]),
                    'file_upload'          => $filepath,
                ]);
            }
        }

        $request->session()->flash('success', 'Dce Documents added successfully.');
        return back();
    }
    
    public function addValueAdded(Request $request)
    {
        $messages = [
            'value_added_docs.country.*.required'       => 'Please choose a country.',
            'value_added_docs.document_type.*.required' => 'Please choose a document type.',
            'value_added_docs.file.*.required'          => 'Please choose a document file.',
        ];

        $fields = $request->validate([
            'candidate_id'                                => 'required|exists:App\Models\Candidate,id',
            'value_added_docs.country.*'               => 'required|exists:App\Models\Countries,id',
            'value_added_docs.document_type.*'         => 'required|exists:App\Models\DocumentType,id',
            'value_added_docs.certificate_number.*'    => 'nullable',
            'value_added_docs.place_of_issue.*'        => 'nullable|string',
            'value_added_docs.issue_date.*'            => 'nullable|date_format:m/d/Y',
            'value_added_docs.expiry_date.*'           => 'nullable|date_format:m/d/Y',
            'value_added_docs.file.*'                  => 'required|mimes:pdf,xlx,csv,docs,jpg,jpeg,png|max:2048',
        ], $messages);

        if ($request->hasFile('value_added_docs.file')) {
            $files = $request->file('value_added_docs.file');
            foreach ($files as $key => $file) {
                $filepath = $file->store('public/' . $fields['candidate_id']);

                ValueAddedCourse::create([
                    'candidate_id'       => $fields['candidate_id'],
                    'country_id'         => $fields['value_added_docs']['country'][$key],
                    'document_id'   => $fields['value_added_docs']['document_type'][$key],
                    'certificate_number' => $fields['value_added_docs']['certificate_number'][$key],
                    'place_of_issue'     => $fields['value_added_docs']['place_of_issue'][$key],
                    'issue_date'         => empty($fields['value_added_docs']['issue_date'][$key])
                                            ? null
                                            : strtotime($fields['value_added_docs']['issue_date'][$key]),
                    'expiry_date'        => empty($fields['value_added_docs']['expiry_date'][$key])
                                            ? null
                                            : strtotime($fields['value_added_docs']['expiry_date'][$key]),
                    'file_upload'          => $filepath,
                ]);
            }
        }

        $request->session()->flash('success', 'Dce Documents added successfully.');
        return back();
    }
    
    public function addDocumentVerification(Request $request)
    {
        $messages = [
            'document_verification.document_id.*.required' => 'Please choose a document type.',
            'document_verification.file_upload.*.required'   => 'Please choose a document file.',
        ];

        $fields = $request->validate([
            'candidate_id'                              => 'required|exists:App\Models\Candidate,id',
            'document_verification.document_id.*'       => 'required|exists:App\Models\DocumentType,id',
            'document_verification.document_number.*'   => 'nullable',
            'document_verification.verification_date.*' => 'nullable|date',
            'document_verification.verification_mode.*' => 'nullable|string',
            'document_verification.verified.*'          => 'nullable',
            'document_verification.remark.*'            => 'nullable',
            'document_verification.file_upload.*'       => 'required|mimes:pdf,xls,csv,doc,jpg,jpeg,png|max:5120',
        ], $messages);
        

        if ($request->hasFile('document_verification.file_upload')) {
            $files = $request->file('document_verification.file_upload');
            foreach ($files as $key => $file) {
                $filepath = $file->store('public/' . $fields['candidate_id']);

                DocumentVerification::create([
                    'candidate_id'       => $fields['candidate_id'],
                    'document_id'        => $fields['document_verification']['document_id'][$key],
                    'document_number'    => $fields['document_verification']['document_number'][$key],
                    'verification_date' => empty($fields['document_verification']['verification_date'][$key])
                                            ? null
                                            : strtotime($fields['document_verification']['verification_date'][$key]),
                    'verification_mode'  => $fields['document_verification']['verification_mode'][$key],
                    'verified'           => $fields['document_verification']['verified'][$key],
                    'remark'             => $fields['document_verification']['remark'][$key],
                    'file_upload'          => $filepath,
                    'added_by'          => auth()->user()->id,
                ]);
            }
        }

        $request->session()->flash('success', 'Documents Verification added successfully.');
        return back();
    }
    
    public function addEducation(Request $request)
    {
        $request->validate([
            'candidate_id'              => 'required',
            'type'                      => 'required',
            'name'                      => 'required',
            'from_year'                 => 'nullable|date',
            'to_year'                   => 'nullable|date',
            'qualification_attained'    => 'nullable|string',
            'address'                   => 'nullable|string',
            'remark'                    => 'nullable|string',
            'upload_file'               => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $filePath = null;
        if ($request->hasFile('upload_file')) {
            $filePath = $request->file('upload_file')->store('educations', 'public');
        }

        Education::create([
            'candidate_id'              => $request->candidate_id,
            'type'                      => $request->type,
            'name'                      => $request->name,
            'from_year'                 => $request->from_year,
            'to_year'                   => $request->to_year,
            'qualification_attained'    => $request->qualification_attained,
            'address'                   => $request->address,
            'remark'                    => $request->remark,
            'upload_file'               => $filePath,
            'added_by'                  => auth()->user()->id
        ]);

        return back()->with('success', 'Education added successfully.');
    }
    
    public function addLicence(Request $request)
    {
        $request->validate([
            'candidate_id'             => 'required|exists:candidate,id',
            'type'                     => 'required|string',
            'document_number'          => 'required|string',
            'capacity'                 => 'required|string',
            'rank'                     => 'required|string',
            'original_issue_date'      => 'nullable|date',
            'issue_revalidation_date'  => 'nullable|date',
            'expiry_date'              => 'nullable|date',
            'issue_place'              => 'nullable|string',
            'country_id'               => 'required',
            'upload_file'              => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', // ✅ file validation
        ]);

        $filePath = null;
        if ($request->hasFile('upload_file')) {
            $filePath = $request->file('upload_file')->store('licences', 'public');
        }

        Licence::create([
            'candidate_id'             => $request->candidate_id,
            'type'                     => $request->type,
            'document_number'          => $request->document_number,
            'capacity'                 => $request->capacity,
            'rank'                     => $request->rank,
            'original_issue_date'      => $request->original_issue_date,
            'issue_revalidation_date'  => $request->issue_revalidation_date,
            'expiry_date'              => $request->expiry_date,
            'issue_place'              => $request->issue_place,
            'country_id'               => $request->country_id,
            'upload_file'              => $filePath,
            'added_by'                 => auth()->user()->id
        ]);

        return back()->with('success', 'Licence added successfully.');
    }
    
    public function prejoiningMedicals(Request $request)
    {
        $fields = $request->validate([
            'candidate_id' => 'required|exists:App\Models\Candidate,id',
            'pre_joining_medical.medical_id.*' => 'required',
            'pre_joining_medical.certificate_number.*' => 'required|string',
            'pre_joining_medical.country.*' => 'required|exists:App\Models\Countries,id',
            'pre_joining_medical.issue_date.*' => 'nullable|date_format:m/d/Y',
            'pre_joining_medical.expiry_date.*' => 'nullable|date_format:m/d/Y',
            'pre_joining_medical.file.*' => 'required|mimes:pdf,xlx,csv,docs,jpg,jpeg,png',
        ]);
        if ($request->hasFile('pre_joining_medical.file.*')) {
            $files = $request->file('pre_joining_medical.file.*');
            foreach ($files as $key => $file) {
                $filepath = $file->store('public/' . $fields['candidate_id']);
                PrejoiningMedicalDocs::create([
                    'candidate_id' => $fields['candidate_id'],
                    'country_id' => $fields['pre_joining_medical']['country'][$key],
                    'certificate_number' => $fields['pre_joining_medical']['certificate_number'][$key],
                    'medical_id' => $fields['pre_joining_medical']['medical_id'][$key],
                    'certificate_number' => $fields['pre_joining_medical']['certificate_number'][$key],
                    'issue_date' => empty($fields['pre_joining_medical']['issue_date'][$key]) ? null : strtotime($fields['pre_joining_medical']['issue_date'][$key]),
                    'expiry_date' => empty($fields['pre_joining_medical']['expiry_date'][$key]) ? null : strtotime($fields['pre_joining_medical']['expiry_date'][$key]),
                    'file_path' => $filepath,
                    'added_by' => auth()->user()->id
                ]);
            }
        }
        $request->session()->flash('success', 'Pre-joining Medicals Document added successfully.');
    }
    
    public function flagStateCrewDocuments(Request $request)
    {
        $fields = $request->validate([
            'candidate_id' => 'required|exists:App\Models\Candidate,id',
            'flag_state_crew_documents.flag_doc_country.*' => 'required',
            'flag_state_crew_documents.flag_doc_name.*' => 'required',
            'flag_state_crew_documents.flag_doc_grade.*' => 'required',
            'flag_state_crew_documents.issue_date.*' => 'nullable|date_format:m/d/Y',
            'flag_state_crew_documents.expiry_date.*' => 'nullable|date_format:m/d/Y',
        ]);
        
        $records = $fields['flag_state_crew_documents'];
        $count = count($records['flag_doc_country']);

        for ($i = 0; $i < $count; $i++) {
            FlagStateCrewDocument::create([
                'candidate_id' => $fields['candidate_id'],
                'flag_doc_country' => $records['flag_doc_country'][$i],
                'flag_doc_name' => $records['flag_doc_name'][$i],
                'flag_doc_grade' => $records['flag_doc_grade'][$i],
                'issue_date' => $records['issue_date'][$i],
                'expiry_date' => $records['expiry_date'][$i],
                'added_by' => auth()->user()->id,
            ]);
        }
        
        $request->session()->flash('success', 'Flag State Crew Documents added successfully.');
    }
    
    public function Planing(Request $request)
    {
        try {
            // ✅ Validate all required fields
            $fields = $request->validate([
                'candidate_id' => 'required|exists:App\Models\Candidate,id',
                'planings.rank.*' => 'required',
                'planings.vessel_name.*' => 'required',
                'planings.contract_duration.*' => 'required',
                'planings.wages.*' => 'required',
                'planings.proposal_status.*' => 'required',
                'planings.tentative_travel_date.*' => 'nullable|date_format:Y-m-d',
                'planings.tentative_joining_schedule.*' => 'nullable|date_format:Y-m-d',
                'planings.proposal_date.*' => 'nullable|date_format:Y-m-d',
                'planings.approval_date.*' => 'nullable|date_format:Y-m-d',
                'planings.upload_file.*' => 'nullable|mimes:pdf,xlsx,csv,doc,docx,jpg,jpeg,png|max:2048',
            ]);

            $records = $fields['planings'];
            $fileUploads = $request->file('planings.upload_file', []); // get file inputs safely
            $count = count($records['rank']);

            for ($i = 0; $i < $count; $i++) {
                $filePath = null;

                // ✅ Handle file upload
                if (isset($fileUploads[$i]) && $fileUploads[$i]->isValid()) {
                    $filePath = $fileUploads[$i]->store('planings', 'public');
                }

                // ✅ Create the record
                Planing::create([
                    'candidate_id' => $fields['candidate_id'],
                    'rank' => $records['rank'][$i],
                    'vessel_name' => $records['vessel_name'][$i],
                    'contract_duration' => $records['contract_duration'][$i],
                    'wages' => $records['wages'][$i],
                    'tentative_travel_date' => $records['tentative_travel_date'][$i] ?: null,
                    'tentative_joining_schedule' => $records['tentative_joining_schedule'][$i] ?: null,
                    'proposal_date' => $records['proposal_date'][$i] ?: null,
                    'approval_date' => $records['approval_date'][$i] ?: null,
                    'proposal_status' => $records['proposal_status'][$i] ?: null,
                    'upload_file' => $filePath,
                    'added_by' => auth()->id(),
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ], 500);
        }
    }
    
    public function prejoiningTravelDocs(Request $request)
    {
        $fields = $request->validate([
            'candidate_id' => 'required|exists:App\Models\Candidate,id',
            'pre_joining_travel_documents.document_id.*' => 'required',
            'pre_joining_travel_documents.country.*' => 'required|exists:App\Models\Countries,id',
            'pre_joining_travel_documents.issue_date.*' => 'nullable|date_format:m/d/Y',
            'pre_joining_travel_documents.expiry_date.*' => 'nullable|date_format:m/d/Y',
            'pre_joining_travel_documents.file.*' => 'required|mimes:pdf,xlx,csv,docs,jpg,jpeg,png',
        ]);
        if ($request->hasFile('pre_joining_travel_documents.file.*')) {
            $files = $request->file('pre_joining_travel_documents.file.*');
            foreach ($files as $key => $file) {
                $filepath = $file->store('public/' . $fields['candidate_id']);
                PrejoiningTravelDocs::create([
                    'candidate_id' => $fields['candidate_id'],
                    'country_id' => $fields['pre_joining_travel_documents']['country'][$key],
                    'document_id' => $fields['pre_joining_travel_documents']['document_id'][$key],
                    'issue_date' => empty($fields['pre_joining_travel_documents']['issue_date'][$key]) ? null : strtotime($fields['pre_joining_travel_documents']['issue_date'][$key]),
                    'expiry_date' => empty($fields['pre_joining_travel_documents']['expiry_date'][$key]) ? null : strtotime($fields['pre_joining_travel_documents']['expiry_date'][$key]),
                    'file_path' => $filepath,
                    'added_by' => auth()->user()->id,
                ]);
            }
        }
        $request->session()->flash('success', 'Pre-Joining Travel Documents added successfully.');
    }

    public function postSignOffDocs(Request $request)
    {
        $fields = $request->validate([
            'candidate_id' => 'required|exists:candidate,id',
            'post_sign_off_documents.country.*'  => 'required|exists:App\Models\Countries,id',
            'post_sign_off_documents.sign_off_rank.*' => 'required|string',
            'post_sign_off_documents.vessel_name.*'   => 'required|string',
            'post_sign_off_documents.imo_number.*'    => 'required|string',
            'post_sign_off_documents.sign_off_port.*' => 'required|string',
            'post_sign_off_documents.remark.*'        => 'required|string',
            'post_sign_off_documents.sign_off_reason.*'        => 'required|string',
            'post_sign_off_documents.issue_date.*'    => 'nullable|date_format:m/d/Y',
            'post_sign_off_documents.sign_off_date.*' => 'nullable|date_format:m/d/Y',
            'post_sign_off_documents.sign_on_date.*'  => 'nullable|date_format:m/d/Y',
            'post_sign_off_documents.arrival_date.*'  => 'nullable|date_format:m/d/Y',
            'post_sign_off_documents.contract_completion_date.*'  => 'nullable|date_format:m/d/Y',
        ]);
        $onBoardWithUs = AvailabilityStatus::where('name', 'On-Leave')->first()->id;
        $candidate = Candidate::find($fields['candidate_id']);
        if ($candidate) {
            $candidate->update(['availability_status_id' => $onBoardWithUs]);
            $candidate->vessel_name = null;
            $candidate->save();
        }
        if (!empty($fields['post_sign_off_documents']['vessel_name'])) {
            foreach ($fields['post_sign_off_documents']['vessel_name'] as $key => $vesselName) {
                PostSignOffDocs::create([
                    'candidate_id' => $fields['candidate_id'],
                    'country_id' => $fields['post_sign_off_documents']['country'][$key],
                    'sign_off_rank' => $fields['post_sign_off_documents']['sign_off_rank'][$key],
                    'vessel_name' => $vesselName,
                    'imo_number' => $fields['post_sign_off_documents']['imo_number'][$key],
                    'sign_off_port' => $fields['post_sign_off_documents']['sign_off_port'][$key],
                    'remark' => $fields['post_sign_off_documents']['remark'][$key],
                    'sign_off_reason' => $fields['post_sign_off_documents']['sign_off_reason'][$key],
                    'issue_date' => empty($fields['post_sign_off_documents']['issue_date'][$key]) ? null : strtotime($fields['post_sign_off_documents']['issue_date'][$key]),
                    'sign_off_date' => empty($fields['post_sign_off_documents']['sign_off_date'][$key]) ? null : strtotime($fields['post_sign_off_documents']['sign_off_date'][$key]),
                    'sign_on_date' => empty($fields['post_sign_off_documents']['sign_on_date'][$key]) ? null : strtotime($fields['post_sign_off_documents']['sign_on_date'][$key]),
                    'arrival_date' => empty($fields['post_sign_off_documents']['arrival_date'][$key]) ? null : strtotime($fields['post_sign_off_documents']['arrival_date'][$key]),
                    'contract_completion_date' => empty($fields['post_sign_off_documents']['contract_completion_date'][$key]) ? null : strtotime($fields['post_sign_off_documents']['contract_completion_date'][$key]),
                    'added_by' => auth()->user()->id
                ]);
            }
        }
        $request->session()->flash('success', 'Post-Sign Off Document added successfully.');
    }
    
    public function postSignOnDocs(Request $request)
    {
        $fields = $request->validate([
            'candidate_id' => 'required|exists:candidate,id',
            'post_sign_on_documents.country.*'  => 'required|exists:App\Models\Countries,id',
            'post_sign_on_documents.sign_on_rank.*' => 'required|string',
            'post_sign_on_documents.vessel_name.*'   => 'required|string',
            'post_sign_on_documents.imo_number.*'    => 'required|string',
            'post_sign_on_documents.sign_on_port.*' => 'required|string',
            'post_sign_on_documents.remark.*'        => 'required|string',
            'post_sign_on_documents.issue_date.*'    => 'nullable|date_format:m/d/Y',
            'post_sign_on_documents.sign_on_date.*' => 'nullable|date_format:m/d/Y',
            'post_sign_on_documents.sign_off_due.*' => 'nullable|date_format:m/d/Y',
            'post_sign_on_documents.contract_start_date.*' => 'nullable|date_format:m/d/Y',
        ]);
        $onBoardWithUs = AvailabilityStatus::where('name', 'On-board with us')->first()->id;
        $candidate = Candidate::find($fields['candidate_id']);
        if ($candidate) {
            $candidate->update(['availability_status_id' => $onBoardWithUs]);
            $candidate->vessel_name = $fields['post_sign_on_documents']['vessel_name'][0];
            $candidate->save();
        }
       if (!empty($fields['post_sign_on_documents']['vessel_name'])) {
            foreach ($fields['post_sign_on_documents']['vessel_name'] as $key => $vesselName) {
                PostSignOnDoc::create([
                    'candidate_id' => $fields['candidate_id'],
                    'country_id'   => $fields['post_sign_on_documents']['country'][$key] ?? null,
                    'sign_on_rank' => $fields['post_sign_on_documents']['sign_on_rank'][$key] ?? null,
                    'vessel_name'  => $vesselName,
                    'imo_number'   => $fields['post_sign_on_documents']['imo_number'][$key] ?? null,
                    'sign_on_port' => $fields['post_sign_on_documents']['sign_on_port'][$key] ?? null,
                    'remark'       => $fields['post_sign_on_documents']['remark'][$key] ?? null,
                    'issue_date'   => !empty($fields['post_sign_on_documents']['issue_date'][$key])
                                        ? strtotime($fields['post_sign_on_documents']['issue_date'][$key])
                                        : null,
                    'sign_on_date' => !empty($fields['post_sign_on_documents']['sign_on_date'][$key])
                                        ? strtotime($fields['post_sign_on_documents']['sign_on_date'][$key])
                                        : null,
                    'sign_off_due' => !empty($fields['post_sign_on_documents']['sign_off_due'][$key])
                                        ? strtotime($fields['post_sign_on_documents']['sign_off_due'][$key])
                                        : null,
                    'contract_start_date' => !empty($fields['post_sign_on_documents']['contract_start_date'][$key])
                                        ? strtotime($fields['post_sign_on_documents']['contract_start_date'][$key])
                                        : null,
                    'added_by'     => auth()->id(),
                ]);
            }
        }
        $request->session()->flash('success', 'Post-Sign On Document added successfully.');
    }
    
    public function recordOfSeaServices(Request $request)
    {
        $fields = $request->validate([
            'candidate_id' => 'required|exists:App\Models\Candidate,id',
            'record_of_sea_services.rank.*' => 'required',
            'record_of_sea_services.vessel_name.*' => 'required',
            'record_of_sea_services.flag.*' => 'required',
            'record_of_sea_services.vessel_type.*' => 'required',
            'record_of_sea_services.grt.*' => 'required',
            'record_of_sea_services.dwt.*' => 'required',
            'record_of_sea_services.bhp.*' => 'required',
            'record_of_sea_services.engine_type.*' => 'required',
            'record_of_sea_services.sign_on_date.*' => 'required|date',
            'record_of_sea_services.sign_off_date.*' => 'required|date',
            'record_of_sea_services.period.*' => 'required',
            'record_of_sea_services.reason_of_sign_off.*' => 'required',
            'record_of_sea_services.owner_company.*' => 'required',
        ]);

        $records = $fields['record_of_sea_services'];
        $count = count($records['rank']);

        for ($i = 0; $i < $count; $i++) {
            RecordOfSeaServiece::create([
                'candidate_id' => $fields['candidate_id'],
                'rank' => $records['rank'][$i],
                'vessel_name' => $records['vessel_name'][$i],
                'flag' => $records['flag'][$i],
                'vessel_type' => $records['vessel_type'][$i],
                'grt' => $records['grt'][$i],
                'dwt' => $records['dwt'][$i],
                'bhp' => $records['bhp'][$i],
                'engine_type' => $records['engine_type'][$i],
                'sign_on_date' => $records['sign_on_date'][$i],
                'sign_off_date' => $records['sign_off_date'][$i],
                'period' => $records['period'][$i],
                'reason_of_sign_off' => $records['reason_of_sign_off'][$i],
                'owner_company' => $records['owner_company'][$i],
                'added_by' => auth()->user()->id,
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Record(s) saved successfully.']);
    }

    public function deletePrejoiningTravelDocuments(Request $request)
    {
        $prejoining_travel_docs_id = $request->get('id');
        $candidate_id = $request->get('candidate_id');

        $prejoiningTravelDocs = PrejoiningTravelDocs::where('candidate_id', $candidate_id)->where('id', $prejoining_travel_docs_id)->first(['file_path']);
        if ($prejoiningTravelDocs) {
            if ($prejoiningTravelDocs->file_path) {
                $file_path = storage_path('app/' . $prejoiningTravelDocs->file_path);
                if (\Illuminate\Support\Facades\File::exists($file_path)) {
                    echo "Delete\n";
                    \Illuminate\Support\Facades\File::delete($file_path);
                }
            }
            PrejoiningTravelDocs::where('candidate_id', $candidate_id)->where('id', $prejoining_travel_docs_id)->delete();
            $request->session()->flash('success', 'Pre-Joining Travel Document deleted successfully.');
        }
    }
    public function deleteflagStateCrewDocuments(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');
        $record = FlagStateCrewDocument::where('candidate_id', $candidate_id)->where('id', $id)->first();
        if ($record) {
            $record->delete();
            return response()->json(['success' => true, 'message' => 'Record deleted successfully.']);
        }
        return response()->json(['success' => false, 'message' => 'Record not found.$id'], 404);
    }
    public function deleteplaning(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');
        $record = Planing::where('candidate_id', $candidate_id)->where('id', $id)->first();
        if ($record) {
            $record->delete();
            return response()->json(['success' => true, 'message' => 'Record deleted successfully.']);
        }
        return response()->json(['success' => false, 'message' => 'Record not found.$id'], 404);
    }
    public function deletePrejoiningMedical(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');

        $prejoiningMedicalDocs = PrejoiningMedicalDocs::where('candidate_id', $candidate_id)->where('id', $id)->first(['file_path']);
        if ($prejoiningMedicalDocs) {
            if ($prejoiningMedicalDocs->file_path) {
                $file_path = storage_path('app/' . $prejoiningMedicalDocs->file_path);
                if (\Illuminate\Support\Facades\File::exists($file_path)) {
                    echo "Delete\n";
                    \Illuminate\Support\Facades\File::delete($file_path);
                }
            }
            PrejoiningMedicalDocs::where('candidate_id', $candidate_id)->where('id', $id)->delete();
            $request->session()->flash('success', 'Pre-Joining Medical Document deleted successfully.');
        } else {
            $request->session()->flash('error', 'Error deleting Pre-Joining Medical Document.');
        }
    }
    public function deleteSeafarersDocument(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');

        $seafarersDocs = SeafarersDocs::where('candidate_id', $candidate_id)->where('id', $id)->first(['file_path']);
        if ($seafarersDocs) {
            if ($seafarersDocs->file_path) {
                $file_path = storage_path('app/' . $seafarersDocs->file_path);
                if (\Illuminate\Support\Facades\File::exists($file_path)) {
                    echo "Delete\n";
                    \Illuminate\Support\Facades\File::delete($file_path);
                }
            }
            SeafarersDocs::where('candidate_id', $candidate_id)->where('id', $id)->delete();
            $request->session()->flash('success', 'Seafarers Document deleted successfully.');
        }
    }
    public function deleteDceDocument(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');

        $dceDocs = DceDoc::where('candidate_id', $candidate_id)->where('id', $id)->first(['file_upload']);
        if ($dceDocs) {
            if ($dceDocs->file_upload) {
                $file_upload = storage_path('app/' . $dceDocs->file_upload);
                if (\Illuminate\Support\Facades\File::exists($file_upload)) {
                    echo "Delete\n";
                    \Illuminate\Support\Facades\File::delete($file_upload);
                }
            }
            DceDoc::where('candidate_id', $candidate_id)->where('id', $id)->delete();
            $request->session()->flash('success', 'Dce Document deleted successfully.');
        }
    }
    public function deleteValueAddedDocument(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');

        $valueAddedDocs = DceDoc::where('candidate_id', $candidate_id)->where('id', $id)->first(['file_upload']);
        if ($valueAddedDocs) {
            if ($valueAddedDocs->file_upload) {
                $file_upload = storage_path('app/' . $valueAddedDocs->file_upload);
                if (\Illuminate\Support\Facades\File::exists($file_upload)) {
                    echo "Delete\n";
                    \Illuminate\Support\Facades\File::delete($file_upload);
                }
            }
            ValueAddedCourse::where('candidate_id', $candidate_id)->where('id', $id)->delete();
            $request->session()->flash('success', 'Value Added Course Document deleted successfully.');
        }
    }
    public function deleteDocumentVerification(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');

        $docVerification = DocumentVerification::where('candidate_id', $candidate_id)->where('id', $id)->first(['file_upload']);
        if ($docVerification) {
            if ($docVerification->file_upload) {
                $file_upload = storage_path('app/' . $docVerification->file_path);
                if (\Illuminate\Support\Facades\File::exists($file_upload)) {
                    echo "Delete\n";
                    \Illuminate\Support\Facades\File::delete($file_upload);
                }
            }
            DocumentVerification::where('candidate_id', $candidate_id)->where('id', $id)->delete();
            $request->session()->flash('success', 'Document deleted successfully.');
        }
    }
    public function deletePostsignoffDocument(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');
        SignOffDocuments::where('signoff_id', $id)->delete();

        $postSignOffDocs = PostSignOffDocs::where('candidate_id', $candidate_id)->where('id', $id);
        if ($postSignOffDocs) {
            PostSignOffDocs::where('candidate_id', $candidate_id)->where('id', $id)->delete();
            $request->session()->flash('success', 'Post-Sign Off Documents deleted successfully.');
        }
    }
    
    public function deletePostsignonDocument(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');
        SignOnDocuments::where('signon_id', $id)->delete();

        $postSignOnDocs = PostSignOnDoc::where('candidate_id', $candidate_id)->where('id', $id);
        if ($postSignOnDocs) {
            PostSignOnDoc::where('candidate_id', $candidate_id)->where('id', $id)->delete();
            $candidate = Candidate::find($candidate_id);
            $candidate->vessel_name = null;
            $candidate->availability_status_id = 14;
            $request->session()->flash('success', 'Post-Sign On Documents deleted successfully.');
        }
    }
    
    public function deleterecordOfSeaServices(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');
        $record = RecordOfSeaServiece::where('candidate_id', $candidate_id)->where('id', $id)->first();
        if ($record) {
            $record->delete();
            return response()->json(['success' => true, 'message' => 'Record deleted successfully.']);
        }
        return response()->json(['success' => false, 'message' => 'Record not found.$id'], 404);
    }
    
    public function deleteRemark(Request $request)
    {
        $id = $request->get('id');
        $candidate_id = $request->get('candidate_id');
        $record = CandidateRemarks::where('candidate_id', $candidate_id)->where('id', $id)->first();
        if ($record) {
            $record->delete();
            return response()->json(['success' => true, 'message' => 'Record deleted successfully.']);
        }
        return response()->json(['success' => false, 'message' => 'Record not found.$id'], 404);
    }
    
    public function deleteLicence(Request $request)
    {
        Licence::where('id', $request->id)->delete();

        return response()->json(['status' => 'success', 'message' => 'Licence deleted successfully.']);
    }
    
    public function deleteEducation(Request $request)
    {
        Education::where('id', $request->id)->delete();

        return response()->json(['status' => 'success', 'message' => 'Education deleted successfully.']);
    }
    
    public function updaterecordOfSeaServices(Request $request)
    {
        $record = RecordOfSeaServiece::findOrFail($request->id);

        $record->rank = $request->input('record_of_sea_services_existing.rank');
        $record->vessel_name = $request->input('record_of_sea_services_existing.vessel_name');
        $record->flag = $request->input('record_of_sea_services_existing.flag');
        $record->vessel_type = $request->input('record_of_sea_services_existing.vessel_type');
        $record->grt = $request->input('record_of_sea_services_existing.grt');
        $record->dwt = $request->input('record_of_sea_services_existing.dwt');
        $record->bhp = $request->input('record_of_sea_services_existing.bhp');
        $record->engine_type = $request->input('record_of_sea_services_existing.engine_type');
        $record->sign_on_date = $request->input('record_of_sea_services_existing.sign_on_date');
        $record->sign_off_date = $request->input('record_of_sea_services_existing.sign_off_date');
        $record->period = $request->input('record_of_sea_services_existing.period');
        $record->reason_of_sign_off = $request->input('record_of_sea_services_existing.reason_of_sign_off');
        $record->owner_company = $request->input('record_of_sea_services_existing.owner_company');

        $record->save();

        return response()->json(['status' => 'success']);
    }
    
    public function updatePlaning(Request $request)
    {
        $record = Planing::findOrFail($request->id);

        // ✅ Update text fields
        $record->rank = $request->input('planings.rank');
        $record->vessel_name = $request->input('planings.vessel_name');
        $record->contract_duration = $request->input('planings.contract_duration');
        $record->wages = $request->input('planings.wages');
        $record->tentative_travel_date = $request->input('planings.tentative_travel_date') ?? null;
        $record->tentative_joining_schedule = $request->input('planings.tentative_joining_schedule') ?? null;
        $record->proposal_date = $request->input('planings.proposal_date') ?? null;
        $record->approval_date = $request->input('planings.approval_date') ?? null;
        $record->proposal_status = $request->input('planings.proposal_status') ?? null;

        // ✅ Handle file upload (optional)
        if ($request->hasFile('planings.upload_file') && $request->file('planings.upload_file')->isValid()) {
            // Delete old file if exists
            $fullPath = storage_path('app/public/' . $record->file_path);
            if ($record->file_path && file_exists($fullPath)) {
                @unlink($fullPath); // delete old file
            }


            // Store new file
            $filePath = $request->file('planings.upload_file')->store('planings', 'public');
            $record->upload_file = $filePath;
        }

        $record->save();

        return response()->json(['status' => 'success']);
    }
    
    public function updatePostSignOffDocs(Request $request)
    {
        $id = $request->input('post_sign_off_documents.id.0'); // <-- get the first id
        $candidate_id = $request->input('post_sign_off_documents.candidate_id.0'); // <-- get the first id
        if($candidate_id){
            $candidate = Candidate::find($candidate_id);
            $candidate->vessel_name = null;
            $candidate->save();
        }
        $doc = PostSignOffDocs::findOrFail($id);

        $doc->country_id    = $request->input('post_sign_off_documents.country.0');
        $doc->sign_off_rank = $request->input('post_sign_off_documents.sign_off_rank.0');
        $doc->vessel_name   = $request->input('post_sign_off_documents.vessel_name.0');
        $doc->imo_number    = $request->input('post_sign_off_documents.imo_number.0');
        $doc->sign_off_port = $request->input('post_sign_off_documents.sign_off_port.0');
        $doc->remark        = $request->input('post_sign_off_documents.remark.0');
        $doc->sign_off_reason  = $request->input('post_sign_off_documents.sign_off_reason.0');
        $doc->issue_date    = $request->filled('post_sign_off_documents.issue_date.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_off_documents.issue_date.0')))
                                    : null;
        $doc->sign_off_date = $request->filled('post_sign_off_documents.sign_off_date.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_off_documents.sign_off_date.0')))
                                    : null; 
        $doc->sign_on_date = $request->filled('post_sign_off_documents.sign_on_date.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_off_documents.sign_on_date.0')))
                                    : null;
        $doc->arrival_date = $request->filled('post_sign_off_documents.arrival_date.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_off_documents.arrival_date.0')))
                                    : null;
        $doc->contract_completion_date = $request->filled('post_sign_off_documents.contract_completion_date.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_off_documents.contract_completion_date.0')))
                                    : null;

        $doc->save();

        return response()->json(['status' => 'success']);
    }
    
    
    public function updateSeafarersDocs(Request $request){
        $id = $request->input('seafarers_documents.id.0');
        $doc = SeafarersDocs::findorfail($id);
        $doc->candidate_id = $request->input('candidate_id');
        
        $doc->country_id = $request->input('seafarers_documents.country_id.0');
        $doc->document_type_id = $request->input('seafarers_documents.document_type_id.0');
        $doc->certificate_number = $request->input('seafarers_documents.certificate_number.0');
        $doc->place_of_issue = $request->input('seafarers_documents.place_of_issue.0');
        $doc->stcw_regulation = $request->input('seafarers_documents.stcw_regulation.0');
        $doc->issue_date = $request->filled('seafarers_documents.issue_date.0')?date('Y-m-d', strtotime($request->input('seafarers_documents.issue_date.0')))
                                                                                :null ;
        $doc->expiry_date = $request->input('seafarers_documents.expiry_date.0')?date('Y-m-d', strtotime($request->input('seafarers_documents.expiry_date.0')))
                                                                                :null ;
        if ($request->hasFile('seafarers_documents.file_path.0')) {
            $file = $request->file('seafarers_documents.file_path.0');
            $filepath = $file->store('public/' . $request->input('candidate_id'));
            $doc->file_path = $filepath;
        }
        $doc->save();
    }
    
    public function updateDceDocs(Request $request){
        $id = $request->input('dce_docs.id.0');
        $doc = DceDoc::findorfail($id);
        $doc->candidate_id = $request->input('candidate_id');
        
        $doc->country_id = $request->input('dce_docs.country_id.0');
        $doc->document_id = $request->input('dce_docs.document_id.0');
        $doc->certificate_number = $request->input('dce_docs.certificate_number.0');
        $doc->place_of_issue = $request->input('dce_docs.place_of_issue.0');
        $doc->issue_date = $request->filled('dce_docs.issue_date.0')?date('Y-m-d', strtotime($request->input('dce_docs.issue_date.0')))
                                                                                :null ;
        $doc->expiry_date = $request->input('dce_docs.expiry_date.0')?date('Y-m-d', strtotime($request->input('dce_docs.expiry_date.0')))
                                                                                :null ;
        if ($request->hasFile('dce_docs.file_upload.0')) {
            $file = $request->file('dce_docs.file_upload.0');
            $filepath = $file->store('public/' . $request->input('candidate_id'));
            $doc->file_upload = $filepath;
        }
        $doc->save();
    }
    
    public function updateValueAddedDocs(Request $request){
        $id = $request->input('value_added_docs.id.0');
        $doc = ValueAddedCourse::findorfail($id);
        $doc->candidate_id = $request->input('candidate_id');
        
        $doc->country_id = $request->input('value_added_docs.country_id.0');
        $doc->document_id = $request->input('value_added_docs.document_id.0');
        $doc->certificate_number = $request->input('value_added_docs.certificate_number.0');
        $doc->place_of_issue = $request->input('value_added_docs.place_of_issue.0');
        $doc->issue_date = $request->filled('value_added_docs.issue_date.0')?date('Y-m-d', strtotime($request->input('value_added_docs.issue_date.0')))
                                                                                :null ;
        $doc->expiry_date = $request->input('value_added_docs.expiry_date.0')?date('Y-m-d', strtotime($request->input('value_added_docs.expiry_date.0')))
                                                                                :null ;
        if ($request->hasFile('value_added_docs.file_upload.0')) {
            $file = $request->file('value_added_docs.file_upload.0');
            $filepath = $file->store('public/' . $request->input('candidate_id'));
            $doc->file_upload = $filepath;
        }
        $doc->save();
    }
    
    public function updatePassportDocs(Request $request){
        $id = $request->input('passport_documents.id.0');
        $doc = SeafarersDocs::findorfail($id);
        $doc->certificate_number = $request->input('passport_documents.certificate_number.0');
        $doc->country_id = $request->input('passport_documents.country_id.0');
        $doc->issue_date = $request->input('passport_documents.issue_date.0');
        $doc->expiry_date = $request->input('passport_documents.expiry_date.0');
        if($request->hasFile('passport_documents.file.0')){
            $file = $request->file('passport_documents.file.0');
            $filePath = $file->store('public/' . $request->input('passport_documents.id.0'));
            $doc->file_path = $filePath;
        }
        
        $doc->save();
    }
    
    public function updateCdcDocs(Request $request){
        $id = $request->input('cdc_documents.id.0');
        $doc = SeafarersDocs::findorfail($id);
        $doc->certificate_number = $request->input('cdc_documents.certificate_number.0');
        $doc->country_id = $request->input('cdc_documents.country_id.0');
        $doc->issue_date = $request->input('cdc_documents.issue_date.0');
        $doc->expiry_date = $request->input('cdc_documents.expiry_date.0');
        $doc->place_of_issue = $request->input('cdc_documents.place_of_issue.0');
        if($request->hasFile('cdc_documents.file.0')){
            $file = $request->file('cdc_documents.file.0');
            $filePath = $file->store('public/' . $request->input('cdc_documents.id.0'));
            $doc->file_path = $filePath;
        }

        $doc->save();
    }
    
    public function updateLicenceDocs(Request $request){
        $id = $request->input('licence_documents.id.0');
        $licence = Licence::findorfail($id);
        $licence->document_number = $request->input('licence_documents.document_number.0');
        $licence->type = $request->input('licence_documents.type.0');
        $licence->issue_revalidation_date = $request->input('licence_documents.issue_revalidation_date.0');
        $licence->expiry_date = $request->input('licence_documents.expiry_date.0');
        $licence->country_id = $request->input('licence_documents.country_id.0');
        $licence->type = $request->input('licence_documents.licence_type.0');
        $licence->capacity = $request->input('licence_documents.licence_capacity.0');
        $licence->rank = $request->input('licence_documents.rank.0');
        $licence->original_issue_date = $request->input('licence_documents.original_issue_date.0');
        $licence->issue_place = $request->input('licence_documents.issue_place.0');
        $licence->save();
    }
    
    public function updateEduDocs(Request $request){
        $id = $request->input('edu_docs.id.0');
        $eduDoc = Education::findorfail($id);
        $eduDoc->type = $request->input('edu_docs.type.0');
        $eduDoc->name = $request->input('edu_docs.name.0');
        $eduDoc->from_year = $request->input('edu_docs.from_year.0');
        $eduDoc->to_year = $request->input('edu_docs.to_year.0');
        $eduDoc->qualification_attained = $request->input('edu_docs.qualification.0');
        $eduDoc->remark = $request->input('edu_docs.remark.0');
        $eduDoc->address = $request->input('edu_docs.address.0');
        $eduDoc->save();
    }
    
    public function updateDocumentVerification(Request $request){
        $id = $request->input('document_verification.id.0');
        $doc = DocumentVerification::findOrFail($id);
        $doc->candidate_id = $request->input('candidate_id');

        $doc->document_id = $request->input('document_verification.document_id.0');
        $doc->document_number = $request->input('document_verification.document_number.0');
        $doc->verification_date = $request->input('document_verification.verification_date.0') 
                                    ? strtotime($request->input('document_verification.verification_date.0')) 
                                    : null;
        $doc->verification_mode = $request->input('document_verification.verification_mode.0');
        $doc->verified = $request->input('document_verification.verified.0');
        $doc->remark = $request->input('document_verification.remark.0');

        // Handle file upload
        if ($request->hasFile('document_verification.file_upload.0')) {
            $file = $request->file('document_verification.file_upload.0');
            $filepath = $file->store('public/' . $request->input('candidate_id'));
            $doc->file_upload = $filepath;
        }

        $doc->save();
    }
    
    public function updatePostSignOnDocs(Request $request)
    {
        $id = $request->input('post_sign_on_documents.id.0'); // <-- get the first id
        $candidate_id = $request->input('post_sign_on_documents.candidate_id.0'); // <-- get the first id
        if($candidate_id){
            $candidate = Candidate::find($candidate_id);
            $candidate->vessel_name = $request->input('post_sign_on_documents.vessel_name.0');
            $candidate->save();
        }
        $doc = PostSignOnDoc::findOrFail($id);

        $doc->country_id    = $request->input('post_sign_on_documents.country.0');
        $doc->sign_on_rank = $request->input('post_sign_on_documents.sign_on_rank.0');
        $doc->vessel_name   = $request->input('post_sign_on_documents.vessel_name.0');
        $doc->imo_number    = $request->input('post_sign_on_documents.imo_number.0');
        $doc->sign_on_port = $request->input('post_sign_on_documents.sign_on_port.0');
        $doc->remark        = $request->input('post_sign_on_documents.remark.0');
        $doc->issue_date    = $request->filled('post_sign_on_documents.issue_date.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_on_documents.issue_date.0')))
                                    : null;
        $doc->sign_on_date = $request->filled('post_sign_on_documents.sign_on_date.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_on_documents.sign_on_date.0')))
                                    : null;
        $doc->sign_off_due = $request->filled('post_sign_on_documents.sign_off_due.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_on_documents.sign_off_due.0')))
                                    : null;
        $doc->contract_start_date = $request->filled('post_sign_on_documents.contract_start_date.0')
                                    ? date('Y-m-d', strtotime($request->input('post_sign_on_documents.contract_start_date.0')))
                                    : null;

        $doc->save();

        return response()->json(['status' => 'success']);
    }
    
    
    public function updateLicence(Request $request, $id)
    {
        $request->validate([
            'type'                     => 'required|string',
            'document_number'          => 'required|string',
            'capacity'                 => 'required|string',
            'rank'                     => 'required|string',
            'original_issue_date'      => 'nullable|date',
            'issue_revalidation_date'  => 'nullable|date',
            'expiry_date'              => 'nullable|date',
            'issue_place'              => 'nullable|string',
            'country_id'               => 'required',
            'upload_file'              => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $licence = Licence::findOrFail($id);

        // Handle file upload if new file provided
        if ($request->hasFile('upload_file')) {
            $path = $request->file('upload_file')->store('public/licences');
            $licence->upload_file = $path;
        }

        $licence->update([
            'type'                     => $request->type,
            'document_number'          => $request->document_number,
            'capacity'                 => $request->capacity,
            'rank'                     => $request->rank,
            'original_issue_date'      => $request->original_issue_date,
            'issue_revalidation_date'  => $request->issue_revalidation_date,
            'expiry_date'              => $request->expiry_date,
            'issue_place'              => $request->issue_place,
            'country_id'               => $request->country_id,
        ]);

        return back()->with('success', 'Licence updated successfully.');
    }
    
    public function getDocs(Request $request)
    {
        try {
            $signonId = $request->input('signon_id');

            $postSignOnDoc = PostSignOnDoc::with('documents.document')
                ->where('id', $signonId)
                ->first();

            if (!$postSignOnDoc) {
                return response()->json([
                    'success'   => true,
                    'signon_id' => $signonId,
                    'documents' => [],
                    'message'   => 'No documents found for this sign-on ID.',
                ]);
            }

            return response()->json([
                'success'   => true,
                'signon_id' => $postSignOnDoc->id,
                'documents' => $postSignOnDoc->documents->map(function ($doc) {
                    return [
                        'id'        => $doc->id,
                        'name'      => $doc->document->option ?? 'Unnamed',
                        'file_path' => $doc->file_path,
                    ];
                }),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ], 500);
        }
    }

   public function storeDoc(Request $request)
    {
        $request->validate([
            'signon_id'   => 'required',
            'document_id' => 'required',
            'file_path'   => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx',
        ]);

        $path = $request->file('file_path')->store('public/signon_docs');

        $document = SignOnDocuments::create([
            'signon_id'   => $request->signon_id,
            'document_id' => $request->document_id,
            'file_path'   => $path,
        ]);

        return response()->json([
            'id'            => $document->id,
            'signon_id'     => $document->signon_id, // ✅ include signon_id
            'document_id'   => $document->document_id,
            'document_name' => strtoupper($document->document->option),
            'file_path'     => $document->file_path,
        ]);
    }
    
    public function deleteSignOnDoc($id)
    {
        $document = SignOnDocuments::find($id);

        if (!$document) {
            return response()->json(['success' => false, 'message' => 'Document not found'], 404);
        }

        $document->delete();

        return response()->json(['success' => true, 'message' => 'Document deleted successfully']);
    }
    
    public function getSignOffDocs(Request $request)
    {
        try {
            $signoffId = $request->input('signoff_id');

            $postSignOffDoc = PostSignOffDocs::with('documents.document')
                ->where('id', $signoffId)
                ->first();

            if (!$postSignOffDoc) {
                return response()->json([
                    'success'   => true,
                    'signoff_id' => $signoffId,
                    'documents' => [],
                    'message'   => 'No documents found for this sign-off ID.',
                ]);
            }

            return response()->json([
                'success'   => true,
                'signoff_id' => $postSignOffDoc->id,
                'documents' => $postSignOffDoc->documents->map(function ($doc) {
                    return [
                        'id'        => $doc->id,
                        'name'      => $doc->document->name ?? 'Unnamed',
                        'file_path' => $doc->file_path,
                    ];
                }),
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ], 500);
        }
    }

   public function storeSignOffDoc(Request $request)
    {
        $request->validate([
            'signoff_id'   => 'required',
            'document_id' => 'required',
            'file_path'   => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx',
        ]);

        $path = $request->file('file_path')->store('public/signoff_docs');

        $document = SignOffDocuments::create([
            'signoff_id'   => $request->signoff_id,
            'document_id' => $request->document_id,
            'file_path'   => $path,
        ]);

        return response()->json([
            'id'            => $document->id,
            'signoff_id'     => $document->signoff_id,
            'document_id'   => $document->document_id,
            'document_name' => strtoupper($document->document->name),
            'file_path'     => $document->file_path,
        ]);
    }
    
    public function deleteSignOffDoc($id)
    {
        $document = SignOffDocuments::find($id);

        if (!$document) {
            return response()->json(['success' => false, 'message' => 'Document not found'], 404);
        }

        $document->delete();

        return response()->json(['success' => true, 'message' => 'Document deleted successfully']);
    }
    
    
    public function deleteNokDocs(Request $request){
        $record = NokDocs::findorfail($request->get('id'));
        $record->delete();
        return redirect()->back()->with('success', 'NOK record deleted successfully.');
    }
    
    
    public function updateNokDocs(Request $request){
        $fields = $request->validate([
            'nok_docs.id.0' => 'required|exists:candidate,id',
            'nok_docs.name.0' => 'nullable|string|max:100',
            'nok_docs.relationship_id.0' => 'nullable|exists:nominee_relationship,id',
            'nok_docs.gender.0' => 'nullable|string|in:male,female,other',
            'nok_docs.nok.0' => 'nullable|string|in:yes,no',
            'nok_docs.beneficiary.0' => 'nullable|string|max:255',
            'nok_docs.emergency_contact.0' => 'nullable|string|max:255',
            'nok_docs.contact_number.0' => 'nullable|string|max:255',
            'nok_docs.dob.0' => 'nullable|date',
            'nok_docs.remark.0' => 'nullable|string|max:1500',
            'nok_docs.file.0' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);
        $records = $fields['nok_docs'];
        
        $nokDoc = NokDocs::findorfail($records['id'][0]);
        
        $nokDoc->name = $records['name'][0];
        $nokDoc->relationship_id = $records['relationship_id'][0];
        $nokDoc->gender = $records['gender'][0];
        $nokDoc->nok = $records['nok'][0];
        $nokDoc->beneficiary = $records['beneficiary'][0];
        $nokDoc->emergency_contact = $records['emergency_contact'][0];
        $nokDoc->contact_number = $records['contact_number'][0];
        $nokDoc->dob = is_string($records['dob'][0]) ? date('Y-m-d', strtotime($records['dob'][0])) :  $records['dob'][0];
        $nokDoc->remark = $records['remark'][0];
        $nokDoc->file_path = $request->hasFile('nok_docs.file.0') ? ($request->file('nok_docs.file.0')->store('nok_uploads', 'public')) : '';
        $nokDoc->save();
        return redirect()->back()->with('success', 'NOK information updated successfully.');
        
    }
    
    public function updateFlagStateDocs(Request $request){
        $fields = $request->validate([
            'id' => 'required|exists:candidate,id',
            'flag_state_crew_documents.flag_doc_country.0' => 'nullable|string|max:100',
            'flag_state_crew_documents.flag_doc_name.0' => 'nullable|string',
            'flag_state_crew_documents.flag_doc_grade.0' => 'nullable|string',
            'flag_state_crew_documents.issue_date.0' => 'nullable|date',
            'flag_state_crew_documents.expiry_date.0' => 'nullable|date',
        ]);
        $records = $fields['flag_state_crew_documents'];
        
        $flagStateCrewDoc = FlagStateCrewDocument::findorfail($fields['id']);
        
        $flagStateCrewDoc->flag_doc_country = $records['flag_doc_country'][0];
        $flagStateCrewDoc->flag_doc_name = $records['flag_doc_name'][0];
        $flagStateCrewDoc->flag_doc_grade = $records['flag_doc_grade'][0];
        $flagStateCrewDoc->issue_date = is_string($records['issue_date'][0]) ? date('Y-m-d', strtotime($records['issue_date'][0])) :  $records['issue_date'][0];
        $flagStateCrewDoc->expiry_date = is_string($records['expiry_date'][0]) ? date('Y-m-d', strtotime($records['expiry_date'][0])) :  $records['expiry_date'][0];
        $flagStateCrewDoc->save();
        return redirect()->back()->with('success', 'Flag state crew Document updated successfully.');
    }
    
    public function updatePrejoiningTravelDocs(Request $request){
        $fields = $request->validate([
            'candidate_id' => 'required|exists:candidate,id',
            'id' => 'required|exists:App\Models\PrejoiningTravelDocs,id',
            'prejoining_travel_docs.document_id.0' => 'required|exists:App\Models\TravelDocumentType,id',
            'prejoining_travel_docs.country_name.0' => 'required|exists:Countries,id',
            'prejoining_travel_docs.issue_date.0' => 'nullable|date_format:m/d/Y',
            'prejoining_travel_docs.expiry_date.0' => 'nullable|date_format:m/d/Y',
            'prejoining_travel_documents.file.0' => 'nullable|mimes:pdf,xlx,csv,docs,jpg,jpeg,png',
        ]);
        
        $data = $fields['prejoining_travel_docs'];
        $prejoiningTravelDoc = PrejoiningTravelDocs::findorfail($fields['id']);
        // dd(prejoiningTravelDocs);
        $prejoiningTravelDoc->document_id = $data['document_id'][0];
        $country = Countries::where('id', $data['country_name'][0])->first();
        $prejoiningTravelDoc->country_id = $country->id;
        $prejoiningTravelDoc->issue_date = is_string($data['issue_date'][0]) ? date('Y-m-d', strtotime($data['issue_date'][0])) :  $data['issue_date'][0];
        $prejoiningTravelDoc->expiry_date = is_string($data['expiry_date'][0]) ? date('Y-m-d', strtotime($data['expiry_date'][0])) :  $data['expiry_date'][0];        
        if($request->hasFile('prejoining_travel_docs.file.0')){
            $filePath = $request->file('prejoining_travel_docs.file.0')->store('public/' . $fields['candidate_id']);
            $prejoiningTravelDoc->file_path = $filePath;
        }
        $prejoiningTravelDoc->save();
        
        $request->session()->flash('success', 'Pre-joining Travel Document updated successfully.');
        
    }
    
    public function updateVisaDocs(Request $request){
        $fields = $request->validate([
            'id' => 'required|exists:App\Models\SeafarersDocs,id',
            'visa_docs.certificate_number.0' => 'nullable|string|max:255',
            'visa_docs.visa_category.0' => 'nullable|string|max:255',
            'visa_docs.visa_entry_type.0' => 'nullable|string',
            'visa_docs.destination_arrival_date.0' => 'nullable|date_format:m/d/Y',
            'visa_docs.border_number.0' => 'nullable|string|max:255',
            'visa_docs.remark.0' => 'nullable|string|max:500',
            'visa_docs.visa_country.0' => 'nullable|exists:App\Models\Countries,id',
            'visa_docs.visa_issue_country.0' => 'nullable|exists:App\Models\Countries,id',
            'visa_docs.place_of_issue.0' => 'nullable|string|max:500',
            'visa_docs.issue_date.0' => 'nullable|date_format:m/d/Y',
            'visa_docs.expiry_date.0' => 'nullable|date_format:m/d/Y',
            'visa_docs.file.0' => 'nullable|mimes:pdf,xlx,csv,docs,jpg,jpeg,png',
        ]);
        
        $data = $fields['visa_docs'];
        $visaDoc = SeafarersDocs::findorfail($fields['id']);
        
        $visaDoc->certificate_number = $data['certificate_number'][0];
        $visaDoc->place_of_issue = $data['place_of_issue'][0] ?? null;
        $visaDoc->visa_country = $data['visa_country'][0] ?? null;
        $visaDoc->visa_category = $data['visa_category'][0] ?? null;
        $visaDoc->visa_entry_type = $data['visa_entry_type'][0] ?? null;
        $visaDoc->visa_issue_country = $data['visa_issue_country'][0] ?? null;
        $visaDoc->border_number = $data['border_number'][0] ?? null;
        $visaDoc->remark = $data['remark'][0] ?? null;
        $visaDoc->visa_arrive_date = is_string($data['destination_arrival_date'][0]) ? date('Y-m-d', strtotime($data['destination_arrival_date'][0])) :  $data['destination_arrival_date'][0];
        $visaDoc->issue_date = is_string($data['issue_date'][0]) ? date('Y-m-d', strtotime($data['issue_date'][0])) :  $data['issue_date'][0];
        $visaDoc->expiry_date = is_string($data['expiry_date'][0]) ? date('Y-m-d', strtotime($data['expiry_date'][0])) :  $data['expiry_date'][0];        
        if($request->hasFile('visa_docs.file.0')){
            $filePath = $request->file('visa_docs.file.0')->store('public/' . $fields['id']);
            $visaDoc->file_path = $filePath;
        }
        $visaDoc->save();
        $request->session()->flash('success', 'Visa Doc Updated successfully.');
    }

    public function updateMedicalDocs(Request $request){
        $doc = PrejoiningMedicalDocs::findorfail($request->input('pre_joining_medical.id.0'));
        $doc->country_id = $request->input('pre_joining_medical.country_id.0');
        $doc->medical_id = $request->input('pre_joining_medical.medical_id.0');
        $doc->certificate_number = $request->input('pre_joining_medical.certificate_number.0');
        $doc->issue_date = $request->input('pre_joining_medical.issue_date.0');
        $doc->expiry_date = $request->input('pre_joining_medical.expiry_date.0');
        
        if ($request->hasFile('pre_joining_medical.file.0')) {

            $filePath = $request->file('pre_joining_medical.file.0')->store('public/prejoining_medicals');
            $doc->file_path = $filePath;
        }
        
        $doc->save();

        $request->session()->flash('success', 'Pre-joining Medicals Document updated successfully.');
    }
    
    public function export(Request $request)
    {
        $dateArray = [
            'from_date' => $request->get('from_date'),
            'to_date' => $request->get('to_date'),
        ];

        $export = new CadidateExport();
        return $export->exportCSV($dateArray); // RETURN the stream response
    }
    
    public function crewApplicationFormExport($candiate_id){
        $groupedCertificates = [
                'STCW 2010' => [
                    'FPFF' => 'FIRE PREVENTION FIRE FIGHTING (BASIC STCW)',
                    'EFA' => 'ELEMENTRY FIRST AID (BASIC STCW)',
                    'PSSR' => 'PERSONAL SAFETY AND SOCIAL RESPONSIBILITIES (BASIC STCW)',
                    'PST' => 'PERSONAL SURVIVAL TECHNIQUE (BASIC STCW)',
                    'STSDSD' => 'SECURITY TRAINING FOR SEAFARERS WITH DESIGNATED SECURITIES DUTIES',
                    'AFF' => 'ADVANCED FIRE FIGHTING',
                    'PSCRB' => 'PROFICIENCY SURVIVAL CRAFT AND RESCUE BOATS',
                    'MFA' => 'MEDICAL FIRST AID',
                    'MEDICAL CARE' => 'MEDICAL CARE (for Master)',
                    'SSO (Ship Security Officer)' => 'SHIP SECURITY OFFICER',
                    'ECDIS' => 'ECDIS (Generic)',
                    'REFRESH' => 'REFRESHER AND UPDATING TRAINING (FOR OFFICERS)',
                    'BTM' => 'BRIDGE TEAM MANAGEMENT',
                    'BRM' => 'BRIDGE RESOURCE MANAGEMENT',
                    'LCHS' => 'LIQUID CARGO HANDLING SIMULATOR - OIL',
                    'ARPA' => 'ARPA',
                    'RANSCO' => 'RANSCO (RADAR, ARPA & NAVIGATION SIMULATOR COURSE)',
                    'ERS' => 'ENGINE ROOM SIMULATOR',
                    'BST' => 'BST',
                    'Crowd Management' => 'Crowd Management',
                    'Crisis Management & Human Behavior' => 'Crisis Management & Human Behavior',
                    'RADAR' => 'RADAR'
                ],
                'Tanker Courses' => [
                    'OIL TANKER BASIC' => 'OTFC (Basic Oil Tanker)',
                    'CHEMICAL TANKER BASIC' => 'CTFC (Basic Chemical Tanker)',
                    'GTFC' => 'GTFC (Basic Gas Tanker)',
                    'OIL TANKER ADVANCE LEVEL' => 'ADVANCE TRAINING FOR OIL TANKER OPERATIONS',
                    'CHEMICAL TANKER ADVANCE LEVEL' => 'ADVANCE TRAINING FOR CHEMICAL TANKER OPERATIONS',
                    'ATGT' => 'ADVANCE TRAINING FOR GAS TANKER OPERATIONS',
                ],
                'Value Added Courses - Ratings' => [
                    'Marlin (English Test)' => 'MARLIN / Maritime English Test',
                    'PUMP' => 'PUMPMAN COURSE',
                    'FITTER' => 'ITI FITTER Course',
                    'WELDING' => '6G WELDING CERTIFICATE BY CLASS (LLOYD/DNV or Any Other)',
                ],
                'Dangerous Cargo Endorsement - DCE' => [
                    'DCE-OIL' => 'OIL',
                    'DCE-CHEMICAL' => 'CHEMICAL',
                    'DCE-GAS' => 'GAS',
                ],
                'Value Added Courses - Recommended By Company' => [
                    'CYBER' => 'CYBER SECURITY TRAINING',
                    'GDPR' => 'GENERAL DATA PROTECTION REGULATION (GDPR)',
                    'HAZMAT' => 'HAZMAT (DRY VESSELS)',
                    'MARPOL' => 'MARPOL',
                    'MAGELLAN' => 'MAGELLAN SAFETY ORIENTATION COURSE',
                    'EMAIL' => 'EMAIL WRITING GUIDELINES',
                    'MLC2006' => 'MLC 2006 - THE WORK AND REST HOURS',
                    'MEDIA' => 'THE MEDIA, SOCIAL MEDIA AND YOU',
                ],
                'National Identification Document' => [
                    'AADHAR Card' => 'AADHAR CARD',
                    'PAN Card' => 'PAN CARD',
                    'SID' => 'SEAFARERS IDENTITY DOCUMENT (SID)',
                ],
            ];

        $candidate = Candidate::with('nationality','city', 'state', 'availabilityStatus')->findOrFail($candiate_id);
        $seaferadocs = SeafarersDocs::with('country', 'documentType')
            ->where('candidate_id', $candiate_id)->get();
        $vesselTypes = VesselType::get()->pluck('name', 'id')->toArray();
        $ranks = Ranks::get()->pluck('name', 'id')->toArray();
        
        $noks = NokDocs::with('nomineeRelationship')->where('candidate_id', $candiate_id)->get();

        $passport = $seaferadocs->firstWhere('documentType.name', 'Passport');
        $seamanBook = $seaferadocs->firstWhere('documentType.name', 'Seaman Book');
        $visa = $seaferadocs->firstWhere('documentType.name', 'VISA Copy');
        $licenceCoc = Licence::where('candidate_id', $candiate_id)->first();
        $recordOfSeaServieces = RecordOfSeaServiece::with('rankName', 'vesselType')->where('candidate_id', $candiate_id)->orderBy('sign_on_date', 'desc')->get();

        $medicalDocs = PrejoiningMedicalDocs::with('docsTypes', 'country')->where('candidate_id', $candiate_id)->get();
        $educations = Education::where('candidate_id', $candiate_id)->get();
        $photo = $seaferadocs->firstWhere('documentType.name', 'Photo');

        $dob = $candidate->date_of_birth;

        if ($dob) {
            $dobTimestamp = strtotime($dob);
            $age = date('Y') - date('Y', $dobTimestamp);

            if (date('md', $dobTimestamp) > date('md')) {
                $age--;
            }
        } else {
            $age = null;
        }
        
        $photoPath = null;
        if ($candidate->photo_upload) {
            $photoPath = public_path(str_replace('public/', 'storage/', $candidate->photo_upload));
        } elseif (!empty($photo?->file_path)) {
            $photoPath = public_path(str_replace('public/', 'storage/', $photo->file_path));
        }
        
        if ($photoPath && file_exists($photoPath)) {
            $extension = strtolower(pathinfo($photoPath, PATHINFO_EXTENSION));

            if ($extension === 'png') {
                $jpgPath = str_replace('.png', '.jpg', $photoPath);

                if (!file_exists($jpgPath)) {
                    $image = imagecreatefrompng($photoPath);
                    $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
                    $white = imagecolorallocate($bg, 255, 255, 255);
                    imagefill($bg, 0, 0, $white);
                    imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                    imagejpeg($bg, $jpgPath, 90);
                    imagedestroy($image);
                    imagedestroy($bg);
                }

                $photoPath = $jpgPath;
            }
        }
        
        // Render the HTML view
        $html = view('templates.crew_application_template', [
            'candidate' => $candidate,
            'recordOfSeaServieces' => $recordOfSeaServieces,
            'groupedCertificates' => $groupedCertificates,
            'seaferadocs' => $seaferadocs,
            'passport' => $passport,
            'seamanBook' => $seamanBook,
            'medicalDocs' => $medicalDocs,
            'educations' => $educations,
            'licenceCoc' => $licenceCoc,
            'photo' => $photo,
            'vesselTypes' => $vesselTypes,
            'ranks' => $ranks,
            'age' => $age,
            'visa' => $visa,
            'photoPath' => $photoPath,
            'noks' => $noks,
        ])->render();

        try {
            $mpdf = new Mpdf([
                'tempDir' => storage_path('app/mpdf-temp'),
            ]);

            $mpdf->WriteHTML($html);

            return response($mpdf->Output('crew_application.pdf', 'S'), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="crew_application.pdf"');

        } catch (\Mpdf\MpdfException $e) {
            return response()->json(['error' => 'PDF generation failed: ' . $e->getMessage()], 500);
        }
    }
    
    public function checkListCvExport($candidate_id)
    {
        $candidate = Candidate::with('nationality', 'rank')->findOrFail($candidate_id);
        
        $seaferadocs = SeafarersDocs::with('country', 'documentType')
            ->where('candidate_id', $candidate_id)->get();
        $passport = $seaferadocs->firstWhere('documentType.name', 'Passport');
        
        $gmdss = $seaferadocs->firstWhere('documentType.name', 'GMDSS Endorsement');
        
        $cdcDoc = $seaferadocs->firstWhere('documentType.name', 'Seaman Book');
        
        $rescueBoat = $seaferadocs->firstWhere('documentType.name', 'Fast Rescue Boat');
        
        $h2s = $seaferadocs->firstWhere('documentType.name', 'H2S CERTIFICATE');
        
        $bst = $seaferadocs->firstWhere('documentType.name', 'BST');
        
        $aff = $seaferadocs->firstWhere('documentType.name', 'AFF');
        
        $previous_letter = $seaferadocs->whereIn('documentType.name', ['ARAMCO LETTER', 'PREVIOUS EVALUATION LETTER (ARAMCO APPROVALLETTER)'])->toArray();
        
        $fourDocs = $seaferadocs->whereIn('type', ['PST','FPFF','EFA','PSSR'])->toArray();
        
        $Engin = $seaferadocs->whereIn('type', ['BRM','ENGINE ROOM SIMULATOR'])->toArray();
            
        $covid = PrejoiningMedicalDocs::with('docsTypes')->where('candidate_id', $candidate_id)
        ->whereHas('docsTypes', function ($q) {
            $q->where('name', 'Covid 19 Vaccination Certificate');
        })->first();
        
        $medFitness = PrejoiningMedicalDocs::with('docsTypes')->where('candidate_id', $candidate_id)
        ->whereHas('docsTypes', function ($q) {
            $q->whereIn('name', ['PRE JOINING MEDICAL - INDONESIAN', 'PRE JOINING MEDICAL - SRILANKAN']);
        })->get()->toArray();
        
        $licences = Licence::with('country', 'user')->where('candidate_id', $candidate_id)->get();
        
        $coc = $licences->firstWhere('type', 'certificate_of_competency');

        $coe = $licences->firstWhere('type', 'certificate_of_endorsement');
        
        $coeq = $licences->firstWhere('type', 'certificate_of_equivalency');
        
        
        $documentVerification = DocumentVerification::with('document')->where('candidate_id', $candidate_id)->get();
        
        $cocGmdss = $documentVerification->whereIn('document.name', ['GMDSS VERIFICATION', 'COC VERIFICATION'])->toArray();
        
        $signOn = PostSignOnDoc::with(['country', 'user'])->where('candidate_id', $candidate_id)->latest()->first();
        $vesselTypes = VesselType::whereIn('id', explode(",", $candidate->vessel_type_id))->pluck('name')->toArray();

        // Render the HTML view first
        $html = view('templates.check_list_cv_package', [
            'candidate' => $candidate,
            'licences' => $licences,
            'signOn' => $signOn,
            'vesselTypes' => $vesselTypes,
            'covid' => $covid,
            'passport' => $passport,
            'previous_letter' => $previous_letter,
            'coc' => $coc,
            'coe' => $coe,
            'gmdss' => $gmdss,
            'cocGmdss' => $cocGmdss,
            'coeq' => $coeq,
            'cdcDoc' => $cdcDoc,
            'medFitness' => $medFitness,
            'h2s' => $h2s,
            'rescueBoat' => $rescueBoat,
            'bst' => $bst,
            'fourDocs' => $fourDocs,
            'aff' => $aff,
            'Engin' => $Engin,
        ])->render();

        try {
            $mpdf = new Mpdf([
                'tempDir' => storage_path('app/mpdf-temp'),
            ]);

            $mpdf->WriteHTML($html);

            // Direct download
            return $mpdf->Output('crew_checklist.pdf', 'D'); // 'D' forces download

        } catch (\Mpdf\MpdfException $e) {
            return response()->json(['error' => 'PDF generation failed: ' . $e->getMessage()], 500);
        }
    }
}
