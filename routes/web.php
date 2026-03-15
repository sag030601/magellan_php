<?php

use App\Http\Controllers\AramcoExcelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilityStatusController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CandidateReportController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CreateGlobalLookupsController;
use App\Http\Controllers\CreateOwnerController;
use App\Http\Controllers\CreateVesselController;
use App\Http\Controllers\DocumentReportController;
use App\Http\Controllers\GlobalLookupController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PreMedicalDocumentTypeController;
use App\Http\Controllers\SeafarersDocumentTypeController;
use App\Http\Controllers\SignoffDocumentTypeController;
use App\Http\Controllers\TravelDocumentTypeController;
use App\Http\Controllers\VesselController;
use App\Models\Candidate;
use App\Models\PostSignOnDoc;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Routing\Router;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [AuthController::class, 'home']);

Route::get('login', [AuthController::class, 'viewLogin'])->name('login');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('forgot-password', [AuthController::class, 'forgetPassword'])->name('forgetPasswordPage');
Route::post('forgot-password', [AuthController::class, 'sendOtp'])->name('forgetPassword');
Route::post('verify-otp', [AuthController::class, 'verifyOtp'])->name('verify-otp');
Route::post('update-password', [UserController::class, 'updatePassword'])->name('updatePassword');

Route::get('/candidates', [CandidateController::class, 'candidates'])->middleware('auth');
Route::get('addCandidate', [CandidateController::class, 'addCandidateForm'])->middleware('auth');
Route::get('editCandidate/{id}', [CandidateController::class, 'editCandidateForm'])->middleware('auth');
Route::get('deleteCandidate/{id}', [CandidateController::class, 'deleteCandidate'])->middleware('auth');


Route::get('manage-users', [UserController::class, 'listUsers'])->middleware('admin')->name('user.index');
Route::get('user/create', [UserController::class, 'create'])->middleware('admin')->name('user.create');
Route::post('user/create', [UserController::class, 'store'])->middleware('admin')->name('user.store');
// Route::get('user/{id}/edit', [UserController::class, 'edit'])->middleware('admin')->name('user.edit');
Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('user/{id}/edit', [UserController::class, 'update'])->middleware('admin')->name('user.update');
Route::delete('user/{id}/edit', [UserController::class, 'destroy'])->middleware('admin')->name('user.delete');


