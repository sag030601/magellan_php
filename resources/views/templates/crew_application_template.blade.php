<!DOCTYPE html>
<html>
<head>
    <title>Crew Application</title>
    <style>
       body {
            font-family: 'Times New Roman', serif;
            margin: 10px; /* reduce default page margin */
            padding: 0;
            font-size: 10px; /* default smaller font */
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 5px; /* reduced from 20px */
        }

        .fixed-width-container {
            max-width: 100%;
            margin: 0 auto;
        }

        .custom-border {
            border: 1px solid black;
        }

        .logo-img {
            max-height: 40px; /* reduce logo size */
            width: auto;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 5px; /* reduce spacing between tables */
        }

        .custom-table td {
            border: 1px solid #000;
            padding: 3px; /* reduced padding */
            height: 20px; /* reduced row height */
            vertical-align: middle;
            font-size: 10px; /* smaller text */
            word-wrap: break-word;
        }

        .font-weight-bold {
            font-weight: bold;
        }

        .image-placeholder {
            width: 100%;
            height: 100%;
            min-height: 100px; /* reduce min height for photo box */
            border: 1px solid #000;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 10px;
        }

        .table-section-title {
            background-color: #d3d3d3;
            border: 1px solid #000;
            padding: 4px;
            font-weight: bold;
            margin-top: 10px; /* reduce spacing between sections */
            font-size: 11px;
        }

        .text-center {
            text-align: center;
        }

        .text-danger {
            color: red;
            font-weight: bold;
            font-size: 16px; /* reduced */
        }

        .text-primary {
            color: blue;
            font-size: 9px; /* reduced */
        }

        .mt-5 {
            margin-top: 1rem;
        }

        .mt-4 {
            margin-top: 0.8rem;
        }

        .mt-3 {
            margin-top: 0.5rem;
        }

        hr {
            border: 0.5px solid #000;
            margin: 6px 0; /* compact HR spacing */
        }

        .page-break {
            page-break-before: always;
        }
        
        .sea-service-table td, 
        .sea-service-table th {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
            font-size: 11px;
        }
        .sea-service-title {
            background: #f0f0f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h4 class="text-center font-weight-bold">SEAFARER APPLICATION FORM</h4>
    </div>

    <div class="container">
        <table class="custom-table">
            <tr>
                <td style="text-align: center">
                    <div style="font-family: 'Copperplate Gothic Bold'; 
                                font-weight: bold; 
                                color: #003366;">
                        M A G E L L A N &nbsp; CREWING MANAGEMENT LLP
                    </div>
                    <div class="text-primary">(License No: RPSL MUM-162259)</div>
                </td>
                <td rowspan="2" style="text-align: center;">
                    <img src="{{ public_path('img/logo/logo.jpg') }}" alt="logo" class="logo-img">
                </td>
            </tr>
            <tr>
                <td class="font-weight-bold text-center">PERSONNEL PARTICULARS</td>
            </tr>
        </table>
    </div>
    <div class="container">
        <div class="table-section-title">PERSONAL DETAILS</div>
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Surname:</td>
                    <td class="font-weight-bold">Middle Name:</td>
                    <td class="font-weight-bold">First Name:</td>
                    <td class="font-weight-bold">Nationality:</td>
                    <td rowspan="6" colspan="1" style="width: 120px; text-align: center;">
                        @if ($photoPath && file_exists($photoPath))
                            <img src="file://{{ $photoPath }}"
                                alt="Photo"
                                style="width: 100px; height: 120px; object-fit: cover; border: 1px solid #000;" />
                        @else
                            <div class="image-placeholder">Photo not available</div>
                        @endif
                    </td>


                </tr>
                <tr>
                    <td>{{strtoupper($candidate->surname ?? '') ?? ''}}</td>
                    <td>{{strtoupper($candidate->middle_name ?? '') ?? ''}}</td>
                    <td>{{strtoupper($candidate->given_name ?? '') ?? ''}}</td>
                    <td>{{strtoupper($candidate->nationality->name ?? '') ?? ''}}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Date of Birth:</td>
                    <td class="font-weight-bold">Place of Birth:</td>
                    <td class="font-weight-bold">Rank:</td>
                    <td class="font-weight-bold">Age:</td>
                </tr>
                <tr>
                    <td>{{ $candidate->date_of_birth ? date('d-m-Y', strtotime($candidate->date_of_birth)) : '' }}</td>
                    <td>{{$candidate->place_of_birth ?? ''}}</td>
                    <td>{{strtoupper($candidate->rank->name) ?? ''}}</td>
                    <td>{{$age ?? ''}}</td>
                </tr>
                <!-- Row 3: COC - Children -->
                <tr>
                    <td class="font-weight-bold">COC Grade:</td>
                    <td class="font-weight-bold">Marital Status:</td>
                    <td class="font-weight-bold">Sex:</td>
                    <td class="font-weight-bold">Children:</td>
                </tr>
                <tr>
                    <td>
                        @if(!empty($licenceCoc) && $licenceCoc->capacity)
                            {{ strtoupper(str_replace('_', ' ', $licenceCoc->capacity)) }}
                        @endif
                    </td>
                    <td>{{strtoupper($candidate->marital_status ?? '') ?? ''}}</td>
                    <td>{{strtoupper($candidate->gender ?? '') ?? ''}}</td>
                    <td></td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Passport Number:</td>
                    <td class="font-weight-bold">Issuing Authority:</td>
                    <td class="font-weight-bold">Date of Issue:</td>
                    <td class="font-weight-bold">Date of Expiry:</td>
                    <td class="font-weight-bold">Hometown Airport:</td>
                </tr>
                <tr>
                    <td>{{$passport->certificate_number ?? ''}}</td>
                    <td>{{strtoupper($passport->country->name ?? '') ?? ''}}</td>
                    <td>{{$passport?->issue_date ? date('d-m-Y', strtotime($passport->issue_date)) : '' }}</td>
                    <td>{{$passport?->expiry_date ? date('d-m-Y', strtotime($passport->expiry_date)) : '' }}</td>
                    <td>{{ strtoupper($candidate->domestic_airport ?? $candidate->international_airport ?? '') }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Seamans Book Number:</td>
                    <td class="font-weight-bold">Issuing Authority:</td>
                    <td class="font-weight-bold">Date of Issue:</td>
                    <td class="font-weight-bold">Date of Expiry:</td>
                    <td></td>
                </tr>
                <tr>
                    <td>{{$seamanBook->certificate_number ?? ''}}</td>
                    <td>{{strtoupper($seamanBook?->country?->name ?? '-') ?? ''}}</td>
                    <td>{{ $seamanBook && $seamanBook->issue_date ? date('d-m-Y', strtotime($seamanBook->issue_date)) : '' }}</td>
                    <td>{{ $seamanBook && $seamanBook->expiry_date ? date('d-m-Y', strtotime($seamanBook->expiry_date)) : '' }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="container mt-4">
        <div class="table-section-title">BIO DATA</div>
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Height</td>
                    <td class="font-weight-bold">Weight:</td>
                    <td class="font-weight-bold">Hair Colour:</td>
                    <td class="font-weight-bold">Eyes Colour:</td>
                    <td class="font-weight-bold">Safety Shoe Size:</td>
                    <td class="font-weight-bold">Boiler Suit Size</td>
                </tr>
                <tr>
                    <td>{{$candidate->height ?? ''}}</td>
                    <td>{{$candidate->weight ?? ''}}</td>
                    <td>{{strtoupper($candidate->hair_color) ?? ''}}</td>
                    <td>{{strtoupper($candidate->eye_color) ?? ''}}</td>
                    <td>{{$candidate->shoe_size ?? ''}}</td>
                    <td>{{$candidate->boiler_suit_size ?? ''}}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="container mt-4">
        <div class="table-section-title">CONTACT INFORMATION</div>
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Contact Number 1:</td>
                    <td class="font-weight-bold">Contact Number 2:</td>
                    <td class="font-weight-bold">Email Address:</td>
                </tr>
                <tr>
                    <td>{{$candidate->contact_no_1 ?? ''}}</td>
                    <td>{{$candidate->contact_no_2 ?? ''}}</td>
                    <td>{{$candidate->email_id ?? ''}}</td>
                </tr>
                <tr>
                    <td colspan="3" class="font-weight-bold">Permanent Address:</td>
                </tr>
                <tr>
                    <td colspan="3">{{strtoupper($candidate->house_no ?? '') ?? ''}}, {{strtoupper($candidate->building_name ?? '') ?? ''}}, {{strtoupper($candidate->residence_address ?? '') ?? ''}}, {{strtoupper($candidate->city->name ?? '') ?? ''}}, {{strtoupper($candidate->state->name ?? '') ?? ''}}, {{strtoupper($candidate->country->name ?? '') ?? ''}}</td>
                </tr>
                <tr>
                    <td colspan="3"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="container mt-4">
        <div class="table-section-title">EDUCATION</div>
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Type:</td>
                    <td class="font-weight-bold">Name:</td>
                    <td class="font-weight-bold">From Year:</td>
                    <td class="font-weight-bold">To Year:</td>
                </tr>
                @foreach ($educations as $education)
                    <tr>
                        <td>{{ strtoupper($education->type ?? '') ?? '' }}</td>
                        <td>{{ strtoupper($education->name ?? '') ?? '' }}</td>
                        <td>{{ $education->from_year ? date('d-m-Y', strtotime($education->from_year)) : '' }}</td>
                        <td>{{ $education->to_year ? date('d-m-Y', strtotime($education->to_year)) : '' }}</td>
                    </tr>
                @endforeach
                    <tr>
                        <td colspan="2" class="font-weight-bold">Qualification Attained:</td>
                        <td colspan="2" class="font-weight-bold">Remarks:</td>
                    </tr>
                @foreach ($educations as $education)
                    <tr>
                        <td colspan="2">{{ strtoupper($education->qualification_attained ?? '') ?? '' }}</td>
                        <td colspan="2">{{ strtoupper($education->remark ?? '') ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="container">
        <div class="table-section-title">NEXT-OF-KIN</div>
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Name:</td>
                    <td class="font-weight-bold">Relationship:</td>
                    <td class="font-weight-bold">Contact Number:</td>
                </tr>
                @foreach ($noks as $nok)
                    <tr>
                        <td>{{strtoupper($nok->name ?? '') ?? ''}}</td>
                        <td>{{strtoupper($nok->nomineeRelationship->relationship ?? '') ?? ''}}</td>
                        <td>{{$nok->contact_number ?? ''}}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="font-weight-bold">Address (if different from above):</td>
                </tr>
                <tr>
                    <td colspan="3">{{strtoupper($candidate->house_no ?? '') ?? ''}}, {{strtoupper($candidate->building_name ?? '') ?? ''}}, {{strtoupper($candidate->residence_address ?? '') ?? ''}}, {{strtoupper($candidate->city->name ?? '') ?? ''}}, {{strtoupper($candidate->state->name ?? '') ?? ''}}, {{strtoupper($candidate->country->name ?? '') ?? ''}}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="container mt-4">
        <div class="table-section-title">LICENCE</div>
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Capacity</td>
                    <td class="font-weight-bold">Document Number</td>
                    <td class="font-weight-bold">Issuing Authority</td>
                    <td class="font-weight-bold">Date of Issue</td>
                    <td class="font-weight-bold">Date of Expiry</td>
                </tr>
                <tr>
                    <td>{{ $licenceCoc && $licenceCoc->capacity ? strtoupper(str_replace('_', ' ', $licenceCoc->capacity)) : '' }}</td>
                    <td>{{$licenceCoc->document_number ?? ''}}</td>
                    <td>{{strtoupper($licenceCoc->issue_place ?? '') ?? ''}}</td>
                    <td>{{$licenceCoc?->original_issue_date ? date('d-m-Y', strtotime($licenceCoc->original_issue_date)) : ''}}</td>
                    <td>{{$licenceCoc?->expiry_date ? date('d-m-Y', strtotime($licenceCoc->expiry_date)) : ''}}</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="container mt-4">
        <div class="table-section-title">VISA</div>
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Valid VISAS</td>
                    <td class="font-weight-bold">Visa No.</td>
                    <td class="font-weight-bold">Flag</td>
                    <td class="font-weight-bold">Date of Issue</td>
                    <td class="font-weight-bold">Date of Expiry</td>
                </tr>
                <tr>
                    <td>{{strtoupper($visa->place_of_issue ?? '') ?? ''}}</td>
                    <td>{{$visa->certificate_number ?? ''}}</td>
                    <td>{{$candidate->flag ?? 'N/A'}}</td>
                    <td>{{$visa?->issue_date ? date('d-m-Y', strtotime($visa->issue_date)) : '' }}</td>
                    <td>{{$visa?->expiry_date ? date('d-m-Y', strtotime($visa->expiry_date)) : '' }}</td>
            </tbody>
        </table>
    </div>
    <div class="container mt-4">
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">CERTIFICATES</td>
                    <td class="font-weight-bold">Certificate Number</td>
                    <td class="font-weight-bold">Issuing Authority</td>
                    <td class="font-weight-bold">Date of Issue</td>
                    <td class="font-weight-bold">Date of Expiry</td>
                </tr>

                @foreach ($groupedCertificates as $groupTitle => $certificates)
                    {{-- Group Heading Row --}}
                    <tr>
                        <td colspan="5" class="font-weight-bold" style="background-color: #f2f2f2;">
                            {{ $groupTitle }}
                        </td>
                    </tr>

                    @foreach ($certificates as $key => $certificate)
                        @php
                            $doc = $seaferadocs->firstWhere('documentType.name', $key);
                        @endphp

                        @if ($doc) {{-- Only show if document is available --}}
                            <tr>
                                <td>{{ $certificate }}</td>
                                <td>{{ $doc->certificate_number ?? '' }}</td>
                                <td>{{ $doc->country->name ?? '' }}</td>
                                <td>{{ $doc?->issue_date ? date('d-m-Y', strtotime($doc->issue_date)) : '' }}</td>
                                <td>{{ $doc?->expiry_date ? date('d-m-Y', strtotime($doc->expiry_date)) : '' }}</td>
                            </tr>
                        @endif
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="container mt-4">
        <div class="table-section-title" style="border: 1px solid #000; padding: 6px; font-weight: bold; text-align: center">VACCINATIONS</div>
    </div>
    
    <div class="container mt-4">
        <table class="custom-table">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Vaccination type</td>
                    <td class="font-weight-bold">Certificate No.</td>
                    <td class="font-weight-bold">Place of issue</td>
                    <td class="font-weight-bold">Date of issue</td>
                    <td class="font-weight-bold">Date of expiry</td>
                </tr>
                @if ($medicalDocs)
                    @foreach ($medicalDocs as $medicalDoc)
                        <tr>
                            <td>{{$medicalDoc?->docsTypes?->name ?? ''}}</td>
                            <td>{{$medicalDoc?->certificate_number ?? ''}}</td>
                            <td>{{$medicalDoc->country->name ?? ''}}</td>
                            <td>{{$medicalDoc?->issue_date ? date('d-m-Y', strtotime($medicalDoc->issue_date)) : ''}}</td>
                            <td>{{$medicalDoc?->expiry_date ? date('d-m-Y', strtotime($medicalDoc->expiry_date)) : ''}}</td>
                        </tr>
                    @endforeach 
                @endif
            </tbody>
        </table>
    </div>
    
    <pagebreak orientation="L" />

    <div class="sea-service-section" style="width: 100%;">
        <div class="sea-service-title" 
            style="border: 1px solid #000; padding: 6px; font-weight: bold; text-align: center">
            RECORD OF SEA SERVICE
        </div>
        <table class="sea-service-table" style="width: 100%; border-collapse: collapse;">
            <tbody>
                <tr>
                    <td class="font-weight-bold">Rank</td>
                    <td class="font-weight-bold">Vessel Name</td>
                    <td class="font-weight-bold">Flag</td>
                    <td class="font-weight-bold">Vessel Type</td>
                    <td class="font-weight-bold">GRT</td>
                    <td class="font-weight-bold">DWT</td>
                    <td class="font-weight-bold">BHP</td>
                    <td class="font-weight-bold">ENGINE TYPE</td>
                    <td class="font-weight-bold">Sign on Date</td>
                    <td class="font-weight-bold">Sign off Date</td>
                    <td class="font-weight-bold">Reason of Sign off</td>
                    <td class="font-weight-bold">Owner/Company</td>
                </tr>
                @if ($recordOfSeaServieces)
                    @foreach ($recordOfSeaServieces as $recordOfSeaServiece)
                        <tr>
                            <td>{{$recordOfSeaServiece->rankName->name ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->vessel_name ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->flag ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->vesselType->name ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->grt ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->dwt ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->bhp ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->engine_type ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->sign_on_date ? date('d-m-Y', strtotime($recordOfSeaServiece->sign_on_date)) : ''}}</td>
                            <td>{{$recordOfSeaServiece->sign_off_date ? date('d-m-Y', strtotime($recordOfSeaServiece->sign_off_date)) : ''}}</td>
                            <td>{{$recordOfSeaServiece->reason_of_sign_off ?? ''}}</td>
                            <td>{{$recordOfSeaServiece->owner_company ?? ''}}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    
    <htmlpagefooter name="custom-footer" class="mt-5">
        <hr style="margin:0; padding:0;">
        <div style="text-align: center; font-size: 12px; line-height: 1.4; margin:0; padding:0;">
            <p style="margin:0; padding:0;"><strong>Magellan Crewing Management LLP (India)</strong></p>
            <p style="margin:0; padding:0;">RPSL License No: MUM 162259 | Validity: Aug 2029</p>
            <p style="margin:0; padding:0;">
                Website: www.magellancrews.com | 
                email id: info@magellancrews.com, 
                Mob: +91 9136336786
            </p>
        </div>
    </htmlpagefooter>

    <!-- apply only on last page -->
    <sethtmlpagefooter name="custom-footer" page="O" value="on" show-this-page="1" />
</body>
</html>
