<?php

namespace App\Http\Controllers;

use App\Models\AvailabilityStatus;
use App\Models\Countries;
use App\Models\DceDoc;
use App\Models\DocumentType;
use App\Models\Licence;
use App\Models\Ranks;
use App\Models\SeafarersDocs;
use App\Models\ValueAddedCourse;
use App\Models\Vessel;
use App\Models\VesselType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Mpdf\Mpdf;

class DocumentReportController extends Controller
{
    public function index()
    {
        $documentCategory = [
            'Passport',
            'CDC',
            'Licence',
            'STCW',
            'Visa',
            'DCE',
            'Value Added Course',
            'Other',
        ];
        $documentType = DocumentType::get();
        $status = AvailabilityStatus::get()->toArray();
        $ranks = Ranks::orderBy('name', 'asc')->get();
        $vesselTypes = VesselType::orderBy('name', 'asc')->get();
        $countries = Countries::orderBy('name', 'asc')->get();
        $vesselNames = Vessel::orderBy('id')->whereNotNull('ship_name')->get()->pluck('ship_name');

        return view('document_report/document_report', [
            'ranks' => $ranks,
            'vesselTypes' => $vesselTypes,
            'countries' => $countries,
            'documentCategory' => $documentCategory,
            'status' => $status,
            'documentType' => $documentType,
            'vesselNames' => $vesselNames
        ]);
    }

    public function filter(Request $request)
    {
        // Default model
        $documents = SeafarersDocs::with(['candidate', 'country', 'documentType']);

        if ($request->document_category === "Passport") {
            $documents->whereHas('documentType', fn($q) => $q->where('name', 'Passport'));

        } elseif ($request->document_category == "CDC") {
            $documents->whereHas('documentType', fn($q) => $q->where('name', 'Seaman Book'));

        } elseif ($request->document_category == "Visa") {
            if($request->document_name){
                $documents->where('visa_entry_type', strtolower(str_replace(' ','_',$request->document_name)))->whereHas('documentType', fn($q) => $q->where('name', 'VISA Copy'));
            } else {
                $documents->whereHas('documentType', fn($q) => $q->where('name', 'VISA Copy'));
            }

        } elseif ($request->document_category == "STCW") {
            $documents->whereHas('documentType', function ($q) use ($request) {
                if ($request->document_name) {
                    $q->where('name', $request->document_name);
                } else {
                    $q->whereNotIn('name', ['Passport', 'Seaman Book', 'VISA Copy', 'PAN Card', 'AADHAR Card', 'SID']);
                }
            });

        } elseif ($request->document_category == "Other") {
            $documents->whereHas('documentType', function ($q) use ($request) {
                if ($request->document_name) {
                    $q->where('name', $request->document_name);
                } else {
                    $q->whereIn('name', ['PAN Card', 'AADHAR Card', 'SID']);
                }
            });

        } elseif ($request->document_category == "Licence") {
            // No documentType relation for Licence
            if($request->document_name){
                $documents = Licence::with(['candidate', 'country'])->where('type',strtolower(str_replace(' ','_',$request->document_name)));
            } else {
                $documents = Licence::with(['candidate', 'country']);
            }

        } elseif ($request->document_category == "DCE") {
            $documents = DceDoc::with(['candidate', 'country', 'documentType'])
                ->whereHas('documentType', function ($q) use ($request) {
                    if ($request->document_name) {
                        $q->where('name', $request->document_name);
                    } else {
                        $q->whereNotIn('name', ['Passport','Seaman Book','VISA Copy','PAN Card','AADHAR Card','SID']);
                    }
                });

        } elseif ($request->document_category == "Value Added Course") {
            $documents = ValueAddedCourse::with(['candidate', 'country', 'documentType'])
                ->whereHas('documentType', function ($q) use ($request) {
                    if ($request->document_name) {
                        $q->where('name', $request->document_name);
                    } else {
                        $q->whereNotIn('name', ['Passport','Seaman Book','VISA Copy','PAN Card','AADHAR Card','SID']);
                    }
                });
        }

        // Filter by candidate, rank, status
        $documents->when(
            $request->candidate_id || $request->rank || $request->status || $request->vessel_name,
            function ($query) use ($request) {
                $query->whereHas('candidate', function ($q) use ($request) {
                    if ($request->candidate_id) $q->where('id', $request->candidate_id);
                    if ($request->rank) $q->where('rank_id', $request->rank);
                    if ($request->status) $q->where('availability_status_id', $request->status);
                    if ($request->vessel_name) $q->where('vessel_name', $request->vessel_name);
                });
            }
        );

        // Date filter
        if ($request->from_date) {
            if (in_array($request->document_category, ['DCE', 'Value Added Course'])) {
                $documents->whereBetween('expiry_date', [
                    $request->from_date,
                    $request->to_date ?? now()->toDateString()
                ]);
            } else {
                $documents->whereBetween('expiry_date', [
                    strtotime($request->from_date),
                    strtotime($request->to_date ?? now())
                ]);
            }
        }

        $records = $documents->get();
        $ranks = Ranks::orderBy('name', 'asc')->get();
        $countries = Countries::orderBy('name', 'asc')->get();
        $status = AvailabilityStatus::get()->toArray();
        $ranks = Ranks::orderBy('name', 'asc')->get();
        $vesselTypes = VesselType::orderBy('name', 'asc')->get();
        $documentType = DocumentType::get();
        $vesselNames = Vessel::orderBy('id')->whereNotNull('ship_name')->get()->pluck('ship_name');
        $documentCategory = [
            'Passport',
            'CDC',
            'Licence',
            'STCW',
            'Visa',
            'DCE',
            'Value Added Course',
            'Other',
        ];

        return view('document_report/document_report', [
            'ranks' => $ranks,
            'countries' => $countries,
            'records' => $records,
            'reportType' => $request->document_category,
            'from' => $request->from_date,
            'to' => $request->to_date,
            'ranks' => $ranks,
            'status' => $status,
            'vesselTypes' => $vesselTypes,
            'documentCategory' => $documentCategory,
            'documentType' => $documentType,
            'vesselNames' => $vesselNames,
        ]);
    }
    
