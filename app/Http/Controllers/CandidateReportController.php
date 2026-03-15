<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ranks;
use App\Models\VesselType;
use App\Models\Vessel;
use App\Models\Countries;
use App\Models\PostSignOnDoc;
use App\Models\PostSignOffDocs;
use DateTime;
use Exception;
use Illuminate\Support\Facades\View;
use Mpdf\Mpdf;

class CandidateReportController extends Controller
{
    /**
     * Display the initial report page with filters.
     */
    public function index()
    {
        $ranks = Ranks::orderBy('name', 'asc')->get();
        $vesselTypes = VesselType::orderBy('name', 'asc')->get();
        $vesselNames = Vessel::where('ship_name', '!=', null)->get()->pluck('ship_name', 'id')->toArray();
        $countries = Countries::orderBy('name', 'asc')->get();

        return view('candidate_report', [
            'ranks' => $ranks,
            'vesselTypes' => $vesselTypes,
            'vesselNames' => $vesselNames,
            'countries' => $countries
        ]);
    }

    /**
     * Filter the records and return the same view with results.
     */
    public function filter(Request $request)
    {
        if ($request->status == 13) {
            $query = PostSignOnDoc::with('candidate')
            ->whereHas('candidate', fn($q) => $q->where('availability_status_id', 13));
            $reportType = 'signOn';
        } elseif ($request->status == "sign-on") {
            $query = PostSignOnDoc::with('candidate.nationality');
            $reportType = 'allSignOn';
        } else {
            $query = PostSignOffDocs::with('candidate');
            $reportType = 'signOff';
        }

        if ($request->filled('vessel_name')) {
            $query->where('vessel_name', $request->vessel_name);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $from_timestamp = strtotime($request->from_date);
            $to_timestamp = strtotime($request->to_date);

            if ($reportType == 'signOff') {
                $query->whereBetween('sign_off_date', [$from_timestamp, $to_timestamp]);
            } else {
                $query->whereBetween('sign_on_date', [$from_timestamp, $to_timestamp]);
            }
        }

        $query->whereHas('candidate', function ($q) use ($request) {
            if ($request->filled('rank')) {
                $q->where('rank_id', $request->rank);
            }
            if ($request->filled('nationality')) {
                $q->where('nationality_id', $request->nationality);
            }
            if ($request->filled('vessel_type')) {
                $q->where('vessel_type_id', $request->vessel_type);
            }
        });

        $records = $query->get();
        
        // Fetch filter data again to re-populate the form
        $ranks = Ranks::orderBy('name', 'asc')->get();
        $vesselTypes = VesselType::orderBy('name', 'asc')->get();
        $vesselNames = Vessel::where('ship_name', '!=', null)->get()->pluck('ship_name', 'id')->toArray();
        $countries = Countries::orderBy('name', 'asc')->get();
        $from = $request->from_date;
        $to = $request->to_date;

        return view('candidate_report', [
            'ranks' => $ranks,
            'vesselTypes' => $vesselTypes,
            'vesselNames' => $vesselNames,
            'countries' => $countries,
            'records' => $records,
            'reportType' => $reportType,
            'from' => $from,
            'to' => $to
        ]);
    }

    public function exportPdf(Request $request)
    {
        // Determine the report type from the request
        $reportType = 'signOff';
        if ($request->status == 13) {
            $reportType = 'signOn';
        } elseif ($request->status == "sign-on") {
            $reportType = 'allSignOn';
        } else{
            $reportType = 'signOff';
        }

        $query = $this->buildQuery($request, $reportType);
        $records = $query->get();
        $from = $request->from_date;
        $to = $request->to_date;

        $html = View::make('templates.report_pdf', compact('records', 'reportType', 'from', 'to'))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4-L',
        ]);

        $mpdf->WriteHTML($html);
        return response($mpdf->Output('report.pdf', 'I'), 200)
            ->header('Content-Type', 'application/pdf');
    }

    private function buildQuery($request, $reportType)
    {
        if ($reportType == 'signOn') {
            $query = PostSignOnDoc::with('candidate.nationality')
            ->whereHas('candidate', fn($q) => $q->where('availability_status_id', 13));
        } elseif ($reportType == "allSignOn") {
            $query = PostSignOnDoc::with('candidate');
        } else {
            $query = PostSignOffDocs::with('candidate');
        }

        if ($request->filled('vessel_name')) {
            $query->where('vessel_name', $request->vessel_name);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $from_timestamp = strtotime($request->from_date);
            $to_timestamp = strtotime($request->to_date);

            if ($reportType === 'signOff') {
                $query->whereBetween('sign_off_date', [$from_timestamp, $to_timestamp]);
            } else {
                $query->whereBetween('sign_on_date', [$from_timestamp, $to_timestamp]);
            }
        }

        $query->whereHas('candidate', function ($q) use ($request) {
            if ($request->filled('rank')) {
                $q->where('rank_id', $request->rank);
            }
            if ($request->filled('nationality')) {
                $q->where('nationality_id', $request->nationality);
            }
            if ($request->filled('vessel_type')) {
                $q->where('vessel_type_id', $request->vessel_type);
            }
        });
        return $query;
    }
}
    
    // public function filter(Request $request)
    // {
    //     // Determine the report type based on the status field
    //     $reportType = 'signOff';
    //     if ($request->status == 13) {
    //         $reportType = 'signOn';
    //     } elseif ($request->status == 'sign-on') {
    //         $reportType = 'allSignOn';
    //     }

    //     // Build the query using the helper function
    //     $query = $this->buildQuery($request, $reportType);
    //     $records = $query->get();
        
    //     // Fetch all necessary data for the main page
    //     $ranks = Ranks::orderBy('name', 'asc')->get();
    //     $vesselTypes = VesselType::orderBy('name', 'asc')->get();
    //     $vesselNames = Vessel::where('ship_name', '!=', null)->get()->pluck('ship_name', 'id')->toArray();
    //     $countries = Countries::orderBy('name', 'asc')->get();

    //     // Return the main view with all data and the filtered records
    //     return view('candidate_report', [
    //         'ranks' => $ranks,
    //         'vesselTypes' => $vesselTypes,
    //         'vesselNames' => $vesselNames,
    //         'countries' => $countries,
    //         'records' => $records,
    //         'reportType' => $reportType,
    //         'from' => $request->from_date,
    //         'to' => $request->to_date,
    //     ]);
    // }