//Ajax Request
Route::post('ajax/login', [AuthController::class, 'login']);
Route::prefix('ajax')->middleware('auth')->group(function () {
    Route::get('city', [LocationController::class, 'getCity']);
    Route::post('addCandidate', [CandidateController::class, 'addCandidate'])->name('candidate.add');
    Route::post('editCandidate', [CandidateController::class, 'editCandidate'])->name('candidate.edit');
    Route::post('/candidate/address/save', [CandidateController::class, 'saveAddress'])->name('candidate.saveAddress');
    Route::post('/candidate/nok/save', [CandidateController::class, 'saveNok'])->name('candidate.saveNok');
    Route::post('/nokDocs', [CandidateController::class, 'nokDocs'])->name('candidate.nokDocs');
    Route::post('/updateNokDocs', [CandidateController::class, 'updateNokDocs']);
    Route::post('/deleteNokDocs', [CandidateController::class, 'deleteNokDocs']);
    Route::post('/candidate/additional/save', [CandidateController::class, 'saveAdditionalInfo'])->name('candidate.saveAdditionalInfo');
    Route::post('addSeafarersDocs', [CandidateController::class, 'addSeafarersDocs']);
    Route::post('addDceDoc', [CandidateController::class, 'addDceDoc']);
    Route::post('addValueAdded', [CandidateController::class, 'addValueAdded']);
    Route::post('addDocuments', [CandidateController::class, 'addDocuments'])->name('candidate.saveDocuments');
    Route::post('addVisa', [CandidateController::class, 'addVisa'])->name('candidate.saveVisa');
    Route::post('addEducation', [CandidateController::class, 'addEducation'])->name('candidate.saveEducation');
    Route::post('addLicence', [CandidateController::class, 'addLicence'])->name('candidate.saveLicence');
    Route::post('addRemark', [CandidateController::class, 'addRemark']);
    Route::post('addDocumentVerification', [CandidateController::class, 'addDocumentVerification']);
    Route::post('prejoiningMedicals', [CandidateController::class, 'prejoiningMedicals']);
    Route::post('flagStateCrewDocuments', [CandidateController::class, 'flagStateCrewDocuments']);
    Route::post('updateFlagStateDocs', [CandidateController::class, 'updateFlagStateDocs']);
    Route::post('prejoiningTravelDocs', [CandidateController::class, 'prejoiningTravelDocs']);
    Route::post('postSignOffDocs', [CandidateController::class, 'postSignOffDocs']);
    Route::post('postSignOnDocs', [CandidateController::class, 'postSignOnDocs']);
    Route::post('recordOfSeaServices', [CandidateController::class, 'recordOfSeaServices']);
    Route::post('deletePrejoiningTravelDocuments', [CandidateController::class, 'deletePrejoiningTravelDocuments']);
    Route::post('deletePrejoiningMedical', [CandidateController::class, 'deletePrejoiningMedical']);
    Route::post('deleteflagStateCrewDocuments', [CandidateController::class, 'deleteflagStateCrewDocuments']);
    Route::post('deleteSeafarersDocument', [CandidateController::class, 'deleteSeafarersDocument']);
    Route::post('deleteDceDocument', [CandidateController::class, 'deleteDceDocument']);
    Route::post('deleteValueAddedDocument', [CandidateController::class, 'deleteValueAddedDocument']);
    Route::post('deleteDocumentVerification', [CandidateController::class, 'deleteDocumentVerification']);
    Route::post('deletePostsignoffDocument', [CandidateController::class, 'deletePostsignoffDocument']);
    Route::post('deletePostsignonDocument', [CandidateController::class, 'deletePostsignonDocument']);
    Route::post('deleterecordOfSeaServices', [CandidateController::class, 'deleterecordOfSeaServices']);
    Route::post('deleteRemark', [CandidateController::class, 'deleteRemark']);
    Route::post('deletelicence', [CandidateController::class, 'deleteLicence']);
    Route::post('deleteEducation', [CandidateController::class, 'deleteEducation']);
    Route::post('updateRecordOfSeaService', [CandidateController::class, 'updaterecordOfSeaServices']);
    Route::post('updateSignOffDocuments', [CandidateController::class, 'updatePostSignOffDocs']);
    Route::post('updateSeafarersDocs', [CandidateController::class, 'updateSeafarersDocs']);
    Route::post('updateDceDocs', [CandidateController::class, 'updateDceDocs']);
    Route::post('updateValueAddedDocs', [CandidateController::class, 'updateValueAddedDocs']);
    Route::post('updateDocumentVerification', [CandidateController::class, 'updateDocumentVerification']);
    Route::post('updateSignOnDocuments', [CandidateController::class, 'updatePostSignOnDocs']);
    Route::post('updateMedicalDocs', [CandidateController::class, 'updateMedicalDocs']);
    Route::post('updatePrejoiningTravelDocs', [CandidateController::class, 'updatePrejoiningTravelDocs']);
    Route::post('updateVisaDocs', [CandidateController::class, 'updateVisaDocs']);
    Route::post('updatePassportDocs', [CandidateController::class, 'updatePassportDocs']);
    Route::post('updateCdcDocs', [CandidateController::class, 'updateCdcDocs']);
    Route::post('updateLicenceDocs', [CandidateController::class, 'updateLicenceDocs']);
    Route::post('updateEduDocs', [CandidateController::class, 'updateEduDocs']);
    Route::post('/candidate/update-licence/{id}', [CandidateController::class, 'updateLicence'])->name('candidate.updateLicence');
    Route::get('getPostSignOnDocs', [CandidateController::class, 'getDocs']);
    Route::post('addPostSignOnDoc', [CandidateController::class, 'storeDoc']);
    Route::delete('/documents/{id}', [CandidateController::class, 'deleteSignOnDoc'])->name('documents.destroy');
    Route::get('getPostSignOffDocs', [CandidateController::class, 'getSignOffDocs']);
    Route::post('addPostSignOffDoc', [CandidateController::class, 'storeSignOffDoc']);
    Route::post('updateMedicalDocs', [CandidateController::class, 'updateMedicalDocs']);
    Route::post('planing', [CandidateController::class, 'Planing']);
    Route::post('deletePlaning', [CandidateController::class, 'deletePlaning']);
    Route::post('updatePlaning', [CandidateController::class, 'updatePlaning']);
    Route::delete('/SignOffDocumentDelete/{id}', [CandidateController::class, 'deleteSignOffDoc'])->name('SignOffDocumentDelete.destroy');
});

