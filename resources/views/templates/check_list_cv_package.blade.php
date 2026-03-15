<!DOCTYPE html>
<html>
<head>
    <title>Crew Application</title>
    <style>
       body {
            font-family: 'Times New Roman', serif;
            margin: 5px; /* smaller page margin */
            padding: 0;
            font-size: 9px; /* very compact font */
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 3px;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 3px;
        }

        .custom-table td {
            border: 1px solid #000;
            padding: 2px; /* tighter cell padding */
            height: 14px; /* smaller height */
            vertical-align: middle;
            font-size: 9px;
            word-wrap: break-word;
        }

        .logo-img {
            max-height: 25px;
            width: auto;
        }

        .table-section-title {
            background-color: #d3d3d3;
            border: 1px solid #000;
            padding: 2px;
            font-weight: bold;
            margin-top: 5px;
            font-size: 9px;
        }

        .text-center {
            text-align: center;
        }

        .text-danger {
            color: red;
            font-weight: bold;
            font-size: 12px;
        }

        .text-primary {
            color: blue;
            font-size: 8px;
        }

        hr {
            border: 0.3px solid #000;
            margin: 3px 0;
        }

        .checklist-container {
            border: 1px solid #000;
            background-color: #fff;
            font-size: 9px;
            width: 100%;
            border-collapse: collapse;
        }

        .table-header,
        .table-row {
            display: grid;
            grid-template-columns: 2fr 1fr 2fr 1fr 1fr 1fr;
            border-bottom: 1px solid #000;
        }

        .main-header {
            background-color: #c9c9c9;
            font-weight: bold;
            font-size: 9px;
        }

        .main-header-cell {
            grid-column: 1 / span 2;
            padding: 2px;
            border-right: 1px solid #000;
        }

        .sub-header-cell {
            padding: 2px;
            border-right: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
        }

        .table-row .sub-header-cell:first-child {
            justify-content: flex-start;
        }

        .sub-header-cell:last-child {
            border-right: none;
        }

        .span-3 { grid-column: span 3; }
        .span-2 { grid-column: span 2; }

        .comments-section {
            margin-top: 8px;
            font-size: 9px;
        }

        .comments-box {
            border: 1px solid #000;
            margin: 3px 0 6px 0;
        }

        .comment-row {
            height: 18px;
            border-bottom: 1px dotted #000;
        }

        .comment-row:last-child {
            border-bottom: none;
        }

        .signature-table {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr; /* keep 3-column layout */
            border: 1px solid #000;
            text-align: center;
            font-size: 9px; /* smaller text */
        }

        .signature-cell {
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 2px; /* reduce padding */
            font-size: 9px; /* smaller text */
        }

        .signature-cell.blank {
            height: 20px; /* smaller blank space */
        }

        .signature-cell:last-child {
            border-right: none;
        }
        .logo-img {
            max-height: 50px;
            width: auto;
        }
    </style>
</head>
<body>
<div class="container" style="position: relative; display: flex; align-items: center; margin: 5px 0;">
    <!-- Logo on the left -->
    <img src="{{ public_path('img/logo/aramco.jpg') }}" alt="Aramco Logo" style="height: 50px; flex-shrink: 0;">

    <!-- Centered text -->
    <h2 style="position: absolute; left: 50%; transform: translateX(-50%); margin: 0; font-weight: bold; text-align: center;">
        CV Package of Key Marine Personnel
    </h2>
