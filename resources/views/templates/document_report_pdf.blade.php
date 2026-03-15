<!DOCTYPE html>
<html>
<head>
    <title>Document Report</title>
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
            font-size: 10px;
        }
        .report-table th {
            background-color: #3c5ecb;
            color: #ffffff;
            padding: 5px;
            text-align: left;
            border: 1px solid #000;
        }
        .report-table td {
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
        {{ $reportType }} Document Report
        @if(isset($from) && isset($to))
            <br>Period - {{ date('d/m/Y', strtotime($from)) }} to {{ date('d/m/Y', strtotime($to)) }}
        @endif
    </h3>

    @if(in_array($reportType, ['Passport', 'CDC']))
        <table class="report-table">
            <thead>
                <tr>
                    <th>Candidate No.</th>
                    <th>Candidate Name</th>
                    <th>Rank</th>
                    <th>Nationality</th>
                    <th>Status</th>
                    <th>Vessel Name</th>
                    <th>Date Of Birth</th>
                    <th>{{ $reportType }} No.</th>
                    <th>{{ $reportType }} Issue Date</th>
                    <th>{{ $reportType }} Expiry Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ strtoupper($record->candidate_id) }}</td>
                        <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->availabilityStatus->name ?? '') }}</td>
                        <td class="small">{{ strtoupper($record->candidate->vessel_name ?? '') }}</td>
                        <td class="small">
                            {{ optional($record->candidate)->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}
                        </td>
                        <td>{{ $record->certificate_number ?? '' }}</td>
                        <td>{{ $record->issue_date ? date('d-m-Y', strtotime($record->issue_date)) : '' }}</td>
                        <td>{{ $record->expiry_date ? date('d-m-Y', strtotime($record->expiry_date)) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if(in_array($reportType, ['STCW', 'DCE', 'Value Added Course', 'Other']))
        <table class="report-table">
            <thead>
                <tr>
                    <th>Candidate No.</th>
                    <th>Candidate Name</th>
                    <th>Rank</th>
                    <th>Nationality</th>
                    <th>Status</th>
                    <th>Vessel Name</th>
                    <th>DOB</th>
                    <th>Document Category</th>
                    <th>Document Type</th>
                    @if($reportType == 'STCW')
                        <th>STCW Code</th>
                    @endif
                    <th>Certificate No.</th>
                    <th>Issue Date</th>
                    <th>Expiry Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ strtoupper($record->candidate_id) }}</td>
                        <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->availabilityStatus->name ?? '') }}</td>
                        <td class="small">{{ strtoupper($record->candidate->vessel_name ?? '') }}</td>
                        <td class="small">
                            {{ optional($record->candidate)->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}
                        </td>
                        <td>{{ $reportType ?? '' }}</td>
                        <td>{{ $record->documentType->name ?? '' }}</td>
                        @if($reportType == 'STCW')
                            <td>{{ $record->stcw_regulation ?? '' }}</td>
                        @endif
                        <td>{{ $record->certificate_number ?? '' }}</td>
                        <td>{{ $record->issue_date ? date('d-m-Y', strtotime($record->issue_date)) : '' }}</td>
                        <td>{{ $record->expiry_date ? date('d-m-Y', strtotime($record->expiry_date)) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($reportType == 'Licence')
        <table class="report-table">
            <thead>
                <tr>
                    <th>Candidate No.</th>
                    <th>Candidate Name</th>
                    <th>Rank</th>
                    <th>Nationality</th>
                    <th>DOB</th>
                    <th>Passport No.</th>
                    <th>Status</th>
                    <th>Vessel Name</th>
                    <th>License Type</th>
                    <th>License Number</th>
                    <th>Capacity</th>
                    <th>Issue Date</th>
                    <th>Expiry Date</th>
                    <th>Revalidation Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ strtoupper($record->candidate_id) }}</td>
                        <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                        <td class="small">
                            {{ optional($record->candidate)->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}
                        </td>
                        <td>{{ strtoupper($record->candidate->passport_number ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->availabilityStatus->name ?? '') }}</td>
                        <td class="small">{{ strtoupper($record->candidate->vessel_name ?? '') }}</td>
                        <td>{{ str_replace('_', ' ', strtoupper($record->type)) ?? '' }}</td>
                        <td>{{ $record->document_number ?? '' }}</td>
                        <td>{{ str_replace('_', ' ', strtoupper($record->capacity)) ?? '' }}</td>
                        <td>{{ $record->original_issue_date ? date('d-m-Y', strtotime($record->original_issue_date)) : '' }}</td>
                        <td>{{ $record->expiry_date ? date('d-m-Y', strtotime($record->expiry_date)) : '' }}</td>
                        <td>{{ $record->issue_revalidation_date ? date('d-m-Y', strtotime($record->issue_revalidation_date)) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($reportType == 'Visa')
        <table class="report-table">
            <thead>
                <tr>
                    <th>Candidate No.</th>
                    <th>Candidate Name</th>
                    <th>Rank</th>
                    <th>Nationality</th>
                    <th>DOB</th>
                    <th>Passport No.</th>
                    <th>Status</th>
                    <th>Vessel Name</th>
                    <th>Visa Category</th>
                    <th>Visa Type</th>
                    <th>Border/Ref No.</th>
                    <th>Issue Date</th>
                    <th>Expiry Date</th>
                    <th>Arrival Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $record)
                    <tr>
                        <td>{{ strtoupper($record->candidate_id) }}</td>
                        <td>{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                        <td class="small">
                            {{ optional($record->candidate)->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}
                        </td>
                        <td>{{ strtoupper($record->candidate->passport_number ?? '') }}</td>
                        <td>{{ strtoupper($record->candidate->availabilityStatus->name ?? '') }}</td>
                        <td class="small">{{ strtoupper($record->candidate->vessel_name ?? '') }}</td>
                        <td>{{ strtoupper($record->visa_category) ?? '' }}</td>
                        <td>{{ str_replace('_', ' ', strtoupper($record->visa_entry_type)) ?? '' }}</td>
                        <td>{{ $record->border_number ?? '' }}</td>
                        <td>{{ $record->issue_date ? date('d-m-Y', strtotime($record->issue_date)) : '' }}</td>
                        <td>{{ $record->expiry_date ? date('d-m-Y', strtotime($record->expiry_date)) : '' }}</td>
                        <td>{{ $record->visa_arrival_date ? date('d-m-Y', strtotime($record->visa_arrival_date)) : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>