Route::get('state', [StateController::class, 'index'])->name('state.index');
Route::get('state/create', [StateController::class, 'create'])->name('state.create');
Route::post('state', [StateController::class, 'store'])->name('state.store');
Route::put('state/{id}/edit', [StateController::class, 'update'])->name('state.update');
Route::get('state/{id}/edit', [StateController::class, 'edit'])->name('state.edit');
Route::delete('state/{id}', [StateController::class, 'destroy'])->name('state.delete');

Route::get('city', [CityController::class, 'index'])->name('city.index');
Route::get('city/create', [CityController::class, 'create'])->name('city.create');
Route::post('city', [CityController::class, 'store'])->name('city.store');
Route::put('city/{id}/edit', [CityController::class, 'update'])->name('city.update');
Route::get('city/{id}/edit', [CityController::class, 'edit'])->name('city.edit');
Route::delete('city/{id}', [CityController::class, 'destroy'])->name('city.delete');

Route::get('availability-status', [AvailabilityStatusController::class, 'index'])->name('availability_status.index');
Route::get('availability-status/create', [AvailabilityStatusController::class, 'create'])->name('availability_status.create');
Route::post('availability-status', [AvailabilityStatusController::class, 'store'])->name('availability_status.store');
Route::put('availability-status/{id}/edit', [AvailabilityStatusController::class, 'update'])->name('availability_status.update');
Route::get('availability-status/{id}/edit', [AvailabilityStatusController::class, 'edit'])->name('availability_status.edit');
Route::delete('availability-status/{id}', [AvailabilityStatusController::class, 'destroy'])->name('availability_status.delete');

Route::get('global_lookups/index', [GlobalLookupController::class, 'index'])->name('global_lookups.index');
Route::get('create_global_lookups/create', [CreateGlobalLookupsController::class, 'index'])->name('create_global_lookups.create');
Route::get('global_lookups/{id}/edit', [CreateGlobalLookupsController::class, 'edit'])->name('global_lookups.edit');
Route::post('global_lookups/save/{id?}', [CreateGlobalLookupsController::class, 'save'])->name('global_lookups.save');

Route::get('seafarers-document-type', [SeafarersDocumentTypeController::class, 'index'])->name('seafarers_document_type.index');
Route::get('seafarers-document-type/create', [SeafarersDocumentTypeController::class, 'create'])->name('seafarers_document_type.create');
Route::post('seafarers-document-type', [SeafarersDocumentTypeController::class, 'store'])->name('seafarers_document_type.store');
Route::put('seafarers-document-type/{id}/edit', [SeafarersDocumentTypeController::class, 'update'])->name('seafarers_document_type.update');
Route::get('seafarers-document-type/{id}/edit', [SeafarersDocumentTypeController::class, 'edit'])->name('seafarers_document_type.edit');
Route::delete('seafarers-document-type/{id}', [SeafarersDocumentTypeController::class, 'destroy'])->name('seafarers_document_type.delete');

Route::get('pre-medical-document-type', [PreMedicalDocumentTypeController::class, 'index'])->name('pre_medical_document_type.index');
Route::get('pre-medical-document-type/create', [PreMedicalDocumentTypeController::class, 'create'])->name('pre_medical_document_type.create');
Route::post('pre-medical-document-type', [PreMedicalDocumentTypeController::class, 'store'])->name('pre_medical_document_type.store');
Route::put('pre-medical-document-type/{id}/edit', [PreMedicalDocumentTypeController::class, 'update'])->name('pre_medical_document_type.update');
Route::get('pre-medical-document-type/{id}/edit', [PreMedicalDocumentTypeController::class, 'edit'])->name('pre_medical_document_type.edit');
Route::delete('pre-medical-document-type/{id}', [PreMedicalDocumentTypeController::class, 'destroy'])->name('pre_medical_document_type.delete');

