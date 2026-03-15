<?php

namespace App\Jobs;

use App\Models\Candidate;
use App\Models\PostSignOnDoc;
use App\Models\PrejoiningTravelDocs;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Mail\DueDateNotifyMail;
use Illuminate\Support\Facades\Mail;

class DueDateJob implements ShouldQueue
{
    static public function execute()
    {
        $oneMonthLater = strtotime('+1 month');

        $startOfDay = strtotime('midnight', $oneMonthLater);

        $endOfDay = strtotime('tomorrow', $oneMonthLater) - 1;

        $signOns = PostSignOnDoc::whereBetween('sign_off_due', [$startOfDay, $endOfDay])->get();

        if ($signOns->isEmpty()) {
            return;
        }

        $candidateIds = $signOns->pluck('candidate_id')->unique();
        
        $candidates = Candidate::with(['rank', 'availabilityStatus'])
            ->whereIn('id', $candidateIds)
            ->get()
            ->keyBy('id');

        $docs = PrejoiningTravelDocs::whereIn('candidate_id', $candidateIds)
            ->where('document_id', 2)
            ->get()
            ->keyBy('candidate_id');
        
        foreach ($signOns as $signOn) {
            $candidate = $candidates[$signOn->candidate_id] ?? null;

            $contract_date = $docs[$signOn->candidate_id]->issue_date ?? null;

            $crew_name = trim(($candidate->given_name ?? '') . ' ' . ($candidate->surname ?? ''));

            $data = [
                'crew_id'       => $signOn['candidate_id'] ?? '',
                'crew_name'     => $crew_name,
                'rank'          => $candidate?->rank?->name ?? '',
                'dob'           => $candidate?->date_of_birth ?? '',
                'status'        => $candidate?->availabilityStatus->name ?? '',
                'ship_name'     => $signOn['vessel_name'] ?? '',
                'contract_start'=> $contract_date ?? '',
                'sign_on_date'  => $signOn['sign_on_date'] ?? '',
                'contract_end'  => $signOn['sign_off_due'] ?? '',
                'remark'        => $signOn['remark'] ?? '',
            ];

            Mail::to("mhr@magellancrews.com")->send(new DueDateNotifyMail($data));
        }
    }
}