</div>
    <hr>
    <div class="container">
        <table class="custom-table">
            <tbody>
                <tr>
                    <td colspan="2" class="font-weight-bold">
                        <span style="font-weight:bold">Full Name (from COC)</span> <br>
                        {{$candidate?->given_name ?? ''}} {{ $candidate?->middle_name ?? '' }} {{$candidate?->surname ?? ''}}
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Seaman Book Number</span><br>
                        {{ $candidate?->cdc_number ?? ''}}
                    </td>
                </tr>
                <tr>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Date of Birth</span><br>
                        {{$candidate?->date_of_birth ?? ''}}
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Passport Number-</span><br>
                        {{$candidate?->passport_number ?? ''}}
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Nationality</span><br>
                        {{$candidate?->nationality?->name ?? ''}}
                    </td>
                </tr>
                <tr>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Certificate of Competency Level</span><br>
                        {{$licences->first()?->capacity ?  strtoupper(str_replace('_', ' ', $licences->first()?->capacity ?? '')) : '' }}
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Current/Proposed Position/Rank</span><br>
                        {{ $candidate->rank->name ?? ''}}
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">STCW Code</span><br>
                        NA
                    </td>
                </tr>
                <tr>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">DPO/DPM Certificate Issued By</span><br>
                        NA
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">DPO/DPM Certificate Leven & Expiry</span><br>
                        NA
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Crewing Agency (MANDATORY)</span><br>
                        NA
                    </td>
                </tr>
        </table>
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold" >
                        <span style="font-weight:bold">Current/Proposed Vessel Name</span><br>
                        {{ $signOn?->vessel_name ?? ''}}
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Vessel Nationality (Flag)</span><br>
                        {{ $signOn?->country->name ?? ''}}
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">IMO Number</span><br>
                        {{ $signOn?->imo_number ?? ''}}
                    </td>
                </tr>
                <tr>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Vessel Type</span><br>
                        {{ $vesselTypes ? implode(', ', $vesselTypes) :'NA' }}
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Power (BHP/KW)</span><br>
                        NA
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Gross Registered Tons (GRT)</span><br>
                        NA
                    </td>
                </tr>
                <tr>
                    <td colspan="2" class="font-weight-bold">
                        <span style="font-weight:bold">Type of Propulsion</span><br>
                        NA
                    </td>
                    <td class="font-weight-bold">
                        <span style="font-weight:bold">Vessel DP Class</span><br>
                        NA
                    </td>
                </tr>
        </table>
    </div>
    <div style="font-size: 14px;">
        CV Package Contents Checklist
    </div>
    <table style="width:100%; border-collapse: collapse; font-size:9px;">
        <thead>
            <tr style="background-color:#d3d3d3;">
                <th style="border:1px solid #000; width:3%;"></th>
                <th style="border:1px solid #000;" colspan="3">
                    Basic Requirements as per Offshore Manual Chapter 5 & Saudi Aramco Quality Assurance and Compliance Unit
                </th>
                <th style="border:1px solid #000;">Yes</th>
                <th style="border:1px solid #000;">No</th>
                <th style="border:1px solid #000;">N/A</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">COVID 19 Vaccination Certificate</td>
                <td style="border:1px solid #000; font-weight:bold;">Completion Date:</td>
                <td style="border:1px solid #000;">{{$covid?->expiry_date ? $covid->expiry_date : ''}}</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($covid && $covid->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($covid && !$covid->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$covid) ? '☒' : '☐' !!}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Previous Approval Letter(s)</td>
                <td style="border:1px solid #000; font-weight:bold;">Letter Number(s):</td>
                <td style="border:1px solid #000;"></td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($previous_letter && count($previous_letter) != 0) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$previous_letter) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Passport</td>
                <td style="border:1px solid #000; font-weight:bold;">Expiry Date:</td>
                <td style="border:1px solid #000;">{{ $passport?->expiry_date ?? '' }}</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($passport && $passport->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($passport && !$passport->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$passport) ? '☒' : '☐' !!}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">If Saudi Arabian Citizens – Government Identification</td>
                <td style="border:1px solid #000; font-weight:bold;">Expiry Date:</td>
                <td style="border:1px solid #000;"></td>
                 <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☒
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Certificate of Competency (COC)</td>
                <td style="border:1px solid #000; font-weight:bold;">Expiry Date:</td>
                <td style="border:1px solid #000;">{{ $coc?->expiry_date ?? '' }}</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($coc && $coc->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($coc && !$coc->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$coc) ? '☒' : '☐' !!}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">STCW Endorsement of COC</td>
                <td style="border:1px solid #000; font-weight:bold;">Expiry Date:</td>
                <td style="border:1px solid #000;">{{ $coe?->expiry_date ?? ''}}</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($coe && $coe->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($coe && !$coe->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$coe) ? '☒' : '☐' !!}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">GMDSS Radio Operators Permit</td>
                <td style="border:1px solid #000; font-weight:bold;">Expiry Date:</td>
                <td style="border:1px solid #000;">{{$gmdss?->expiry_date ?? ''}}</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($gmdss) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$gmdss) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Flag State Verification of Validity for COC, STCW and GMDSS</td>
                <td style="border:1px solid #000; font-weight:bold;">Date Verified: {{ count($cocGmdss) == 2 && isset($cocGmdss[0]['document']['option']) ? $cocGmdss[0]['document']['option'] : ''}}</td>
                <td style="border:1px solid #000;">{{ count($cocGmdss) == 2 && isset($cocGmdss[1]['document']['option']) ? $cocGmdss[1]['document']['option'] : ''}}</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (count($cocGmdss) == 2) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (count($cocGmdss) < 2) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Certificate of Equivalency (Vessel’s Flag)</td>
                <td style="border:1px solid #000; font-weight:bold;" colspan="2">Original required during all inspections and evaluation</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($coeq && $coeq->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($coeq && !$coeq->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$coeq) ? '☒' : '☐' !!}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Candidate officer’s submitted CV</td>
                <td style="border:1px solid #000; font-weight:bold;" colspan="2">ALL pages must be signed & dated by candidate</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☒
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Maritime/Offshore Experience Spreadsheet</td>
                <td style="border:1px solid #000; font-weight:bold;" colspan="2">ALL pages must be signed & dated by candidate</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☒
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Continuous Discharge Certificate (Seaman Book)</td>
                <td style="border:1px solid #000; font-weight:bold;" colspan="2">ALL ID pages and ALL pages with entries</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($cdcDoc && $cdcDoc->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($cdcDoc && !$cdcDoc->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$cdcDoc) ? '☒' : '☐' !!}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">Seaman’s Seagoing Service Record Book</td>
                <td style="border:1px solid #000; font-weight:bold;" colspan="2">Ukraine Seafarers ALL ID and ALL pages with entries</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">STCW A-I/9 Medical Fitness for Seafarers Certificate (Valid max. 2-years)</td>
                <td style="border:1px solid #000; font-weight:bold;">Expiry Date:</td>
                <td style="border:1px solid #000;">{{ isset($medFitness[0]['expiry_date']) ? $medFitness[0]['expiry_date'] : '' }}</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (count($medFitness) > 0) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (empty($medFitness)) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;" colspan="3">
                    STCW A-IV/1-1 TO 1-4 Basic Training [1) Personal Survival; 2) Basic Fire; 3) First Aid; 4) Personal Safety & Social Responsibilities]
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (count($fourDocs) == 4 or $bst) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (count($fourDocs) != 4 && !$bst) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;" colspan="3">
                    STCW A-VI/2 Proficiency in Survival Craft and Rescue Boats
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($rescueBoat) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$rescueBoat) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;" colspan="3">
                    STCW A-VI/3 Advanced Fire Fighting
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($aff) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$aff) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;" colspan="3">
                    STCW B-VIII/2 Part 3-1 Bridge Resource Management/Engine Room Resource Management (>500 GT)
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (count($Engin) == 1) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (count($Engin) == 0) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (count($Engin) == 2) ? '☒' : '☐' !!}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;" colspan="3">
                    Out Of Kingdom English Proficiency Certificate and Verification
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">STCW A-VI/2-2 Fast Rescue Boat</td>
                <td style="border:1px solid #000; font-weight:bold;" colspan="2">AHTSS Chief Mate Only</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☒
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">DP Operator Certificate (Validity 5-years) (DP contracted vessels only)</td>
                <td style="border:1px solid #000; font-weight:bold;">Expiry Date:</td>
                <td style="border:1px solid #000;"></td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☒
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;" colspan="3">DP Logbook</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☒
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">DP Maintenance Certificate (ETO) (DP contracted vessels only)</td>
                <td style="border:1px solid #000; font-weight:bold;">Course Date:</td>
                <td style="border:1px solid #000;"></td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☒
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">H2S Awareness Training (Validity 2-years)</td>
                <td style="border:1px solid #000; font-weight:bold;">Expiry Date:</td>
                <td style="border:1px solid #000;">{{$h2s?->expiry_date ?? ''}}</td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($h2s && $h2s->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! ($h2s && !$h2s->expiry_date) ? '☒' : '☐' !!}
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    {!! (!$h2s) ? '☒' : '☐' !!}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #000; text-align:center;"></td>
                <td style="border:1px solid #000;">CPR Training for Master and Chief Engineer (Validity 2-years)</td>
                <td style="border:1px solid #000; font-weight:bold;">Renewal Date:</td>
                <td style="border:1px solid #000;"></td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☐
                </td>
                <td style="border:1px solid #000; text-align:center; font-family: DejaVu Sans;">
                    ☒
                </td>
            </tr>
        </tbody>
    </table>
    <div class="comments-section">
        <label><strong>Comments:</strong></label>
        <div class="comments-box">
            <div class="comment-row"></div>
            <div class="comment-row"></div>
            <div class="comment-row"></div>
        </div>

        <div class="extra-comments">
            <label>
                Additional comments and explanations sheet attached:
                <input type="checkbox"> Yes
                <input type="checkbox" checked> No
            </label>
        </div>

        <table style="width:100%; border-collapse: collapse; font-size:9px; margin-top:5px; text-align:center;">
            <tr>
                <td style="border:1px solid #000; height:15px;"></td>
                <td style="border:1px solid #000; height:15px;"></td>
                <td style="border:1px solid #000; height:15px;"></td>
            </tr>
            <tr>
                <td style="border:1px solid #000;">Port Captain - Port Engineer - Authorized Contractor Rep.</td>
                <td style="border:1px solid #000;">Saudi Aramco ID #</td>
                <td style="border:1px solid #000;">Signature</td>
            </tr>
        </table>
    </div>

    </div>
</body>
</html>