Route::get('travel-document-type', [TravelDocumentTypeController::class, 'index'])->name('travel_document_type.index');
Route::get('travel-document-type/create', [TravelDocumentTypeController::class, 'create'])->name('travel_document_type.create');
Route::post('travel-document-type', [TravelDocumentTypeController::class, 'store'])->name('travel_document_type.store');
Route::put('travel-document-type/{id}/edit', [TravelDocumentTypeController::class, 'update'])->name('travel_document_type.update');
Route::get('travel-document-type/{id}/edit', [TravelDocumentTypeController::class, 'edit'])->name('travel_document_type.edit');
Route::delete('travel-document-type/{id}', [TravelDocumentTypeController::class, 'destroy'])->name('travel_document_type.delete');

Route::get('signoff-document-type', [SignoffDocumentTypeController::class, 'index'])->name('signoff_document_type.index');
Route::get('signoff-document-type/create', [SignoffDocumentTypeController::class, 'create'])->name('signoff_document_type.create');
Route::post('signoff-document-type', [SignoffDocumentTypeController::class, 'store'])->name('signoff_document_type.store');
Route::put('signoff-document-type/{id}/edit', [SignoffDocumentTypeController::class, 'update'])->name('signoff_document_type.update');
Route::get('signoff-document-type/{id}/edit', [SignoffDocumentTypeController::class, 'edit'])->name('signoff_document_type.edit');
Route::delete('signoff-document-type/{id}', [SignoffDocumentTypeController::class, 'destroy'])->name('signoff_document_type.delete');

//export candidate
Route::post('/export-reports', [CandidateController::class, 'export'])->name('export.reports');
Route::get('/crew-application/{id?}', [CandidateController::class, 'crewApplicationFormExport'])->name('export.crewApplication');
Route::get('/check-list-Cv/{id?}', [CandidateController::class, 'checkListCvExport'])->name('export.checkListCsv');
Route::get('/exportAramco/{id?}', [AramcoExcelController::class, 'exportAramcoXlsx'])->name('export.exportAramco');

//Owner routes
Route::get('/owner/form', [CreateOwnerController::class, 'index'])->name('owner.form')->middleware('auth');
Route::post('/owner/save/{id?}', [CreateOwnerController::class, 'save'])->name('owner.save')->middleware('auth');
Route::get('/owner/edit/{id}', [CreateOwnerController::class, 'edit'])->name('owner.edit')->middleware('auth');
Route::get('/owner/delete/{id}', [OwnerController::class, 'delete'])->name('owner.delete')->middleware('auth');
Route::get('/owner', [OwnerController::class, 'index'])->name('owner')->middleware('auth');

// City and State
Route::get('/get-states/{countryId}', [CandidateController::class, 'getStates']);
Route::get('/get-cities/{stateId}', [CandidateController::class, 'getCities']);

// Candidate Report
Route::get('/report', [CandidateReportController::class, 'index'])->name('report')->middleware('auth');
Route::get('/filter', [CandidateReportController::class, 'filter'])->name('filter')->middleware('auth');
Route::get('/export/pdf/{reportType}', [CandidateReportController::class, 'exportPdf'])->name('export.pdf');
// Route::get('/export/csv/{reportType}', [CandidateReportController::class, 'exportCsv'])->name('export.csv');

//document Report
Route::get('/document-report', [DocumentReportController::class, 'index'])->name('ducment-report')->middleware('auth');
Route::get('/document-filter', [DocumentReportController::class, 'filter'])->name('document-filter')->middleware('auth');
Route::post('/document-report/export-pdf', [DocumentReportController::class, 'exportPdf'])->name('document.export.pdf');


