<!DOCTYPE html>
<html>
<head>
    <title>Crew Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h3 {
            text-align: center;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px; /* Smaller font for print */
        }
        .report-table th {
            color: #ffffff
            padding: 5px;
            text-align: left;
            border: 1px solid #000;
        }
        .report-table td{
            padding: 5px;
            text-align: left;
            border: 1px solid #000;

        }
    </style>
</head>
<body>
    <div style="align-items: left; margin-top: 20px">
        <img src="{{ public_path('img/logo/logo.jpg') }}" alt="logo" class="logo-img" style="height:80px; width: auto;">
    </div>
    <h3 style="font-family: 'Copperplate Gothic Bold'; 
                                font-weight: bold; 
                                color: #003366; text-align:center">
        M A G E L L A N &nbsp; CREWING MANAGEMENT LLP
    </h3>
    <h3>
        @if ($reportType == 'allSignOn')
            Signed On Report
        @elseif ($reportType == 'signOn')
            Crew On-Board Report
        @else
            Crew Sign-Off Report
        @endif
        @if(isset($from) && isset($to))
            <br>Period - {{ date('d/m/Y', strtotime($from)) }} to {{ date('d/m/Y', strtotime($to)) }}
        @endif
    </h3>

    @if($reportType == 'signOn')
        <table class="report-table">
            <thead>
                <tr style="background-color: #3c5ecb; text-color: #ffffff;">
                    <th>Crew ID</th>
                    <th>Crew Name</th>
                    <th>Rank</th>
                    <th>Nationality</th>
                    <th>Date of Birth</th>
                    <th>Place of Birth</th>
                    <th>Passsport No.</th>
                    <th>PPT Issue Date</th>
                    <th>PPT Expiry Date</th>
                    <th>CDC No.</th>
                    <th>CDC Issue Date</th>
                    <th>CDC Expiry Date</th>
                    <th>Sign On Date</th>
                    <th>Sign Off Due</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ strtoupper($record->candidate_id) }}</td>
                        <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                        <td>{{ $record->candidate->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}</td>
                        <td>{{ strtoupper($record->candidate->place_of_birth ?? '') }}</td>
                        <td>{{ $record->candidate->passport_number}}</td>
                        <td>{{ $record->candidate->passport_issue_date ? date('d-m-Y', strtotime($record->candidate->passport_issue_date)) : '' }}</td>
                        <td>{{ $record->candidate->passport_expiry_date ? date('d-m-Y', strtotime($record->candidate->passport_expiry_date)) : '' }}</td>
                        <td>{{ $record->candidate->cdc_number}}</td>
                        <td>{{ $record->candidate->cdc_issue_date ? date('d-m-Y', strtotime($record->candidate->cdc_issue_date)) : '' }}</td>
                        <td>{{ $record->candidate->cdc_expiry_date ? date('d-m-Y', strtotime($record->candidate->cdc_expiry_date)) : '' }}</td>
                        <td>{{ $record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                        <td>{{ $record->sign_off_due ? date('d-m-Y', strtotime($record->sign_off_due)) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    
    @if($reportType == 'allSignOn')
        <table class="report-table">
            <thead>
                <tr style="background-color: #3c5ecb; color: #ffffff;">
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
                        <td>{{ strtoupper($record->candidate_id) }}</td>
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
                                {{ $record->candidate->availabilityStatus->name }}
                            @endif
                        </td>
                        <td>{{ $record->contract_start_date ? date('d-m-Y', strtotime($record->contract_start_date)) : '' }}</td>
                        <td>{{ $record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                        <td>{{ $record->sign_off_due ? date('d-m-Y', strtotime($record->sign_off_due)) : '' }}</td>
                        <td class="small">
                            @php
                            if ($record->sign_off_due) {
                                try {
                                    $signOffDate = (new DateTime($record->sign_off_due))->setTime(0,0,0);
                                    $today = new DateTime('today');

                                    if ($signOffDate <= $today) {
                                        echo '0Y 0M 0D';
                                    } else {
                                        $interval = $today->diff($signOffDate);
                                        echo $interval->y . 'Y ' . $interval->m . 'M ' . $interval->d . 'D';
                                    }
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

    @if($reportType == 'signOff')
        <table class="report-table">
            <thead>
                <tr style="background-color: #3c5ecb; color: #ffffff;">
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
                        <td>{{ strtoupper($record->candidate_id) }}</td>
                        <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                        <td>{{ $record->candidate->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}</td>
                        <td>{{ strtoupper($record->vessel_name ?? '') }}</td>
                        <td>ON-LEAVE</td>
                        <td>{{$record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                        <td>{{ $record->sign_off_date ? date('d-m-Y', strtotime($record->sign_off_date)) : '' }}</td>
                        <td class="small">
                            @php
                            if ($record->sign_off_due) {
                                try {
                                    $signOffDate = (new DateTime($record->sign_off_due))->setTime(0,0,0);
                                    $today = new DateTime('today');

                                    if ($signOffDate <= $today) {
                                        echo '0Y 0M 0D';
                                    } else {
                                        $interval = $today->diff($signOffDate);
                                        echo $interval->y . 'Y ' . $interval->m . 'M ' . $interval->d . 'D';
                                    }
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
</body>
</html>