    public function exportPdf(Request $request)
    {
        $reportType = $request->document_category;
        
        $query = $this->buildDocumentQuery($request, $reportType);
        $records = $query->get();
        $from = $request->from_date;
        $to = $request->to_date;

        $html = View::make('templates.document_report_pdf', compact('records', 'reportType', 'from', 'to'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
        ]);

        $mpdf->WriteHTML($html);
        return response($mpdf->Output('document_report.pdf', 'I'), 200)
            ->header('Content-Type', 'application/pdf');
    }

    private function buildDocumentQuery($request, $reportType)
    {
        // Default model
        if ($reportType === "Passport") {
            $documents = SeafarersDocs::with(['candidate', 'country', 'documentType'])
                ->whereHas('documentType', fn($q) => $q->where('name', 'Passport'));

        } elseif ($reportType == "CDC") {
            $documents = SeafarersDocs::with(['candidate', 'country', 'documentType'])
                ->whereHas('documentType', fn($q) => $q->where('name', 'Seaman Book'));

        } elseif ($reportType == "Visa") {
            if($request->document_name){
                $documents = SeafarersDocs::with(['candidate', 'country', 'documentType'])->where('visa_entry_type', strtolower(str_replace(' ','_',$request->document_name)))->whereHas('documentType', fn($q) => $q->where('name', 'VISA Copy'));
            } else{
                $documents = SeafarersDocs::with(['candidate', 'country', 'documentType'])->whereHas('documentType', fn($q) => $q->where('name', 'VISA Copy'));
            }

        } elseif ($reportType == "STCW") {
            $documents = SeafarersDocs::with(['candidate', 'country', 'documentType'])
                ->whereHas('documentType', function ($q) use ($request) {
                    if ($request->document_name) {
                        $q->where('name', $request->document_name);
                    } else {
                        $q->whereNotIn('name', ['Passport', 'Seaman Book', 'VISA Copy', 'PAN Card', 'AADHAR Card', 'SID']);
                    }
                });

        } elseif ($reportType == "Other") {
            $documents = SeafarersDocs::with(['candidate', 'country', 'documentType'])
                ->whereHas('documentType', function ($q) use ($request) {
                    if ($request->document_name) {
                        $q->where('name', $request->document_name);
                    } else {
                        $q->whereIn('name', ['PAN Card', 'AADHAR Card', 'SID']);
                    }
                });

        } elseif ($reportType == "Licence") {
            if($request->document_name){
                $documents = Licence::with(['candidate', 'country'])->where('type',strtolower(str_replace(' ','_',$request->document_name)));
            } else {
                $documents = Licence::with(['candidate', 'country']);
            }

        } elseif ($reportType == "DCE") {
            $documents = DceDoc::with(['candidate', 'country', 'documentType'])
                ->whereHas('documentType', function ($q) use ($request) {
                    if ($request->document_name) {
                        $q->where('name', $request->document_name);
                    } else {
                        $q->whereNotIn('name', ['Passport','Seaman Book','VISA Copy','PAN Card','AADHAR Card','SID']);
                    }
                });

        } elseif ($reportType == "Value Added Course") {
            $documents = ValueAddedCourse::with(['candidate', 'country', 'documentType'])
                ->whereHas('documentType', function ($q) use ($request) {
                    if ($request->document_name) {
                        $q->where('name', $request->document_name);
                    } else {
                        $q->whereNotIn('name', ['Passport','Seaman Book','VISA Copy','PAN Card','AADHAR Card','SID']);
                    }
                });
        }

        // Filter by candidate, rank, status
        $documents->when(
            $request->candidate_id || $request->rank || $request->status,
            function ($query) use ($request) {
                $query->whereHas('candidate', function ($q) use ($request) {
                    if ($request->candidate_id) $q->where('id', $request->candidate_id);
                    if ($request->rank) $q->where('rank_id', $request->rank);
                    if ($request->status) $q->where('availability_status_id', $request->status);
                });
            }
        );

        // Date filter
        if ($request->from_date) {
            if (in_array($reportType, ['DCE', 'Value Added Course'])) {
                $documents->whereBetween('expiry_date', [
                    $request->from_date,
                    $request->to_date ?? now()->toDateString()
                ]);
            } else {
                $documents->whereBetween('expiry_date', [
                    strtotime($request->from_date),
                    strtotime($request->to_date ?? now())
                ]);
            }
        }

        return $documents;
    }
}