//Vessel routes
Route::get('/vessel/form', [CreateVesselController::class, 'index'])->name('vessel.form')->middleware('auth');
Route::post('/vessel/save/{id?}', [CreateVesselController::class, 'save'])->name('vessel.save')->middleware('auth');
Route::get('/vessel/edit/{id?}', [CreateVesselController::class, 'edit'])->name('vessel.edit')->middleware('auth');
Route::get('/vessel/delete/{id?}', [VesselController::class, 'delete'])->name('vessel.delete')->middleware('auth');
Route::get('/vessel', [VesselController::class, 'index'])->name('vessel')->middleware('auth');





// Route::get('/test-expiry', function () {

//     $candidate = Candidate::with([
//         'documents',
//         'medicals',
//         'flagStateDocs',
//         'travelDocs',
//         'nokDocs'
//     ])->first();

//     if (!$candidate) {
//         return response()->json([
//             'error' => 'No candidate found'
//         ]);
//     }

//     $data = [];

//     // Passport
//     // $data[] = [
//     //     'doc_type' => 'Passport',
//     //     'expiry' => $candidate->passport_expiry_date,
//     //     'status' => $candidate->passportStatus(),
//     // ];

//     // // CDC
//     // $data[] = [
//     //     'doc_type' => 'CDC',
//     //     'expiry' => $candidate->cdc_expiry_date,
//     //     'status' => $candidate->cdcStatus(),
//     // ];

//     // // All other docs
//     // foreach ($candidate->allExpiryDocuments() as $doc) {
//     //     $data[] = [
//     //         'doc_type' => class_basename($doc),
//     //         'expiry' => $doc->expiry_date,
//     //         'status' => $doc->expiryStatus(),
//     //         'days_left' => $doc->daysLeft(),
//     //     ];
//     // }

//     return response()->json($data);
// });











// Route::get('/test-expired', function () {

//     $candidate = Candidate::with([
//         'documents',
//         'medicals',
//         'flagStateDocs',
//         'travelDocs',
//         'nokDocs'
//     ])->first();

//     if (!$candidate) {
//         return 'No candidate found';
//     }

//     // return response()->json(
//     //     $candidate->expiredDocuments()->map(function ($doc) {
//     //         return [
//     //             'type'      => class_basename($doc),
//     //             'expiry'    => $doc->expiry_date,
//     //             'days_left' => $doc->daysLeft(),
//     //             'status'    => $doc->expiryStatus(),
//     //         ];
//     //     })
//     // );

//     return response()->json(
//         $candidate->allExpiryDocuments()->map(function ($doc) {
//             return [
//                 'type'   => class_basename($doc),
//                 'expiry' => $doc->expiry_date,
//             ];
//         })
//     );
// });



Route::get('/test-expired-query', function () {

    // All expired documents
    $expiredDocs = Candidate::allExpiredDocuments();

    // All candidates with passport/CDC status
    $passportCdcStatuses = Candidate::allCandidatesPassportCdcStatus();

    $results = collect();

    // 1️⃣ Add all expired documents
    foreach ($expiredDocs as $doc) {
        $candidateId = $doc->candidate_id;
        $status = $passportCdcStatuses->firstWhere('candidate_id', $candidateId);

        $results->push([
            'candidate_id'    => $candidateId,
            'email_id'        => $doc->candidate?->email_id,
            'passport_status' => $status['passport_status'] ?? null,
            'cdc_status'      => $status['cdc_status'] ?? null,
            'document_model'  => class_basename($doc),
            'document_type'   => $doc->type ?? null,
            'expiry_date'     => $doc->expiry_date,
            'days_left'       => $doc->daysLeft(),
            'document_status' => $doc->expiryStatus(),
        ]);
    }

    // 2️⃣ Add candidates whose passport or CDC is expired but have no expired documents
    foreach ($passportCdcStatuses as $status) {
        if (($status['passport_status'] === 'expired' || $status['cdc_status'] === 'expired')
            && !$results->contains('candidate_id', $status['candidate_id'])
        ) {
            $results->push([
                'candidate_id'    => $status['candidate_id'],
                'email_id'        => $status['candidate_email'],
                'passport_status' => $status['passport_status'],
                'cdc_status'      => $status['cdc_status'],
                'document_model'  => null,
                'document_type'   => null,
                'expiry_date'     => null,
                'days_left'       => null,
                'document_status' => null,
            ]);
        }
    }

    return response()->json($results);
});
