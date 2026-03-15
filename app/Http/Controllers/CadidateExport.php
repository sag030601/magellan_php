<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidateRemarks;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CadidateExport extends Controller
{
    public function exportCSV($dateArray)
    {
        $fromDate = strtotime($dateArray['from_date']);
        $toDate   = strtotime($dateArray['to_date']);
        
        $fileName = 'candidate.csv';
        $remarks  = CandidateRemarks::with('candidate.nationality', 'candidate.rank', 'user')
                    ->whereBetween('created_at', [$fromDate, $toDate])
                    ->get();
        
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $columns = [
            'User Name',
            'Surname', 
            'Given Name', 
            'Remarks',
            'Rank',
            'Created Date',
            'Updated Date',
        ];

        $callback = function() use ($remarks, $columns) {
            $file = fopen('php://output', 'w');
            ob_end_clean();
            fputcsv($file, $columns);

            foreach ($remarks as $remark) {
                fputcsv($file, [
                    $remark?->user?->fname ?? '',
                    $remark?->candidate?->surname ?? '',
                    $remark?->candidate?->given_name ?? '',
                    $remark?->remarks ?? '',
                    $remark?->candidate?->rank?->name ?? '',
                    $remark?->created_at?? '',
                    $remark?->updated_at?? '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
