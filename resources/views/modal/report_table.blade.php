<style>
    /* Table & Container Styles */
    .table-container {
        max-height: 70vh; /* A bit more compact */
        overflow-y: auto;
    }
    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Segoe UI', Arial, sans-serif;
        font-size: 12px;
        color: #444;
    }
    .report-table thead {
        background-color: #007bff; /* Blue header for a professional feel */
        color: #fff;
        position: sticky;
        top: 0;
        z-index: 1;
    }
    .report-table th, .report-table td {
        padding: 10px 12px;
        text-align: left;
        border: 1px solid #dee2e6; /* Lighter border color */
    }
    .report-table tbody tr:nth-child(even) {
        background-color: #f8f9fa; /* Light gray for subtle row striping */
    }
    .report-table td a {
        color: #007bff;
        text-decoration: none;
    }
    .report-table td a:hover {
        text-decoration: underline;
    }

    /* Modal Styles */
    .modal-header, .modal-footer {
        border: none;
        padding: 1.5rem;
    }
    .modal-header {
        background-color: #fff;
        border-bottom: 1px solid #dee2e6;
    }
    .modal-footer {
        background-color: #f8f9fa;
        border-top: 1px solid #dee2e6;
        justify-content: space-between; /* Align buttons differently */
    }
    .modal-title-report {
        font-weight: 600;
        color: #333;
    }
</style>

@if(isset($records) && count($records))
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            {{-- Modal Header --}}
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h5 class="modal-title modal-title-report">
                    @if ($reportType == 'allSignOn')
                        Signed On Report
                    @elseif ($reportType == 'signOn')
                        Crew On-Board Report
                    @else
                        Crew Sign-Off Report
                    @endif
                </h5>
                <div>
                    @if(isset($from) && isset($to))
                        <span class="text-muted small">Period: {{ date('d/m/Y', strtotime($from)) }} to {{ date('d/m/Y', strtotime($to)) }}</span>
                    @endif
                </div>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body">
                <div class="table-container">
                    {{-- SIGN ON TABLE --}}
                    @if($reportType == 'signOn')
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Crew ID</th>
                                <th>Crew Name</th>
                                <th>Rank</th>
                                <th>DOB</th>
                                <th>Current Ship</th>
                                <th>Status</th>
                                <th>Contract Start</th>
                                <th>Sign On Date</th>
                                <th>Sign Off Due</th>
                                <th>Days Remaining</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $record)
                                <tr>
                                    <td><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                                    <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                                    <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                                    <td>{{ $record->candidate->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}</td>
                                    <td>{{ strtoupper($record->vessel_name ?? '') }}</td>
                                    <td>ON-BOARD</td>
                                    <td>{{ $record->contract_start_date ? date('d-m-Y', strtotime($record->contract_start_date)) : '' }}</td>
                                    <td>{{ $record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                                    <td>{{ $record->sign_off_due ? date('d-m-Y', strtotime($record->sign_off_due)) : '' }}</td>
                                    <td>
                                        @php
                                            if ($record->sign_off_due) {
                                                try {
                                                    $signOffDate = new DateTime($record->sign_off_due);
                                                    $today = new DateTime();
                                                    $interval = $signOffDate->diff($today);
                                                    echo $interval->y . 'Y ' . $interval->m . 'M ' . $interval->d . 'D';
                                                } catch (Exception $e) {
                                                    echo '-';
                                                }
                                            } else {
                                                echo '-';
                                            }
                                        @endphp
                                    </td>
                                    <td>{{ strtoupper($record->remark ?? '') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                    
                    {{-- ALL SIGN ON TABLE --}}
                    @if($reportType == 'allSignOn')
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Crew ID</th>
                                <th>Crew Name</th>
                                <th>Rank</th>
                                <th>DOB</th>
                                <th>Current Ship</th>
                                <th>Status</th>
                                <th>Contract Start</th>
                                <th>Sign On Date</th>
                                <th>Sign Off Due</th>
                                <th>Days Remaining</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $record)
                                <tr>
                                    <td><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                                    <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                                    <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                                    <td>{{ $record->candidate->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}</td>
                                    <td>{{ strtoupper($record->vessel_name ?? '') }}</td>
                                    <td>
                                        @php
                                            $to_date = isset($to) ? strtotime($to) : '';
                                            $sign_off_due = $record->sign_off_due ? strtotime($record->sign_off_due) : '';
                                            $sign_on_date = $record->sign_on_date ? strtotime($record->sign_on_date) : '';
                                        @endphp
                                        @if($to_date && $sign_off_due)
                                            @if($to_date >= $sign_on_date && $to_date <= $sign_off_due)
                                                ON-BOARD
                                            @else
                                                ON-LEAVE
                                            @endif
                                        @else
                                            ON-BOARD
                                        @endif
                                    </td>
                                    <td>{{ $record->contract_start_date ? date('d-m-Y', strtotime($record->contract_start_date)) : '' }}</td>
                                    <td>{{ $record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                                    <td>{{ $record->sign_off_due ? date('d-m-Y', strtotime($record->sign_off_due)) : '' }}</td>
                                    <td>
                                        @php
                                            if ($record->sign_off_due) {
                                                try {
                                                    $signOffDate = new DateTime($record->sign_off_due);
                                                    $today = new DateTime();
                                                    $interval = $signOffDate->diff($today);
                                                    echo $interval->y . 'Y ' . $interval->m . 'M ' . $interval->d . 'D';
                                                } catch (Exception $e) {
                                                    echo '-';
                                                }
                                            } else {
                                                echo '-';
                                            }
                                        @endphp
                                    </td>
                                    <td>{{ strtoupper($record->remark ?? '') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif

                    {{-- SIGN OFF TABLE --}}
                    @if($reportType == 'signOff')
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Crew ID</th>
                                <th>Crew Name</th>
                                <th>Rank</th>
                                <th>DOB</th>
                                <th>Current/Previous Ship</th>
                                <th>Status</th>
                                <th>Sign On Date</th>
                                <th>Sign Off Date</th>
                                <th>Contract Days</th>
                                <th>Sign Off Reason</th>
                                <th>Availability</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($records as $record)
                                <tr>
                                    <td><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                                    <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                                    <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                                    <td>{{ $record->candidate->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}</td>
                                    <td>{{ strtoupper($record->vessel_name ?? '') }}</td>
                                    <td>ON-LEAVE</td>
                                    <td>{{$record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                                    <td>{{ $record->sign_off_date ? date('d-m-Y', strtotime($record->sign_off_date)) : '' }}</td>
                                    <td>
                                        @php
                                            if ($record->sign_on_date && $record->sign_off_date) {
                                                try {
                                                    $signOn = new DateTime($record->sign_on_date);
                                                    $signOff = new DateTime($record->sign_off_date);
                                                    $interval = $signOff->diff($signOn);
                                                    echo $interval->y . 'Y ' . $interval->m . 'M ' . $interval->d . 'D';
                                                } catch (Exception $e) {
                                                    echo '-';
                                                }
                                            } else {
                                                echo '-';
                                            }
                                        @endphp
                                    </td>
                                    <td>{{ strtoupper($record->sign_off_reason ?? '') }}</td>
                                    <td>{{ $record->candidate->availability_date ? date('d-m-Y', strtotime($record->candidate->availability_date)) : '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer">
                <div>
                    <a class="btn btn-danger btn-sm" href="{{ route('export.pdf', ['reportType' => $reportType] + request()->except('reportType')) }}">Print PDF</a>
                    <a class="btn btn-success btn-sm" href="#" id="printCsvButton">Export CSV</a>
                </div>
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif