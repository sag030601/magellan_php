@extends('layouts/app')

@section('title', 'Update Candidate')
@section('content')
<!-- Page Heading -->
<style>
    .form-wrapper {
        max-height: 85vh;
        overflow-y: auto;
        padding-right: 10px;
    }

    .form-group {
        margin-bottom: 0.5rem;
    }

    .form-control,
    select,
    label {
        font-size: 0.85rem;
        padding: 0.4rem 0.5rem;
    }

    .btn {
        font-size: 0.9rem;
        padding: 0.4rem 1rem;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid rgb(0, 26, 255) !important;
        min-height: 40px;
        min-width: 140px;
    }

    .table thead th {
        background-color: #4e73df;
        text-transform: uppercase;
        text-align: center;
        color: #ffffff;
        font-weight: 800;
    }

    .table td {
        vertical-align: middle;
        height: 20px;
        border-color: lightskyblue;
        color: #000;
        font-weight: 800;
    }

    .nav-tabs .nav-link.active {
        color: #0d6efd;
        /* Bootstrap primary blue */
    }

    .tabs-wrapper {
        overflow-x: visible;
    }

    .custom-tabs-wrapper .custom-nav-tabs {
        background-color: #4e73df;
        border-bottom: none;
    }

    /* All tab links */
    .custom-tabs-wrapper .custom-nav-tabs .custom-nav-link {
        color: white !important;
        border: none;
        border-radius: 0;
    }

    /* Hover effect */
    .custom-tabs-wrapper .custom-nav-tabs .custom-nav-link:hover {
        background-color: #3c5ecb;
        color: white !important;
    }

    /* Active tab */
    .custom-tabs-wrapper .custom-nav-tabs .custom-nav-link.active {
        font-weight: bold;
        background-color: #4e73df;
        border-bottom: 3px solid white;
        color: white !important;
    }

    .vessel-type-select {
        font-size: 12px;
        overflow-y: auto;
        /* Scrollbar if needed */
        min-height: 50px;
        /* Adjust based on size attribute */
        max-height: 60px;
        /* Prevent expansion */
    }

    @media (max-width: 768px) {
        .custom-scroll-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    }

    @media (max-width: 1440px) {
        .tabs-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    }

    .modal-compact {
        font-size: 12px;
        /* smaller font overall */
    }

    .modal-compact table th,
    .modal-compact table td {
        padding: 4px 6px;
        /* compact table cells */
    }

    /* Tab content area - consistent scroll and spacing */
    .tab-content .tab-pane {
        padding-top: 0.75rem;
    }
    .tab-content .form-wrapper {
        max-height: 75vh;
        overflow-y: auto;
        padding-right: 8px;
    }
    /* Sub-nav for tabs (Basic: Address/Nok/Additional; Documents: Passport/CDC/...) */
    .tab-sub-nav {
        background: #f8f9fc;
        border-radius: 0.35rem;
        padding: 0.35rem 0.5rem;
        margin-bottom: 1rem;
        border: 1px solid #e3e6f0;
    }
    .tab-sub-nav .nav-link {
        color: #4e73df;
        font-weight: 600;
        border-radius: 0.35rem;
        padding: 0.4rem 0.75rem;
        margin-right: 0.25rem;
    }
    .tab-sub-nav .nav-link:hover {
        background: #eaecf4;
        color: #2e59d9;
    }
    .tab-sub-nav .nav-link.active {
        background: #4e73df;
        color: #fff !important;
    }
    /* Section header for tab panes */
    .tab-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e3e6f0;
    }
    .tab-section-header h6 {
        margin: 0;
        font-weight: 700;
        color: #2e59d9;
    }
</style>
<div class="card shadow">
    <div class="card-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive custom-scroll-wrapper">
                        <table class="table table-bordered table-sm m-0" style="font-size: 10px; table-layout: fixed; width: 100%;">
                            <tbody>
                                <tr>
                                    <td><strong class="text-dark fw-bolder" style="font-weight: 1000;">SURNAME</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ strtoupper($data['candidate']['surname'] ?? '-') }}</strong></td>

                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">NAME</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ strtoupper($data['candidate']['given_name'] ?? '-') }}</strong></td>

                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">MIDDLE NAME</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ strtoupper($data['candidate']['middle_name'] ?? '-') }}</strong></td>

                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">RANK</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ strtoupper($data['candidate']['rank']['name'] ?? '-') }}</strong></td>

                                    <td rowspan="6" class="text-center align-top" style="width: 110px;">
                                        @if ($data['candidate']['photo_upload'])
                                        <img src="{{ url('storage/' . str_replace('public/', '', $data['candidate']['photo_upload'] ?? 'default.png')) }}"
                                            alt="Profile Photo"
                                            class="img-thumbnail mt-2"
                                            style="max-width: 90px; max-height: 110px; object-fit: cover;">
                                        @elseif(isset($seafarersDocs))
                                        @foreach ($seafarersDocs as $seafarersDoc)
                                        @if ($seafarersDoc->document_name === 'Photo')
                                        <img src="{{ url('storage/' . str_replace('public/', '', $seafarersDoc->file_path ?? 'default.png')) }}"
                                            alt="Profile Photo"
                                            class="img-thumbnail mt-2"
                                            style="max-width: 90px; max-height: 110px; object-fit: cover;">
                                        @break {{-- Stop after first matching image --}}
                                        @endif
                                        @endforeach
                                        @else
                                        <img src="{{ url('storage/default.png') }}" alt="Profile Photo"
                                            class="img-thumbnail mt-2"
                                            style="max-width: 90px; max-height: 110px; object-fit: cover;">
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">D.O.B</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">
                                            {{ $data['candidate']['date_of_birth'] ? date('d-m-Y', strtotime($data['candidate']['date_of_birth'])) : '-' }}
                                        </strong></td>

                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">PLACE OF BIRTH</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">
                                            {{ strtoupper($data['candidate']['place_of_birth'] ?? '-') }}
                                        </strong></td>

                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">NATIONALITY</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">
                                            {{ strtoupper($data['candidate']['nationality']['name'] ?? '-') }}
                                        </strong></td>

                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">RELIGION</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">
                                            {{ strtoupper($data['candidate']['religion'] ?? '-') }}
                                        </strong></td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">VESSEL TYPE</strong></td>
                                    <td>
                                        <strong style="color: #000; font-weight: 800;"
                                            title="{{ $vesselTypes ? implode(', ', $vesselTypes) : '-' }}">
                                            {{ $vesselTypes ? \Illuminate\Support\Str::limit(implode(', ', $vesselTypes), 17) : '-' }}
                                        </strong>
                                    </td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">COC GRADE</strong></td>
                                    <td>
                                        <strong
                                            style="color: #000; font-weight: 800; display: inline-block; max-width: 120px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                            title="{{ strtoupper(str_replace('_', ' ', $licences->first()?->capacity ?? '')) }}">
                                            {{$licences->first()?->capacity ?  strtoupper(str_replace('_', ' ', $licences->first()?->capacity ?? '')) : '' }}
                                        </strong>
                                    </td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">GENDER</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ strtoupper($data['candidate']['gender']  ?? '-' ) }}</strong></td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">MARITAL STATUS</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ strtoupper($data['candidate']['marital_status']  ?? '-' ) }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">PASSPORT</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ strtoupper($data['candidate']['passport_number']  ?? '-' ) }}</strong></td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">ISSUE DATE</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{$data['candidate']['passport_issue_date'] ? date('d-m-Y', strtotime($data['candidate']['passport_issue_date'])) : '-' }}</strong></td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">EXPIRE DATE</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ $data['candidate']['passport_expiry_date'] ? date('d-m-Y', strtotime($data['candidate']['passport_expiry_date'])) : '-' }}</strong></td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">STATUS</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">
                                            @if ($data['candidate']['availabilityStatus']['name'] === 'On-Leave')
                                            ON-LEAVE
                                            <span class="badge text-danger">
                                                <i class="fa-solid fa-ship fa-2x text-danger"></i>
                                            </span>
                                            @elseif ($data['candidate']['availabilityStatus']['name'] === 'On-board with us')
                                            ON-BOARD WITH US
                                            <span class="badge text-success">
                                                <i class="fa-solid fa-ship fa-2x text-success"></i>
                                            </span>
                                            @else
                                            {{ $data['candidate']['availabilityStatus']['name'] ?? '' }}
                                            @endif
                                        </strong></td>
                                </tr>
                                <tr>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">CDC</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ $data['candidate']['cdc_number'] ?? '-' }}</strong></td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">ISSUE DATE</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ $data['candidate']['cdc_issue_date'] ? date('d-m-Y', strtotime($data['candidate']['cdc_issue_date'])) : '-' }}</strong></td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">EXPIRE DATE</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ $data['candidate']['cdc_expiry_date'] ? date('d-m-Y', strtotime($data['candidate']['cdc_expiry_date'])) : '-' }}</strong></td>
                                    <td><strong class="text-dark fw-bold" style="font-weight: 1000;">FOLLOW UP DATE</strong></td>
                                    <td><strong style="color: #000; font-weight: 800;">{{ $data['candidate']['followup_date'] ? date('d-m-Y', strtotime($data['candidate']['followup_date'])) : '-' }}</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="dropdown float-right mt-1 ml-2">
            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="downloadMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Download
            </button>
            <div class="dropdown-menu" aria-labelledby="downloadMenuButton">
                <a class="dropdown-item" href="{{ route('export.checkListCsv', $data['candidate']['id']) }}">
                    Check List CV
                </a>
                <a class="dropdown-item" href="{{ route('export.exportAramco', $data['candidate']['id']) }}">
                    Check List CSV
                </a>
                <a class="dropdown-item" href="{{ route('export.crewApplication', $data['candidate']['id']) }}">
                    Crew Application Form
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if(empty($data['candidate']))
        <p>Candidate does not exist</p>
        @else
        <div class="custom-tabs-wrapper">
            <ul class="nav custom-nav-tabs d-flex flex-row flex-nowrap justify-content-start" id="myTab" role="tablist" style="white-space: nowrap;">
                <li class="nav-item">
                    <a class="custom-nav-link active px-3 py-1 small" id="basic_details-tab" data-toggle="tab" href="#basic_details" role="tab" aria-controls="basic_details" aria-selected="true"><strong>Basic</strong></a>
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="seafarers_documents-tab" data-toggle="tab" href="#seafarers_documents" role="tab" aria-controls="seafarers_documents" aria-selected="false"><strong>Documents</strong></a>
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="record-of-sea-services-tab" data-toggle="tab" href="#record-of-sea-services" role="tab" aria-controls="record-of-sea-services" aria-selected="false"><strong>Services</strong></a>
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="planings-tab" data-toggle="tab" href="#planings" role="tab" aria-controls="planings" aria-selected="false"><strong>Proposal</strong></a>
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="contract" data-toggle="tab" href="#contract" role="tab" aria-controls="contract" aria-selected="false"><strong>Contract</strong></a>
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="pre-joining-medicals-tab" data-toggle="tab" href="#pre-joining-medicals" role="tab" aria-controls="pre-joining-medicals" aria-selected="false"><strong>Medicals</strong></a>
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="flag-state-crew-documents-tab" data-toggle="tab" href="#flag-state-crew-documents" role="tab" aria-controls="flag-state-crew-documents" aria-selected="false"><strong>Flag state doc</strong></a>
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="pre-joining-travel-documents-tab" data-toggle="tab" href="#pre-joining-travel-documents" role="tab" aria-controls="pre-joining-travel-documents" aria-selected="false"><strong>Pre Joining</strong></a>
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="post-sign-on-documents-tab" data-toggle="tab" href="#post-sign-on-documents" role="tab" aria-controls="post-sign-on-documents" aria-selected="false"><strong>Sign On</strong></a>
                </li>
                <li class="nav-item">
                    @php
                    $signOffDue = $dueDate?->sign_off_due ? date('Y-m-d', strtotime($dueDate->sign_off_due)) : null;
                    $today = now();
                    @endphp
                    @if ($signOffDue && $signOffDue > $today && auth()->user()->role == "user" && $data['candidate']['availabilityStatus']['name'] === 'On-board with us')
                    <a class="custom-nav-link px-2 py-1 small text-muted disabled"
                        id="post-sign-off-documents-tab" href="javascript:void(0)"
                        role="tab" aria-controls="post-sign-off-documents" aria-selected="false"
                        style="pointer-events: none; opacity: 0.5;">
                        <strong>Sign Off</strong>
                    </a>
                    @else
                    <a class="custom-nav-link px-2 py-1 small" id="post-sign-off-documents-tab"
                        data-toggle="tab" href="#post-sign-off-documents"
                        role="tab" aria-controls="post-sign-off-documents" aria-selected="false">
                        <strong>Sign Off</strong>
                    </a>
                    @endif
                </li>
                <li class="nav-item">
                    <a class="custom-nav-link px-2 py-1 small" id="remarks-tab" data-toggle="tab" href="#remarks" role="tab" aria-controls="remarks" aria-selected="false"><strong>Communication</strong></a>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="basic_details" role="tabpanel" aria-labelledby="basic_details-tab">
                <div class="d-flex justify-content-start nav tab-sub-nav" role="tablist">
                    <a class="nav-link px-2 py-1 small active" id="AddressButton" role="tab" type="button"><strong>Address</strong></a>
                    <a class="nav-link px-2 py-1 small" id="NokButton" role="tab" type="button"><strong>Nok</strong></a>
                    <a class="nav-link px-2 py-1 small" id="AdditionalInfoButton" role="tab" type="button"><strong>Additional Info</strong></a>
                </div>
                <script>
                    const tabIds = [
                        'AddressButton',
                        'NokButton',
                        'AdditionalInfoButton',
                        'PassportButton',
                        'CdcButton',
                        'LicenceButton',
                        'VisaButton',
                        'EducationDocumnetsButton'
                    ];

                    tabIds.forEach(id => {
                        const tab = document.getElementById(id);
                        if (tab) {
                            tab.addEventListener('click', () => {
                                tabIds.forEach(otherId => {
                                    const otherTab = document.getElementById(otherId);
                                    if (otherTab) {
                                        otherTab.classList.remove('active');
                                    }
                                });
                                tab.classList.add('active');
                            });
                        }
                    });
                </script>
                <div>
                    <div class="form-wrapper" id="BasicDetail">
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <form method="POST" action="{{ route('candidate.edit', $data['candidate']['id']) }}" enctype="multipart/form-data" autocomplete="off">
                            @csrf
                            @method('POST')

                            <div class="container-fluid p-1" style="max-height: 85vh; overflow-y: auto;">
                                {{-- Row 1 --}}
                                <div class="form-row small"> <!-- Small text for entire row -->
                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">SURNAME</label>
                                        <input name="surname" type="text" id="Surname" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" value="{{ strtoupper($data['candidate']['surname']) ?? ''}}" readonly style="height: 24px; font-size: 12px;">
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 140px;">
                                        <label class="small text-dark fw-bold mb-1">GIVEN NAME</label>
                                        <input name="given_name" type="text" id="GivenName" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" value="{{ strtoupper($data['candidate']['given_name'] ?? '') }}" readonly style="height: 24px; font-size: 12px;">
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 140px;">
                                        <label class="small text-dark fw-bold mb-1">MIDDLE NAME</label>
                                        <input name="middle_name" type="text" id="MiddleName" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" value="{{ strtoupper($data['candidate']['middle_name'] ?? '') }}" readonly style="height: 24px; font-size: 12px;">
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 140px;">
                                        <label class="small text-dark fw-bold mb-1">RANK</label>
                                        <select name="rank" id="Rank" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" disabled style="height: 24px; font-size: 12px;">
                                            <option value="">Select Rank</option>
                                            @foreach ($ranks as $rank)
                                            <option value="{{ $rank->id }}" {{ $data['candidate']['rank_id'] == $rank->id ? 'selected' : '' }}>{{ $rank->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    @php
                                    $selected = explode(',', $data['candidate']['vessel_type_id']);
                                    $selectedNames = collect($vesselType)
                                    ->whereIn('id', $selected)
                                    ->pluck('name')
                                    ->implode(', ');
                                    @endphp
                                    <div class="form-group col-md-2" style="max-width: 140px;">
                                        <label class="small text-dark fw-bold mb-1">VESSEL TYPE</label>
                                        <input type="text"
                                            style="height: 24px; font-size: 12px;"
                                            id="vesselTypeDisplay"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            disabled
                                            placeholder="Select..."
                                            data-toggle="modal"
                                            value="{{ $selectedNames }}"
                                            data-target="#vesselTypeModal">
                                        <input type="hidden" name="vessel_type[]" id="vesselTypeHidden">
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 140px;">
                                        <label class="small text-dark fw-bold mb-1">DATE OF BIRTH</label>
                                        <input name="date_of_birth" type="date" id="Dob" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" value="{{ $data['candidate']['date_of_birth'] }}" readonly style="height: 24px; font-size: 12px;" required>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 140px;">
                                        <label class="small text-dark fw-bold mb-1">PLACE OF BIRTH</label>
                                        <input name="place_of_birth" type="text" id="PlaceOfBirth" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" value="{{ strtoupper($data['candidate']['place_of_birth'] ?? '') }}" readonly style="height: 24px; font-size: 12px;">
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">NATIONALITY</label>
                                        <select name="nationality" id="Nationality" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" disabled style="height: 24px; font-size: 12px;">
                                            <option value="">Select Nationality</option>
                                            @foreach ($countries as $country)
                                            <option value="{{ $country['id'] }}" {{ $data['candidate']['nationality_id'] == $country['id'] ? 'selected' : '' }}>{{ $country['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- Row 2 --}}
                                <div class="form-row small" style="font-size: 12px;">

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1" for="Religion">RELIGION</label>
                                        <select name="religion" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" id="Religion" disabled style="height: 24px; font-size: 12px;">
                                            <option value="">Select Religion</option>
                                            <option value="hindu" {{ old('religion', $data['candidate']['religion']) == 'hindu' ? 'selected' : '' }}>HINDU</option>
                                            <option value="muslim" {{ old('religion', $data['candidate']['religion']) == 'muslim' ? 'selected' : '' }}>MUSLIM</option>
                                            <option value="christian" {{ old('religion', $data['candidate']['religion']) == 'christian' ? 'selected' : '' }}>CHRISTIAN</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">GENDER</label>
                                        <select name="gender" id="Gender" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" disabled style="height: 24px; font-size: 12px;">
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ $data['candidate']['gender'] == 'male' ? 'selected' : '' }}>MALE</option>
                                            <option value="female" {{ $data['candidate']['gender'] == 'female' ? 'selected' : '' }}>FEMALE</option>
                                            <option value="other" {{ $data['candidate']['gender'] == 'other' ? 'selected' : '' }}>OTHER</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1" for="MaritalStatus">MARITAL STATUS</label>
                                        <select name="marital_status" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" id="MaritalStatus" disabled style="height: 24px; font-size: 12px;">
                                            <option value="">Select Marital Status</option>
                                            <option value="married" {{ old('marital_status', $data['candidate']['marital_status']) == 'married' ? 'selected' : '' }}>MARRIED</option>
                                            <option value="single" {{ old('marital_status', $data['candidate']['marital_status']) == 'single' ? 'selected' : '' }}>SINGLE</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1" for="License" style="white-space: nowrap;">LICENSE AUTHORITY</label>
                                        <select name="license" id="License" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" style="height: 24px; font-size: 12px;" disabled>
                                            <option value="">Select License Authority</option>
                                            @foreach ($countries as $country)
                                            <option value="{{ $country['id'] }}"
                                                {{ (old('license', $data['candidate']['license'] ?? '') == $country['id']) ? 'selected' : '' }}>
                                                {{ $country['name'] }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">PASSPORT NUMBER</label>
                                        <input name="passport_number" id="passportNumber" type="textdd"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" value="{{ $data['candidate']['passport_number'] }}" readonly required>
                                        @error('passport_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">PASSPORT ISSUE</label>
                                        <input name="passport_issue_date" id="passportIssueDate" type="date"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" value="{{ $data['candidate']['passport_issue_date'] }}" readonly>
                                    </div>
                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">PASSPORT EXPIRY</label>
                                        <input name="passport_expiry_date" id="passportExpiryDate" type="date"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" value="{{ $data['candidate']['passport_expiry_date'] }}" readonly>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;" s>
                                        <label class="small text-dark fw-bold mb-1">CDC NUMBER</label>
                                        <input name="cdc_number" id="cdcNumber" type="text"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" value="{{ $data['candidate']['cdc_number'] }}" required readonly>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">CDC ISSUE DATE</label>
                                        <input name="cdc_issue_date" id="cdcIssueDate" type="date"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" value="{{ $data['candidate']['cdc_issue_date'] }}" readonly>
                                    </div>
                                </div>

                                <div class="form-row small" style="font-size: 12px;">
                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small mb-1 text-dark fw-bold">CDC EXPIRY DATE</label>
                                        <input name="cdc_expiry_date" id="cdcExpiryDate" type="date"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" value="{{ $data['candidate']['cdc_expiry_date'] }}" readonly>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small mb-1 text-dark fw-bold">INDOS NUMBER</label>
                                        <input name="indos_number" id="indos_number" type="text"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" value="{{ $data['candidate']['indos_number'] }}" required readonly>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">STATUS</label>
                                        <select name="availability_status" id="AvailabilityStatus"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" disabled>
                                            <option value="">Select Status</option>
                                            @foreach ($availabilityStatus as $status)
                                            <option value="{{ $status['id'] }}" {{ $data['candidate']['availability_status_id'] == $status['id'] ? 'selected' : '' }}>
                                                {{ $status['name'] }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-2" style="max-width: 120px;">
                                        <label for="AvailabilityDate" class="small mb-1 text-dark fw-bold">AVAILABILITY DATE</label>
                                        <input name="availability_date" style="height: 24px; font-size: 12px;" type="date" class="form-control @error('availability_date') is-invalid @enderror" id="AvailabilityDate" value="{{ $data['candidate']['availability_date'] }}" readonly required>
                                        @error('availability_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small text-dark fw-bold mb-1">ARAMCO CHARTAR</label>
                                        <select name="aramco_charter" id="AramcoCharter" class="form-control form-control-sm py-0 px-1 text-dark fw-bold" disabled style="height: 24px; font-size: 12px;" required>
                                            <option value="">Select Aramco Charter</option>
                                            <option value="yes" {{ $data['candidate']['aramco_charter'] == 'yes' ? 'selected' : '' }}>YES</option>
                                            <option value="no" {{ $data['candidate']['aramco_charter'] == 'no' ? 'selected' : '' }}>NO</option>
                                        </select>
                                    </div>

                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small mb-1 text-dark fw-bold">FOLLOW-UP DATE</label>
                                        <input name="followup_date" id="followUpDate" type="date"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" value="{{ $data['candidate']['followup_date'] }}" readonly>
                                    </div>
                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small mb-1 text-dark fw-bold">PHOTO</label>
                                        <input name="photo_upload" id="photoUpload" type="file"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" readonly>
                                        @if ($data['candidate']['photo_upload'])
                                        <a href="{{ url(str_replace('public/', 'storage/', $data['candidate']['photo_upload'])) }}" target="_blank">View</a>
                                        @endif
                                    </div>
                                    <div class="form-group col-md-2" style="max-width: 120px;">
                                        <label class="small mb-1 text-dark fw-bold">CV</label>
                                        <input name="cv_upload" id="cvUpload" type="file"
                                            class="form-control form-control-sm py-0 px-1 text-dark fw-bold"
                                            style="height: 24px; font-size: 12px;" readonly>
                                        @if ($data['candidate']['cv_upload_path'])
                                        <a href="{{ url(str_replace('public/', 'storage/', $data['candidate']['cv_upload_path'])) }}" target="_blank">View</a>
                                        @endif
                                    </div>

                                    <div class="modal fade" id="vesselTypeModal" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content">
                                                <div class="modal-header py-2">
                                                    <h6 class="modal-title">Select Vessel Types</h6>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body p-2" style="max-height:200px; overflow-y:auto;">
                                                    @php $selected = explode(',', $data['candidate']['vessel_type_id']) @endphp
                                                    @foreach ($vesselType as $type)
                                                    <div class="form-check">
                                                        <input class="form-check-input vessel-type-option"
                                                            type="checkbox"
                                                            value="{{ $type['id'] }}"
                                                            {{ in_array($type['id'], $selected) ? 'checked' : '' }}>
                                                        <label class="form-check-label">{{ $type['name'] }}</label>
                                                    </div>
                                                    @endforeach
                                                </div>
                                                <div class="modal-footer py-1">
                                                    <button type="button" class="btn btn-sm btn-primary" id="saveVesselType">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">

                                <div class="form-group mt-1">
                                    <button type="submit" id="basicDetailButton" class="btn btn-primary btn-sm" disabled>Update Candidate</button>
                                    <a href="#" id="editButton" title="Edit">
                                        <img src="{{ url('img/icons/edit.png') }}" alt="Edit" style="width: 25px; height: 25px;">
                                    </a>
                                </div>
                            </div>
                        </form>
                        <script>
                            document.getElementById('saveVesselType').addEventListener('click', function() {
                                let selectedValues = [];
                                let selectedLabels = [];

                                document.querySelectorAll('.vessel-type-option:checked').forEach(el => {
                                    selectedValues.push(el.value);
                                    selectedLabels.push(el.nextElementSibling.innerText);
                                });

                                document.getElementById('vesselTypeHidden').value = selectedValues.join(',');
                                document.getElementById('vesselTypeDisplay').value = selectedLabels.join(', ');

                                $('#vesselTypeModal').modal('hide');
                            });
                        </script>
                        <div class="form-row">
                            <div class="form-group col-12">
                                <small>Candidate ID: <strong>{{ $data['candidate']['id'] }}</strong> </small><br>
                                @if($added_by)
                                <small>Added by <strong>{{$added_by->fname}} {{$added_by->lname}}</strong> on {{Carbon\Carbon::parse($data['candidate']['created_at'])->setTimezone('Asia/Kolkata')->format('M j, Y, g:i a')}}</small><br>
                                @else
                                <small>Created at: {{Carbon\Carbon::parse($data['candidate']['created_at'])->setTimezone('Asia/Kolkata')->format('M j, Y, g:i a')}}</small><br>
                                @endif

                                @if($edited_by)
                                <small>Edited by <strong>{{$edited_by->fname}} {{$edited_by->lname}}</strong> on {{Carbon\Carbon::parse($data['candidate']['updated_at'])->setTimezone('Asia/Kolkata')->format('M j, Y, g:i a')}}</small><br>
                                @else
                                <small>Last updated at: {{Carbon\Carbon::parse($data['candidate']['updated_at'])->setTimezone('Asia/Kolkata')->format('M j, Y, g:i a')}}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div id="AddressDetail" hidden>
                        @if(!$data['candidate']['state_id'] || $data['candidate']['email_id'])
                        <div class="d-flex justify-content-end mb-2">
                            <a href="#" title="Add/Edit Address"
                                data-toggle="modal"
                                data-target="#addressModal"
                                onclick="populateAddressModal('', '', '', '', '', '', '', '', '', '', '', '')">
                                <img src="{{ url('img/icons/plus.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                            </a>
                        </div>
                        @else
                        <div class="d-flex justify-content-end mb-2">
                            <a href="#" title="Add/Edit Address"
                                data-toggle="modal"
                                data-target="#addressModal"
                                onclick="populateAddressModal('', '', '', '', '', '', '', '', '', '', '', '')">
                                <img src="{{ url('img/icons/edit.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                            </a>
                        </div>
                        @endif
                        @if($data['candidate']['state_id'] || $data['candidate']['email_id'])
                        <table class="table table-bordered table-sm" style="font-size: 12px; width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background-color: #f2f2f2; text-align: center;">
                                    <th colspan="2" style="font-weight: bold; font-size: 13px;">ADDRESS DETAIL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="width: 30%; font-weight: bold; background-color: #e6f7ff;">HOUSE/FLAT NO</td>
                                    <td style="width: 70%; background-color: #f9f9f9;">{{ $data['candidate']['house_no'] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">BUILDING NAME</td>
                                    <td style="background-color: #f9f9f9;">{{ isset($data['candidate']['building_name']) ? strtoupper($data['candidate']['building_name']) : '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">STREET / ROAD / AREA</td>
                                    <td style="background-color: #f9f9f9;">{{ isset($data['candidate']['residence_address']) ? strtoupper($data['candidate']['residence_address']) : '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">STATE</td>
                                    <td style="background-color: #f9f9f9;">{{ isset($data['candidate']['state']['name']) ? strtoupper($data['candidate']['state']['name']) : '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">PROVINCE</td>
                                    <td style="background-color: #f9f9f9;">{{ isset($data['candidate']['province']) ? strtoupper($data['candidate']['province']) : '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">COUNTRY</td>
                                    <td style="background-color: #f9f9f9;">{{ isset($data['candidate']['country']['name']) ? strtoupper($data['candidate']['country']['name']) : '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">EMAIL</td>
                                    <td style="background-color: #f9f9f9;">{{ $data['candidate']['email_id'] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">CONTACT NO 1</td>
                                    <td style="background-color: #f9f9f9;">{{ $data['candidate']['contact_no_1'] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">CONTACT NO 2</td>
                                    <td style="background-color: #f9f9f9;">{{ $data['candidate']['contact_no_2'] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">NEAREST DOMESTIC AIRPORT</td>
                                    <td style="background-color: #f9f9f9;">{{ $data['candidate']['domestic_airport'] ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: bold; background-color: #e6f7ff;">NEAREST INTERNATIONAL AIRPORT</td>
                                    <td style="background-color: #f9f9f9;">{{ isset($data['candidate']['international_airport']) ? strtoupper($data['candidate']['international_airport']) : '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                        @endif
                        <!-- Modal -->
                        <div class="modal fade" id="addressModal" tabindex="-1" role="dialog" aria-labelledby="addressModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <form method="POST" action="{{ route('candidate.saveAddress') }}">
                                    @csrf
                                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="addressModalLabel">Add / Edit Address</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span>&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body row">
                                            <div class="form-group col-md-6">
                                                <label>House/Flat No</label>
                                                <input type="text" class="form-control" name="house_no" value="{{ $data['candidate']['house_no'] }}" id="modal_house_no">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Building Name</label>
                                                <input type="text" class="form-control" name="building_name" value="{{ $data['candidate']['building_name'] }}" id="modal_building_name">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Street / Area</label>
                                                <input type="text" class="form-control" name="residence_address" value="{{ $data['candidate']['residence_address'] }}" id="modal_street_area">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Country</label>
                                                <select name="country_id" id="country_id" class="form-control">
                                                    <option value="">Select Country</option>
                                                    @foreach ($countries as $country)
                                                    <option value="{{ $country['id'] }}"
                                                        {{ old('country_id', $data['candidate']['country_id']) == $country['id'] ? 'selected' : '' }}>
                                                        {{ $country['name'] }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>State</label>
                                                <select name="state_id" id="state_id" class="form-control">
                                                    <option value="">Select State</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>City</label>
                                                <select name="city_id" id="city_id" class="form-control">
                                                    <option value="">Select City</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Nearest Domestic Airport</label>
                                                <input type="text" class="form-control" name="domestic_airport" value="{{ $data['candidate']['domestic_airport'] }}" id="modal_domestic_airport">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Nearest International Airport</label>
                                                <input type="text" class="form-control" name="international_airport" value="{{ $data['candidate']['international_airport'] }}" id="modal_international_airport">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Email</label>
                                                <input type="email" class="form-control" name="email_id" value="{{ $data['candidate']['email_id'] }}" id="modal_email" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Contact No 1</label>
                                                <input type="text" class="form-control" name="contact_no_1" value="{{ $data['candidate']['contact_no_1'] }}" id="modal_contact1">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Contact No 2</label>
                                                <input type="text" class="form-control" name="contact_no_2" value="{{ $data['candidate']['contact_no_2'] }}" id="modal_contact2">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Province</label>
                                                <input type="text" class="form-control" name="province" value="{{ $data['candidate']['province'] }}" id="modal_contact2">
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <script>
                            function populateAddressModal(candidateId = '', houseNo = '', buildingName = '', streetArea = '', state = '', country = '', city = '', domesticAirport = '', internationalAirport = '', email = '', contact1 = '', contact2 = '') {
                                document.getElementById('modal_candidate_id').value = candidateId;
                                document.getElementById('modal_house_no').value = houseNo;
                                document.getElementById('modal_building_name').value = buildingName;
                                document.getElementById('modal_street_area').value = streetArea;
                                document.getElementById('modal_state').value = state;
                                document.getElementById('modal_country').value = country;
                                document.getElementById('modal_city').value = city;
                                document.getElementById('modal_domestic_airport').value = domesticAirport;
                                document.getElementById('modal_international_airport').value = internationalAirport;
                                document.getElementById('modal_email').value = email;
                                document.getElementById('modal_contact1').value = contact1;
                                document.getElementById('modal_contact2').value = contact2;
                            }
                        </script>
                    </div>
                    <div id="NokDetail" hidden>
                        <div class="d-flex justify-content-end mb-2">
                            <button name="add-new-nok-docs"
                                class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i
                                    class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                        </div>
                        <form class="needs-validation" enctype="multipart/form-data" name="form-nok-docs" method="POST" id="nokDocs"
                            autocomplete="off" onsubmit="return false;" novalidate>

                            @if(!empty($nokDocs))
                            <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;" id="nok_docs">
                                <thead>
                                    <tr>
                                        <th class="small" style="width: 12%;">NAME</th>
                                        <th class="small" style="width: 10%;">RELATIONSHIP</th>
                                        <th class="small" style="width: 8%;">GENDER</th>
                                        <th class="small" style="width: 8%;">NOK</th>
                                        <th class="small" style="width: 15%;">BENEFICIARY IN CASE OF DEATH</th>
                                        <th class="small" style="width: 15%;">CONTACT IN CASE OF EMERGENCY</th>
                                        <th class="small" style="width: 10%;">CONTACT</th>
                                        <th class="small" style="width: 10%;">D.O.B</th>
                                        <th class="small" style="width: 12%;">REMARK</th>
                                        <th class="small" style="width: 12%;">NOK DOC</th>
                                        <th class="small" style="width: 12%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($nokDocs as $nokDoc)
                                    <tr>
                                        <td class="small">{{ isset($nokDoc->name) ? strtoupper($nokDoc->name) : '' }}</td>
                                        <td class="small">{{ $nokDoc->nomineeRelationship->relationship ??  ''}}</td>
                                        <td class="small">{{ isset($nokDoc->gender) ? strtoupper($nokDoc->gender) : '' }}</td>
                                        <td class="small">{{ isset($nokDoc->nok) ? strtoupper($nokDoc->nok) : '' }}</td>
                                        <td class="small">{{ isset($nokDoc->beneficiary) ? strtoupper($nokDoc->beneficiary) : '' }}</td>
                                        <td class="small">{{ $nokDoc->emergency_contact ?? '' }}</td>
                                        <td class="small">{{ $nokDoc->contact_number ?? '' }}</td>
                                        <td class="small">{{ !empty($nokDoc->dob) ? date('d-m-Y', strtotime($nokDoc->dob)) : '' }}</td>
                                        <td class="small">{{ isset($nokDoc->remark) ? strtoupper($nokDoc->remark) : '' }}</td>
                                        <td class="small">
                                            @if ($nokDoc->file_path)
                                            <a href="{{ url('storage/' . $nokDoc->file_path) }}" target="_blank">View</a>
                                            @endif
                                        </td>
                                        <td class="small"><a class="delete-nok-docs text-danger" style="cursor: pointer;" data-id="{{$nokDoc->id}}">Delete</a> |
                                            <a class="edit-nok-docs text-primary"
                                                style="cursor: pointer;"
                                                data-id="{{$nokDoc->id}}"
                                                data-relationship_id="{{$nokDoc->relationship_id}}"
                                                data-gender="{{$nokDoc->gender}}"
                                                data-nok="{{$nokDoc->nok}}"
                                                data-beneficiary="{{$nokDoc->beneficiary}}"
                                                data-name="{{$nokDoc->name}}"
                                                data-remark="{{$nokDoc->remark}}"
                                                data-dob="{{date('d-m-Y', strtotime($nokDoc->dob))}}"
                                                data-emergency_contact="{{$nokDoc->emergency_contact}}"
                                                data-contact_number="{{$nokDoc->contact_number}}">Edit</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div id="NokDocsList"></div>
                            @endif
                            <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                        </form>

                        <!-- Modal -->

                        <div class="modal fade" id="nokModal" tabindex="-1" role="dialog" aria-labelledby="nokModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <form method="POST" action="{{ route('candidate.saveNok') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="nokModalLabel">Add / Edit Nok</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span>&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body row">
                                            <div class="form-group col-md-6">
                                                <label>NAME</label>
                                                <input type="text" class="form-control" name="nok_name" value="{{$data['candidate']['nok_name']}}">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>RELATIONSHIP</label>
                                                <input type="text" class="form-control" name="nok_relationship" value="{{$data['candidate']['nok_relationship']}}">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="modal_nok">NOK</label>
                                                <select class="form-control" name="nok">
                                                    <option value="">-- Select --</option>
                                                    <option value="Yes" {{ ($data['candidate']['nok'] ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                    <option value="No" {{ ($data['candidate']['nok'] ?? '') == 'No' ? 'selected' : '' }}>No</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>BENEFICIARY IN CASE OF DEATH</label>
                                                <input type="text" class="form-control" name="nok_beneficiary" value="{{$data['candidate']['nok_beneficiary']}}">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>CONTACT IN CASE OF EMERGENCY</label>
                                                <select name="nok_emergency_contact" class="form-control">
                                                    <option value="">Select</option>
                                                    <option value="yes" {{ $data['candidate']['nok_emergency_contact'] == 'yes' ? 'selected' : '' }}>Yes</option>
                                                    <option value="no" {{ $data['candidate']['nok_emergency_contact'] == 'no' ? 'selected' : '' }}>No</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>CONTACT</label>
                                                <input type="text" class="form-control" name="nok_contact_number" value="{{$data['candidate']['nok_contact_number']}}">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>D.O.B</label>
                                                <input type="date" class="form-control" name="nok_dob" value="{{$data['candidate']['nok_dob']}}">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>GENDER</label>
                                                <select name="nok_gender" class="form-control" id="modal_nok_gender">
                                                    <option value="">Select Gender</option>
                                                    <option value="male" {{ $data['candidate']['nok_gender'] == 'male' ? 'selected' : '' }}>Male</option>
                                                    <option value="female" {{ $data['candidate']['nok_gender'] == 'female' ? 'selected' : '' }}>Female</option>
                                                    <option value="other" {{ $data['candidate']['nok_gender'] == 'other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>REMARK</label>
                                                <input type="text" class="form-control" name="nok_remark" value="{{$data['candidate']['nok_remark']}}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="modal_nok_upload">Upload File</label>
                                                <input type="file" class="form-control" name="nok_upload">
                                                @if(!empty($data['candidate']['nok_upload']))
                                                <small>Current: <a href="{{ url('storage/'.$data['candidate']['nok_upload']) }}" target="_blank">View</a></small>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <script>
                            function populateNokModal(
                                candidateId = '',
                                nokName = '',
                                nokRelationship = '',
                                nok = '',
                                beneficiary = '',
                                emergencyContact = '',
                                contact = '',
                                dob = '',
                                remark = ''
                            ) {
                                document.querySelector('input[name="candidate_id"]').value = candidateId;
                                document.getElementById('modal_nok_name').value = "";
                                document.getElementById('modal_nok_relationship').value = "";
                                document.getElementById('modal_nok').value = nok;
                                document.getElementById('modal_nok_beneficiary').value = "";
                                document.getElementById('modal_nok_emergency_contact').value = "";
                                document.getElementById('modal_nok_contact_number').value = "";
                                document.getElementById('modal_nok_dob').value = dob;
                                document.getElementById('modal_nok_remark').value = remark;
                            }
                        </script>
                    </div>
                    <div id="AdditionalInfoDetail" hidden>
                        @if(!$data['candidate']['height'])
                        <div class="d-flex justify-content-end mb-2">
                            <a href="#" title="Add/Edit Additional Info"
                                data-toggle="modal"
                                data-target="#additionalModal"
                                onclick="populateAdditionalModal('', '', '', '', '', '', '', '', '', '', '', '')">
                                <img src="{{ url('img/icons/plus.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                            </a>
                        </div>
                        @else
                        <div class="d-flex justify-content-end mb-2">
                            <a href="#" title="Add/Edit Additional Info"
                                data-toggle="modal"
                                data-target="#additionalModal"
                                onclick="populateAdditionalModal('', '', '', '', '', '', '', '', '', '', '', '')">
                                <img src="{{ url('img/icons/edit.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                            </a>
                        </div>
                        @endif
                        @if($data['candidate']['height'])
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th class="small" colspan="4">Additional Info</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="small">Height</td>
                                    <td class="small">{{ $data['candidate']['height'] ?? '' }}</td>
                                    <td class="small">Weight</td>
                                    <td class="small">{{ $data['candidate']['weight'] ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td class="small">Eye Colour</td>
                                    <td class="small">{{ isset($data['candidate']['eye_color']) ? strtoupper($data['candidate']['eye_color']) : '' }}</td>
                                    <td class="small">Hair Colour</td>
                                    <td class="small">{{ isset($data['candidate']['hair_color']) ? strtoupper($data['candidate']['hair_color']) : '' }}</td>
                                </tr>
                                <tr>
                                    <td class="small">Identification Mark</td>
                                    <td class="small">{{ isset($data['candidate']['identification_mark']) ? strtoupper($data['candidate']['identification_mark']) : '' }}</td>
                                    <td class="small">BMI</td>
                                    <td class="small">{{ isset($data['candidate']['bmi']) ? strtoupper($data['candidate']['bmi']) : '' }}</td>
                                </tr>
                                <tr>
                                    <td class="small">Boiler Suit Size</td>
                                    <td class="small">{{ $data['candidate']['boiler_suit_size'] ?? '' }}</td>
                                    <td class="small">Shoe Size</td>
                                    <td class="small">{{ $data['candidate']['shoe_size'] ?? '' }}</td>
                                </tr>
                            </tbody>
                        </table>
                        @endif
                        <!-- Modal -->
                        <div class="modal fade" id="additionalModal" tabindex="-1" role="dialog" aria-labelledby="additionalModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <form method="POST" action="{{ route('candidate.saveAdditionalInfo') }}">
                                    @csrf
                                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Additional Info</h5>
                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body row">
                                            <div class="form-group col-md-6">
                                                <label>Height</label>
                                                <input type="text" class="form-control" name="height" value="{{ $data['candidate']['height'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Weight</label>
                                                <input type="text" class="form-control" name="weight" value="{{ $data['candidate']['weight'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Eye Colour</label>
                                                <input type="text" class="form-control" name="eye_color" value="{{ $data['candidate']['eye_color'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Hair Colour</label>
                                                <input type="text" class="form-control" name="hair_color" value="{{ $data['candidate']['hair_color'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Identification Mark</label>
                                                <input type="text" class="form-control" name="identification_mark" value="{{ $data['candidate']['identification_mark'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>BMI</label>
                                                <input type="text" class="form-control" name="bmi" value="{{ $data['candidate']['bmi'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Boiler Suit Size</label>
                                                <input type="text" class="form-control" name="boiler_suit_size" value="{{ $data['candidate']['boiler_suit_size'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Shoe Size</label>
                                                <input type="text" class="form-control" name="shoe_size" value="{{ $data['candidate']['shoe_size'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Seaferers Doc  --}}
            <div class="tab-pane fade" id="seafarers_documents" role="tabpanel" aria-labelledby="seafarers_documents-tab">
                <div class="d-sm-flex align-items-center justify-content-between tab-content" id="myTabContent">
                    {{-- <h6 class="mb-0">Seafarers Documents</h6>  --}}
                    <div class="d-flex justify-content-left my-1 nav nav-tabs" role="tablist">
                        <a class="nav-link px-1 py-1 small" id="PassportButton" role="tab" type="button"><strong>Passport</strong></a>
                        <a class="nav-link px-1 py-1 small" id="CdcButton" role="tab" type="button"><strong>CDC</strong></a>
                        <a class="nav-link px-1 py-1 small" id="LicenceButton" role="tab" type="button"><strong>Licence</strong></a>
                        <a class="nav-link px-1 py-1 small" id="DocumentsButton" role="tab" type="button">
                            <strong>STCW</strong>
                        </a>
                        <a class="nav-link px-1 py-1 small" id="VisaButton" role="tab" type="button"><strong>Visa</strong></a>
                        <a class="nav-link px-1 py-1 small" id="EducationDocumnetsButton" role="tab" type="button"><strong>Education Documents</strong></a>
                        <a class="nav-link px-1 py-1 small" id="DocumentVerificationButton" role="tab" type="button"><strong>Document Verification</strong></a>
                        <a class="nav-link px-1 py-1 small" id="DceButton" role="tab" type="button"><strong>Dce</strong></a>
                        <a class="nav-link px-1 py-1 small" id="ValueAddedCourseButton" role="tab" type="button"><strong>Value Added Course</strong></a>
                    </div>
                </div>
                <div id="Documents" hidden>
                    <div class="d-flex justify-content-end mb-2">
                        <button name="add-new-seafarers-ocs" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-seafarers-docs" id="SeaferalDocs" method="POST" autocomplete="off" onsubmit="return false;" novalidate>
                        <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 4%;">#</th>
                                    <th class="small" style="width: 12%;">Country Name</th>
                                    <th class="small" style="width: 12%;">Document Name</th>
                                    <th class="small" style="width: 10%;">Stcw Code/Regulation</th>
                                    <th class="small" style="width: 12%;">Certificate Number</th>
                                    <th class="small" style="width: 10%;">Place of Issue</th>
                                    <th class="small" style="width: 8%;">Issue Date</th>
                                    <th class="small" style="width: 8%;">Expiry Date</th>
                                    <th class="small" style="width: 8%;">Document File</th>
                                    <th class="small" style="width: 5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($seafarersDocs as $seafarersDoc)
                                @php
                                $excluded = ['Passport', 'Seaman Book', 'VISA Copy'];
                                @endphp
                                @if (in_array($seafarersDoc->document_name, $excluded))
                                @continue
                                @endif
                                <tr>
                                    <td class="small">{{ $seafarersDoc->id ?? '' }}</td>
                                    <td class="small">{{ isset($seafarersDoc->country_name) ? strtoupper($seafarersDoc->country_name) : '' }}</td>
                                    <td class="small">{{ isset($seafarersDoc->document_name) ? strtoupper($seafarersDoc->document_name) : '' }}</td>
                                    <td class="small">{{ isset($seafarersDoc->stcw_regulation) ? strtoupper($seafarersDoc->stcw_regulation) : '' }}</td>
                                    <td class="small">{{ $seafarersDoc->certificate_number ?? '' }}</td>
                                    <td class="small">{{ isset($seafarersDoc->place_of_issue) ? strtoupper($seafarersDoc->place_of_issue) : '' }}</td>
                                    <td class="small">{{ $seafarersDoc->issue_date ? $seafarersDoc->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $seafarersDoc->expiry_date ? $seafarersDoc->expiry_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">
                                        <a href="{{ url(str_replace('public/', 'storage/', $seafarersDoc->file_path)) }}" target="_blank" class="text-info">View</a>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;"
                                            class="edit-seafarers-document text-primary"
                                            data-id="{{ $seafarersDoc->id }}"
                                            data-candidate_id="{{ $seafarersDoc->candidate_id ?? '' }}"
                                            data-country_id="{{ $seafarersDoc->country_id ?? '' }}"
                                            data-document_type_id="{{ $seafarersDoc->document_type_id ?? '' }}"
                                            data-certificate_number="{{ $seafarersDoc->certificate_number ?? '' }}"
                                            data-stcw_regulation="{{ $seafarersDoc->stcw_regulation ?? '' }}"
                                            data-place_of_issue="{{ $seafarersDoc->place_of_issue ?? '' }}"
                                            data-issue_date="{{ $seafarersDoc->issue_date ? $seafarersDoc->issue_date->format('Y-m-d') : '' }}"
                                            data-expiry_date="{{ $seafarersDoc->expiry_date ? $seafarersDoc->expiry_date->format('Y-m-d') : '' }}"
                                            data-file_path="{{ $seafarersDoc->file_path ?? '' }}">
                                            Edit
                                        </a> |
                                        <a href="javascript:;" data-id="{{ $seafarersDoc->id }}" class="delete-seafarers-document text-danger">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div id="SeafarersDocsList"></div>
                        <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                        <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                    </form>
                </div>
                <div id="DceDoc" hidden>
                    <div class="d-flex justify-content-end mb-2">
                        <button name="add-new-dce-docs" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-dce-docs" id="DceDocs" method="POST" autocomplete="off" onsubmit="return false;" novalidate>
                        <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 4%;">#</th>
                                    <th class="small" style="width: 12%;">Country Name</th>
                                    <th class="small" style="width: 12%;">Document Name</th>
                                    <th class="small" style="width: 12%;">Certificate Number</th>
                                    <th class="small" style="width: 10%;">Place of Issue</th>
                                    <th class="small" style="width: 10%;">Issue Date</th>
                                    <th class="small" style="width: 10%;">Expiry Date</th>
                                    <th class="small" style="width: 10%;">Document File</th>
                                    <th class="small" style="width: 5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dceDocs as $dceDoc)
                                <tr>
                                    <td class="small">{{ $dceDoc->id ?? '' }}</td>
                                    <td class="small">{{ isset($dceDoc->country_name) ? strtoupper($dceDoc->country_name) : '' }}</td>
                                    <td class="small">{{ isset($dceDoc->document_name) ? strtoupper($dceDoc->document_name) : '' }}</td>
                                    <td class="small">{{ $dceDoc->certificate_number ?? '' }}</td>
                                    <td class="small">{{ isset($dceDoc->place_of_issue) ? strtoupper($dceDoc->place_of_issue) : '' }}</td>
                                    <td class="small">{{ $dceDoc->issue_date ? $dceDoc->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $dceDoc->expiry_date ? $dceDoc->expiry_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">
                                        <a href="{{ url(str_replace('public/', 'storage/', $dceDoc->file_upload)) }}" target="_blank" class="text-info">View</a>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;"
                                            class="edit-dce-document text-primary"
                                            data-id="{{ $dceDoc->id }}"
                                            data-candidate_id="{{ $dceDoc->candidate_id ?? '' }}"
                                            data-country_id="{{ $dceDoc->country_id ?? '' }}"
                                            data-document_id="{{ $dceDoc->document_id ?? '' }}"
                                            data-certificate_number="{{ $dceDoc->certificate_number ?? '' }}"
                                            data-place_of_issue="{{ $dceDoc->place_of_issue ?? '' }}"
                                            data-issue_date="{{ $dceDoc->issue_date ? $dceDoc->issue_date->format('Y-m-d') : '' }}"
                                            data-expiry_date="{{ $dceDoc->expiry_date ? $dceDoc->expiry_date->format('Y-m-d') : '' }}"
                                            data-file_path="{{ $dceDoc->file_upload ?? '' }}">
                                            Edit
                                        </a> |
                                        <a href="javascript:;" data-id="{{ $dceDoc->id }}" class="delete-dce-document text-danger">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div id="DceList"></div>
                        <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                        <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                    </form>
                </div>
                <div id="ValueAddedDoc" hidden>
                    <div class="d-flex justify-content-end mb-2">
                        <button name="add-new-value-docs" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-value-docs" id="ValueDocs" method="POST" autocomplete="off" onsubmit="return false;" novalidate>
                        <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 4%;">#</th>
                                    <th class="small" style="width: 12%;">Country Name</th>
                                    <th class="small" style="width: 12%;">Document Name</th>
                                    <th class="small" style="width: 12%;">Certificate Number</th>
                                    <th class="small" style="width: 10%;">Place of Issue</th>
                                    <th class="small" style="width: 8%;">Issue Date</th>
                                    <th class="small" style="width: 8%;">Expiry Date</th>
                                    <th class="small" style="width: 8%;">Document File</th>
                                    <th class="small" style="width: 5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($valueCourses as $valueCourse)
                                <tr>
                                    <td class="small">{{ $valueCourse->id ?? '' }}</td>
                                    <td class="small">{{ isset($valueCourse->country_name) ? strtoupper($valueCourse->country_name) : '' }}</td>
                                    <td class="small">{{ isset($valueCourse->document_name) ? strtoupper($valueCourse->document_name) : '' }}</td>
                                    <td class="small">{{ $valueCourse->certificate_number ?? '' }}</td>
                                    <td class="small">{{ isset($valueCourse->place_of_issue) ? strtoupper($valueCourse->place_of_issue) : '' }}</td>
                                    <td class="small">{{ $valueCourse->issue_date ? $valueCourse->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $valueCourse->expiry_date ? $valueCourse->expiry_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">
                                        <a href="{{ url(str_replace('public/', 'storage/', $valueCourse->file_upload)) }}" target="_blank" class="text-info">View</a>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;"
                                            class="edit-value-document text-primary"
                                            data-id="{{ $valueCourse->id }}"
                                            data-candidate_id="{{ $valueCourse->candidate_id ?? '' }}"
                                            data-country_id="{{ $valueCourse->country_id ?? '' }}"
                                            data-document_id="{{ $valueCourse->document_id ?? '' }}"
                                            data-certificate_number="{{ $valueCourse->certificate_number ?? '' }}"
                                            data-place_of_issue="{{ $valueCourse->place_of_issue ?? '' }}"
                                            data-issue_date="{{ $valueCourse->issue_date ? $valueCourse->issue_date->format('Y-m-d') : '' }}"
                                            data-expiry_date="{{ $valueCourse->expiry_date ? $valueCourse->expiry_date->format('Y-m-d') : '' }}"
                                            data-file_path="{{ $valueCourse->file_upload ?? '' }}">
                                            Edit
                                        </a> |
                                        <a href="javascript:;" data-id="{{ $valueCourse->id }}" class="delete-value-document text-danger">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div id="valueList"></div>
                        <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                        <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                    </form>
                </div>
                <div id="Passport">
                    <div class="d-flex justify-content-end mb-2">
                        <a href="#" title="Add/Edit Passport"
                            data-toggle="modal"
                            data-target="#passportModal"
                            onclick="populatePassportModal('', '', '', '', '', '', '', '', '', '', '', '')">
                            <img src="{{ url('img/icons/plus.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                        </a>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-visa-docs" method="POST" id="PassportDocs"
                        autocomplete="off" onsubmit="return false;" novalidate>
                        <table class="table">
                            <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="small" style="width: 12%;">Passport No.</th>
                                        <th class="small" style="width: 12%;">Issue Date</th>
                                        <th class="small" style="width: 12%;">Expiry Date</th>
                                        <th class="small" style="width: 12%;">Country</th>
                                        <th class="small" style="width: 12%;">Place of Issue</th>
                                        <th class="small" style="width: 12%;">Document File</th>
                                        <th class="small" style="width: 12%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($seafarersDocs as $seafarersDoc)
                                    @if ($seafarersDoc->document_name === 'Passport')
                                    <tr>
                                        <td class="small">{{ $seafarersDoc->certificate_number ?? '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->issue_date ? \Carbon\Carbon::parse($seafarersDoc->issue_date)->format('d-m-Y') : '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->expiry_date ? \Carbon\Carbon::parse($seafarersDoc->expiry_date)->format('d-m-Y') : '-' }}</td>
                                        <td class="small">{{ isset($seafarersDoc->country_name) ? strtoupper($seafarersDoc->country_name) : '-' }}</td>
                                        <td class="small">{{ isset($seafarersDoc->place_of_issue) ? strtoupper($seafarersDoc->place_of_issue) : '-' }}</td>
                                        <td class="small">
                                            @if ($seafarersDoc->file_path)
                                            <a href="{{ url(str_replace('public/', 'storage/', $seafarersDoc->file_path)) }}" target="_blank" class="text-info">View</a>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                        <td class="small">
                                            <a href="javascript:;" data-id="{{ $seafarersDoc->id }}" class="delete-seafarers-document text-danger">Delete</a> |
                                            <a href="javascript:;" class="edit-passport-document text-primary"
                                                data-id="{{ $seafarersDoc->id }}"
                                                data-certificate_number="{{$seafarersDoc->certificate_number}}"
                                                data-country_name="{{$seafarersDoc->country_name}}"
                                                data-place_of_issue="{{$seafarersDoc->place_of_issue}}"
                                                data-issue_date="{{$seafarersDoc->issue_date ? $seafarersDoc->issue_date->format('Y-m-d') : ''}}"
                                                data-expiry_date="{{$seafarersDoc->expiry_date ? $seafarersDoc->expiry_date->format('Y-m-d') : ''}}">Edit</a>
                                        </td>
                                    </tr>
                                    @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </table>
                    </form>
                    <!-- Modal -->
                    <div class="modal fade" id="passportModal" tabindex="-1" role="dialog" aria-labelledby="passportModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <form method="POST" action="{{ route('candidate.saveDocuments') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Add / Edit Passport</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                    </div>

                                    <div class="modal-body row">
                                        <div class="form-group col-md-6">
                                            <label>Country</label>
                                            <select name="country_id" class="form-control">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}" {{ old('country_id') == $country['id'] ? 'selected' : '' }}>
                                                    {{ $country['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6" hidden>
                                            <label>Document Type</label>
                                            <select name="document_type_id" class="form-control">
                                                <option value="">Select Document Type</option>
                                                @foreach ($documentType as $type)
                                                <option value="{{ $type['id'] }}"
                                                    @if (old('document_type_id')==$type['id'] || (!old('document_type_id') && $type['name']==='Passport' ))
                                                    selected
                                                    @endif>
                                                    {{ $type['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Certificate Number</label>
                                            <input type="text" name="certificate_number" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Place of Issue</label>
                                            <input type="text" name="place_of_issue" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Issue Date</label>
                                            <input type="date" name="issue_date" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Expiry Date</label>
                                            <input type="date" name="expiry_date" class="form-control">
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>Upload Document</label>
                                            <input type="file" name="file_path" class="form-control-file">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div id="Cdc" hidden>
                    <div class="d-flex justify-content-end mb-2">
                        <a href="#" title="Add/Edit CDC"
                            data-toggle="modal"
                            data-target="#cdcModal"
                            onclick="populateCdcModal('', '', '', '', '', '', '', '', '', '', '', '')">
                            <img src="{{ url('img/icons/plus.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                        </a>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-visa-docs" method="POST" id="CdcDocs"
                        autocomplete="off" onsubmit="return false;" novalidate>
                        <table class="table">
                            <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="small" style="width: 12%;">CDC No.</th>
                                        <th class="small" style="width: 12%;">Issue Date</th>
                                        <th class="small" style="width: 12%;">Expiry Date</th>
                                        <th class="small" style="width: 12%;">Country</th>
                                        <th class="small" style="width: 12%;">Place of Issue</th>
                                        <th class="small" style="width: 12%;">Document File</th>
                                        <th class="small" style="width: 12%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($seafarersDocs as $seafarersDoc)
                                    @if ($seafarersDoc->document_name === 'Seaman Book')
                                    <tr>
                                        <td class="small">{{ $seafarersDoc->certificate_number ?? '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->issue_date ? \Carbon\Carbon::parse($seafarersDoc->issue_date)->format('d-m-Y') : '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->expiry_date ? \Carbon\Carbon::parse($seafarersDoc->expiry_date)->format('d-m-Y') : '-' }}</td>
                                        <td class="small">{{ isset($seafarersDoc->country_name) ? strtoupper($seafarersDoc->country_name) : '-' }}</td>
                                        <td class="small">{{ isset($seafarersDoc->place_of_issue) ? strtoupper($seafarersDoc->place_of_issue) : '-' }}</td>
                                        <td class="small">
                                            @if ($seafarersDoc->file_path)
                                            <a href="{{ url(str_replace('public/', 'storage/', $seafarersDoc->file_path)) }}" target="_blank" class="text-info">View</a>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                        <td class="small">
                                            <a href="javascript:;" data-id="{{ $seafarersDoc->id }}" class="delete-seafarers-document text-danger">Delete</a> |
                                            <a href="javascript:;" class="edit-cdc-document text-primary"
                                                data-id="{{ $seafarersDoc->id }}"
                                                data-certificate_number="{{$seafarersDoc->certificate_number}}"
                                                data-country_name="{{$seafarersDoc->country_name}}"
                                                data-issue_date="{{$seafarersDoc->issue_date ? $seafarersDoc->issue_date->format('Y-m-d') : ''}}"
                                                data-expiry_date="{{$seafarersDoc->expiry_date ? $seafarersDoc->expiry_date->format('Y-m-d') : ''}}"
                                                data-place_of_issue="{{$seafarersDoc->place_of_issue}}">Edit</a>
                                        </td>
                                    </tr>
                                    @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </table>
                    </form>
                    <!-- Modal -->
                    <div class="modal fade" id="cdcModal" tabindex="-1" role="dialog" aria-labelledby="cdcModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <form method="POST" action="{{ route('candidate.saveDocuments') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Add / Edit CDC</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                    </div>

                                    <div class="modal-body row">
                                        <div class="form-group col-md-6">
                                            <label>Country</label>
                                            <select name="country_id" class="form-control">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}" {{ old('country_id') == $country['id'] ? 'selected' : '' }}>
                                                    {{ $country['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6" hidden>
                                            <label>Document Type</label>
                                            <select name="document_type_id" class="form-control">
                                                <option value="">Select Document Type</option>
                                                @foreach ($documentType as $type)
                                                <option value="{{ $type['id'] }}"
                                                    @if (old('document_type_id')==$type['id'] || (!old('document_type_id') && $type['name']==='Seaman Book' ))
                                                    selected
                                                    @endif>
                                                    {{ $type['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Certificate Number</label>
                                            <input type="text" name="certificate_number" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Place of Issue</label>
                                            <input type="text" name="place_of_issue" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Issue Date</label>
                                            <input type="date" name="issue_date" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Expiry Date</label>
                                            <input type="date" name="expiry_date" class="form-control">
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>Upload Document</label>
                                            <input type="file" name="file_path" class="form-control-file">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div id="Licence" hidden>
                    <div class="d-flex justify-content-end mb-2">
                        <a href="#" title="Add/Edit Licence"
                            data-toggle="modal"
                            data-target="#licenceModal"
                            onclick="populateLicenceModal('', '', '', '', '', '', '', '', '', '', '', '')">
                            <img src="{{ url('img/icons/plus.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                        </a>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-nok-docs" method="POST" id="LicenceDocs"
                        autocomplete="off" onsubmit="return false;" novalidate>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small" style="font-size: 12px; table-layout: fixed; width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="small" style="width: 12%;">Type</th>
                                        <th class="small" style="width: 12%;">Document Number</th>
                                        <th class="small" style="width: 12%;">COC Grade</th>
                                        <th class="small" style="width: 12%;">Rank</th>
                                        <th class="small" style="width: 12%;">Original<br>Issue Date</th>
                                        <th class="small" style="width: 12%;">Issue<br>Revalidation</th>
                                        <th class="small" style="width: 12%;">Expiry<br>Date</th>
                                        <th class="small" style="width: 12%;">Issue<br>Place</th>
                                        <th class="small" style="width: 12%;">Country</th>
                                        <th class="small" style="width: 12%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($licences as $licence)
                                    <tr>
                                        <td class="small" style="max-width: 160px;">{{ $licence->type ? strtoupper(str_replace('_',' ',$licence->type)) : '-' }}</td>
                                        <td class="small">{{ $licence->document_number ?? '-' }}</td>
                                        <td class="small">{{ isset($capacities[$licence->capacity]) ? strtoupper($capacities[$licence->capacity]) : '-' }}</td>
                                        <td class="small">{{ isset($licence->rank) ? strtoupper($licence->rank) : '-' }}</td>
                                        <td class="small">{{ $licence->original_issue_date ? \Carbon\Carbon::parse($licence->original_issue_date)->format('d-m-Y') : '-' }}</td>
                                        <td class="small">{{ $licence->issue_revalidation_date ? \Carbon\Carbon::parse($licence->issue_revalidation_date)->format('d-m-Y') : '-' }}</td>
                                        <td class="small">{{ $licence->expiry_date ? \Carbon\Carbon::parse($licence->expiry_date)->format('d-m-Y') : '-' }}</td>
                                        <td class="small">{{ $licence->issue_place ? strtoupper($licence->issue_place) : '-' }}</td>
                                        <td class="small">
                                            <span title="Created: {{ \Carbon\Carbon::parse($licence->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($licence->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $licence?->user ? $licence->user->fname.' '.$licence->user->lname : '' }}" style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                                {{ isset($licence->country) && $licence->country->name ? strtoupper($licence->country->name) : '-' }}
                                            </span>
                                        </td>

                                        <td class="small">
                                            @if($licence->upload_file)
                                            <a href="{{ asset('storage/' . $licence->upload_file) }}" target="_blank" class="text-info">View</a> |
                                            @endif
                                            <a href="javascript:;" data-id="{{ $licence->id }}" class="delete-licence text-danger">Delete</a> |
                                            <a href="javascript:;"
                                                class="edit-licence text-primary"
                                                data-id="{{ $licence->id }}"
                                                data-issue_place="{{ $licence->issue_place }}"
                                                data-licence_capacity="{{$licence->capacity}}"
                                                data-licence_type="{{$licence->type}}"
                                                data-document_number="{{$licence->document_number}}"
                                                data-rank="{{$licence->rank}}"
                                                data-expiry_date="{{$licence->expiry_date ? $licence->expiry_date->timezone('Asia/Kolkata')->format('Y-m-d') : ''}}"
                                                data-issue_revalidation_date="{{$licence->issue_revalidation_date ? $licence->issue_revalidation_date->timezone('Asia/Kolkata')->format('Y-m-d') : ''}}"
                                                data-original_issue_date="{{$licence->original_issue_date ? $licence->original_issue_date->timezone('Asia/Kolkata')->format('Y-m-d') : ''}}"
                                                data-country_id="{{$licence->country_id}}">Edit</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                    <!-- Modal -->
                    <div class="modal fade" id="licenceModal" tabindex="-1" role="dialog" aria-labelledby="licenceModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <form method="POST" action="{{ route('candidate.saveLicence') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Add Licence</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                    </div>

                                    <div class="modal-body row">
                                        <div class="form-group col-md-6">
                                            <label>Type</label>
                                            <select name="type" class="form-control" required>
                                                <option value="">Select Document Type</option>
                                                <option value="certificate_of_competency">Certificate of Competency</option>
                                                <option value="certificate_of_endorsement">Certificate of Endorsement</option>
                                                <option value="certificate_of_equivalency">Certificate of Equivalency</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>COC Grage</label>
                                            <select name="capacity" class="form-control" required>
                                                <option value="">Select COC Grade</option>
                                                @foreach ($capacities as $key => $label)
                                                <option value="{{ $key }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>RANK</label>
                                            <select name="rank" id="Rank" class="form-control" required>
                                                <option value="">Select Rank</option>
                                                @foreach ($ranks as $rank)
                                                <option value="{{ $rank->name }}">{{ $rank->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Document Number</label>
                                            <input type="text" name="document_number" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Original Issue Date</label>
                                            <input type="date" name="original_issue_date" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Issue Revalidaton Date</label>
                                            <input type="date" name="issue_revalidation_date" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Expiry Date</label>
                                            <input type="date" name="expiry_date" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Issue Place</label>
                                            <input type="text" name="issue_place" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Country</label>
                                            <select name="country_id" class="form-control" required>
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}" {{ old('country_id') == $country['id'] ? 'selected' : '' }}>
                                                    {{ $country['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="licence_file">Upload Licence File</label>
                                            <input type="file" name="upload_file" class="form-control">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div id="Visa" hidden>
                    <div class="d-flex justify-content-end mb-2">
                        <a href="#" title="Add/Edit Visa"
                            data-toggle="modal"
                            data-target="#visaModal"
                            onclick="populateVisaModal('', '', '', '', '', '', '', '', '', '', '', '')">
                            <img src="{{ url('img/icons/plus.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                        </a>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-visa-docs" method="POST" id="VisaDocs"
                        autocomplete="off" onsubmit="return false;" novalidate>
                        <table class="table">
                            <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="small" style="width: 12%;">Visa For Country</th>
                                        <th class="small" style="width: 12%;">Issue Country</th>
                                        <th class="small" style="width: 12%;">Place of Issue</th>
                                        <th class="small" style="width: 12%;">Visa Category</th>
                                        <th class="small" style="width: 12%;">Type of Visa Entry</th>
                                        <th class="small" style="width: 12%;">Visa No.</th>
                                        <th class="small" style="width: 12%;">Issue Date</th>
                                        <th class="small" style="width: 12%;">Arrival Date in Destination</th>
                                        <th class="small" style="width: 12%;">Reference/Boarder No</th>
                                        {{-- <th class="small" style="width: 12%;">Country</th>  --}}
                                        <th class="small" style="width: 12%;">Expiry Date</th>
                                        <th class="small" style="width: 12%;">Remark</th>
                                        <th class="small" style="width: 12%;">Document File</th>
                                        <th class="small" style="width: 12%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($seafarersDocs as $seafarersDoc)
                                    @if ($seafarersDoc->document_name === 'VISA Copy')
                                    <tr>
                                        <td class="small">{{ $seafarersDoc->visa_country ? $countries[$seafarersDoc->visa_country-1]['name'] ?? '' : '' }}</td>
                                        <td class="small">{{ $seafarersDoc->visa_issue_country ? $countries[$seafarersDoc->visa_issue_country-1]['name'] ?? '' :'' }}</td>
                                        <td class="small">{{ $seafarersDoc->place_of_issue ? strtoupper($seafarersDoc->place_of_issue) : '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->visa_category ?? '-' }}</td>
                                        <td class="small">{{ strtoupper(str_replace('_',' ',$seafarersDoc->visa_entry_type)) ?? '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->certificate_number ?? '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->issue_date ? date('d-m-Y', strtotime($seafarersDoc->issue_date)) : '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->visa_arrive_date ? date('d-m-Y', strtotime($seafarersDoc->visa_arrive_date)) : '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->border_number ?? '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->expiry_date ? date('d-m-Y', strtotime($seafarersDoc->expiry_date)) : '-' }}</td>
                                        <td class="small">{{ $seafarersDoc->remark ?? '-' }}</td>
                                        {{-- <td class="small">{{ $seafarersDoc->country_name ? strtoupper($seafarersDoc->country_name) : '-' }}</td> --}}
                                        <td class="small">
                                            @if ($seafarersDoc->file_path)
                                            <a href="{{ url(str_replace('public/', 'storage/', $seafarersDoc->file_path)) }}" target="_blank" class="text-info">View</a>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                        <td class="small">
                                            <a href="javascript:;" data-id="{{ $seafarersDoc->id }}" class="delete-seafarers-document text-danger">Delete</a> |
                                            <a href="javascript:;"
                                                data-id="{{ $seafarersDoc->id }}"
                                                data-place_of_issue="{{$seafarersDoc->place_of_issue ?? ''}}"
                                                data-certificate_number="{{$seafarersDoc->certificate_number}}"
                                                data-issue_date="{{$seafarersDoc->issue_date ? $seafarersDoc->issue_date->timezone('Asia/Kolkata')->format('m/d/Y') : ''}}"
                                                data-expiry_date="{{$seafarersDoc->expiry_date ? $seafarersDoc->expiry_date->timezone('Asia/Kolkata')->format('m/d/Y') : ''}}"
                                                data-visa_category="{{$seafarersDoc->visa_category ?? ''}}"
                                                data-visa_entry_type="{{$seafarersDoc->visa_entry_type ?? ''}}"
                                                data-destination_arrival_date="{{$seafarersDoc->visa_arrive_date ? $seafarersDoc->visa_arrive_date->timezone('Asia/Kolkata')->format('m/d/Y') : ''}}"
                                                data-border_number="{{$seafarersDoc->border_number}}"
                                                data-visa_issue_country="{{$seafarersDoc->visa_issue_country}}"
                                                data-visa_country="{{$seafarersDoc->visa_country ?? ''}}"
                                                data-remark="{{$seafarersDoc->remark ?? ''}}"
                                                class="edit-visa-docs text-primary">Edit</a>
                                        </td>
                                    </tr>
                                    @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </table>
                    </form>
                    <!-- Modal -->
                    <div class="modal fade" id="visaModal" tabindex="-1" role="dialog" aria-labelledby="visaModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <form method="POST" action="{{ route('candidate.saveVisa') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Add / Edit Visa</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                    </div>
                                    <div class="modal-body row">
                                        <div class="form-group col-md-6">
                                            <label>Visa For Country</label>
                                            <select name="visa_country" class="form-control">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}" {{ old('visa_country') == $country['id'] ? 'selected' : '' }}>
                                                    {{ $country['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Issue Country</label>
                                            <select name="visa_issue_country" class="form-control">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $country)
                                                <option value="{{ $country['id'] }}" {{ old('visa_issue_country') == $country['id'] ? 'selected' : '' }}>
                                                    {{ $country['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="modal-body row">
                                        <div class="form-group col-md-6">
                                            <label>Place of Issue</label>
                                            <input type="text" name="place_of_issue" class="form-control">
                                        </div>


                                        <div class="form-group col-md-6" hidden>
                                            <label>Document Type</label>
                                            <select name="document_type_id" class="form-control">
                                                <option value="">Select Document Type</option>
                                                @foreach ($documentType as $type)
                                                <option value="{{ $type['id'] }}"
                                                    @if (old('document_type_id')==$type['id'] || (!old('document_type_id') && $type['name']==='VISA Copy' ))
                                                    selected
                                                    @endif>
                                                    {{ $type['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Visa Category</label>
                                            <input type="text" name="visa_category" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Type of Visa Entry</label>
                                            <select name="visa_entry_type" class="form-control">
                                                <option value="">Select Country</option>
                                                <option value="single_entry">Single Entry</option>
                                                <option value="multiple_entry">Multiple Entry</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Certificate Number</label>
                                            <input type="text" name="certificate_number" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Issue Date</label>
                                            <input type="date" name="issue_date" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Arrival Date in Destination</label>
                                            <input type="date" name="visa_arrive_date" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Expiry Date</label>
                                            <input type="date" name="expiry_date" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Reference/Boarder No</label>
                                            <input type="text" name="border_number" class="form-control">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Remark</label>
                                            <input type="text" name="remark" class="form-control">
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>Upload Document</label>
                                            <input type="file" name="file_path" class="form-control-file">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div id="DocumentVerification" hidden>
                    <div class="d-flex justify-content-end mb-2">
                        <button name="add-new-document_verification" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-document_verification" id="Verification" method="POST" autocomplete="off" onsubmit="return false;" novalidate>
                        <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 4%;">#</th>
                                    <th class="small" style="width: 14%;">Document Name</th>
                                    <th class="small" style="width: 14%;">Document Number</th>
                                    <th class="small" style="width: 12%;">Verification Date</th>
                                    <th class="small" style="width: 10%;">Verification Mode</th>
                                    <th class="small" style="width: 10%;">Verified</th>
                                    <th class="small" style="width: 10%;">Remark</th>
                                    <th class="small" style="width: 8%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documentVerifications as $documentVerification)
                                <tr>
                                    <td class="small">{{ $documentVerification->id ?? '' }}</td>
                                    <td class="small">{{ (!empty($verification_document[$documentVerification->document_id])) ? strtoupper($verification_document[$documentVerification->document_id]) : '' }}</td>
                                    <td class="small">{{ $documentVerification->document_number ?? '' }}</td>
                                    <td class="small">
                                        {{ $documentVerification?->verification_date 
                                                ? $documentVerification->verification_date->timezone('Asia/Kolkata')->format('d-m-Y') 
                                                : '' }}
                                    </td>
                                    <td class="small">{{ $documentVerification->verification_mode ? strtoupper(str_replace('_', ' ',$documentVerification->verification_mode)) : '' }}</td>
                                    <td class="small">
                                        @if($documentVerification?->verified == 1)
                                        <span class="text-success">Yes</span>
                                        @elseif($documentVerification?->verified == 0)
                                        <span class="text-danger">No</span>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="small">
                                        <span title="Remark: {{ strip_tags($documentVerification->remark) }}
Created: {{ \Carbon\Carbon::parse($documentVerification->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($documentVerification->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $documentVerification ? $documentVerification->fname.' '.$documentVerification->lname : '' }}"
                                            style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                            {{ \Illuminate\Support\Str::limit($documentVerification->remark ?? '', 12, '...') }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <a href="{{ url(str_replace('public/', 'storage/', $documentVerification->file_upload)) }}" target="_blank" class="text-info">View</a> |
                                        <a href="javascript:;"
                                            class="edit-document-verification text-primary"
                                            data-id="{{ $documentVerification->id }}"
                                            data-candidate_id="{{ $documentVerification->candidate_id ?? '' }}"
                                            data-document_id="{{ $documentVerification->document_id ?? '' }}"
                                            data-document_number="{{ $documentVerification->document_number ?? '' }}"
                                            data-verification_mode="{{ $documentVerification->verification_mode ?? '' }}"
                                            data-verfied="{{ $documentVerification->verfied ?? '' }}"
                                            data-verification_date="{{ $documentVerification->verification_date ? date('Y-m-d', strtotime($documentVerification->verification_date)) : '' }}"
                                            data-remark="{{ $documentVerification->remark ?? '' }}"
                                            data-file_path="{{ $documentVerification->file_upload ?? '' }}">
                                            Edit
                                        </a> |
                                        <a href="javascript:;" data-id="{{ $documentVerification->id }}" class="delete-document-verification text-danger">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div id="DocumentVerificationList"></div>
                        <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                        <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                    </form>
                </div>

                <div id="EducationalDocuments" hidden>
                    <div class="d-flex justify-content-end mb-1">
                        <a href="#" title="Add/Edit Education"
                            data-toggle="modal"
                            data-target="#educationModal"
                            onclick="populateEducationModal('', '', '', '', '', '', '', '', '', '', '', '')">
                            <img src="{{ url('img/icons/plus.png') }}" alt="Add/Edit" style="width: 40px; height: 40px; cursor: pointer;">
                        </a>
                    </div>
                    <form class="needs-validation" enctype="multipart/form-data" name="form-nok-docs" method="POST" id="EduDocs"
                        autocomplete="off" onsubmit="return false;" novalidate>
                        <table class="table">
                            <table class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="small" style="width: 12%;">Type</th>
                                        <th class="small" style="width: 12%;">Name</th>
                                        <th class="small" style="width: 12%;">From Year</th>
                                        <th class="small" style="width: 12%;">To Year</th>
                                        <th class="small" style="width: 12%;">Qualification Attained</th>
                                        <th class="small" style="width: 12%;">Address</th>
                                        <th class="small" style="width: 12%;">Remark</th>
                                        <th class="small" style="width: 12%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($educations as $education)
                                    <tr>
                                        <td class="small">{{ $education->type ? strtoupper($education->type) : '' }}</td>
                                        <td class="small">{{ $education->name ? strtoupper($education->name) : '' }}</td>
                                        <td class="small">{{ $education->from_year ? date('d-m-Y', strtotime($education->from_year)) : '' }}</td>
                                        <td class="small">{{ $education->to_year ? date('d-m-Y', strtotime($education->to_year)) : '' }}</td>
                                        <td class="small">{{ $education->qualification_attained ? strtoupper($education->qualification_attained) : '' }}</td>
                                        <td class="small">{{ $education->address ? strtoupper($education->address) : '' }}</td>
                                        <td class="small">
                                            <span title="Created: {{ \Carbon\Carbon::parse($education->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($education->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $education?->user ? $education->user->fname.' '.$education->user->lname : '' }}" style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                                {{ $education->remark ? strtoupper($education->remark) : '' }}
                                            </span>
                                        </td>
                                        <td class="small">
                                            @if($education->upload_file)
                                            <a href="{{ url('storage/', $education->upload_file) }}" target="_blank" class="text-info">View</a> |
                                            @endif
                                            <a href="javascript:;" data-id="{{ $education->id }}" class=" education-delete text-danger">Delete</a> |
                                            <a href="javascript:;"
                                                data-id="{{ $education->id }}"
                                                data-type="{{$education->type}}"
                                                data-name="{{$education->name}}"
                                                data-from_year="{{$education->from_year ? $education->from_year->timezone('Asia/Kolkata')->format('Y-m-d') : ''}}"
                                                data-to_year="{{ $education->to_year ? $education->to_year->timezone('Asia/Kolkata')->format('Y-m-d') : ''}}"
                                                data-qualification="{{$education->qualification_attained}}"
                                                data-address="{{$education->address}}"
                                                data-remark="{{$education->remark}}"
                                                class="edu-edit text-primary">
                                                Edit</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </table>
                    </form>
                    <!-- Modal -->
                    <div class="modal fade" id="educationModal" tabindex="-1" role="dialog" aria-labelledby="educationodalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <form method="POST" action="{{ route('candidate.saveEducation') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Add / Edit Education</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                    </div>

                                    <div class="modal-body row">
                                        <div class="form-group col-md-6">
                                            <label>Type</label>
                                            <select name="type" class="form-control" required>
                                                <option value="">Select Education Type</option>
                                                <option value="university">University</option>
                                                <option value="college">College</option>
                                                <option value="board">Board</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Name</label>
                                            <input type="text" name="name" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>From Year</label>
                                            <input type="date" name="from_year" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>To Year</label>
                                            <input type="date" name="to_year" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Qualification Attained</label>
                                            <input type="text" name="qualification_attained" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Address</label>
                                            <input type="text" name="address" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Remarks</label>
                                            <input type="text" name="remark" class="form-control" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Upload Document</label>
                                            <input type="file" name="upload_file" class="form-control-file">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            {{-- pre-joining-medicals  --}}
            <div class="tab-pane fade mt-2" id="pre-joining-medicals" role="tabpanel" aria-labelledby="pre-joining-medicals-tab">
                <div class="d-sm-flex align-items-center justify-content-between mb-2">
                    <h6 class="mb-0">Pre-joining medicals</h6>
                    <button name="add-pre-joining-medicals" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i
                            class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                </div>
                <form class="needs-validation" enctype="multipart/form-data" name="form-prejoining-medicals" method="POST" id="medicalDocs"
                    autocomplete="off" onsubmit="return false;" novalidate>
                    <div class="table-responsive">
                        <table id="pre_joining_medicals" class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 20%;">Document Name</th>
                                    <th class="small" style="width: 18%">Certificate Number</th>
                                    <th class="small" style="width: 16%;">Country Name</th>
                                    <th class="small" style="width: 14%;">Issue Date</th>
                                    <th class="small" style="width: 14%;">Expiry Date</th>
                                    <th class="small" style="width: 14%;">Document File</th>
                                    <th class="small" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prejoiningMedicalDocs as $prejoiningMedicalDoc)
                                <tr>
                                    <td class="small">
                                        {{ array_key_exists($prejoiningMedicalDoc->medical_id, $pre_joining_medicals)
                                                ? $pre_joining_medicals[$prejoiningMedicalDoc->medical_id]
                                                : '' }}
                                    </td>
                                    <td>{{$prejoiningMedicalDoc->certificate_number}}</td>
                                    <td class="small">{{ $prejoiningMedicalDoc->country_name }}</td>
                                    <td class="small">{{ $prejoiningMedicalDoc->issue_date ? $prejoiningMedicalDoc->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">
                                        <span title="Created: {{ \Carbon\Carbon::parse($prejoiningMedicalDoc->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($prejoiningMedicalDoc->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $prejoiningMedicalDoc?->added_by ? $prejoiningMedicalDoc->fname.' '.$prejoiningMedicalDoc->lname : '' }}" style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                            {{ $prejoiningMedicalDoc->expiry_date ? $prejoiningMedicalDoc->expiry_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <a href="{{ url(str_replace('public/', 'storage/', $prejoiningMedicalDoc->file_path)) }}" target="_blank" class="text-info">View</a>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;" data-id="{{ $prejoiningMedicalDoc->id }}" class="delete-prejoining-medical text-danger">Delete</a> |
                                        <a href="javascript:;"
                                            data-id="{{ $prejoiningMedicalDoc->id }}"
                                            class="edit-prejoining-medicals text-primary"
                                            data-candidate_id="{{$prejoiningMedicalDoc->candidate_id}}"
                                            data-certificate_number="{{$prejoiningMedicalDoc->certificate_number}}"
                                            data-country_id="{{$prejoiningMedicalDoc->country_id}}"
                                            data-medical_id="{{$prejoiningMedicalDoc->medical_id}}"
                                            data-issue_date="{{$prejoiningMedicalDoc->issue_date ? $prejoiningMedicalDoc->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}"
                                            data-expiry_date="{{$prejoiningMedicalDoc->expiry_date ? $prejoiningMedicalDoc->expiry_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}"
                                            data-file_path="{{url($prejoiningMedicalDoc->file_path)}}">Edit
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                    <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                </form>
            </div>

            {{-- flag state crew documents  --}}
            <div class="tab-pane fade mt-2" id="flag-state-crew-documents" role="tabpanel" aria-labelledby="flag-state-crew-documents-tab">
                <div class="d-sm-flex align-items-center justify-content-between mb-2">
                    <h6 class="mb-0">Flag State Crew Documents</h6>
                    <button name="add-flag-state-crew-documents" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i
                            class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                </div>
                <form class="needs-validation" enctype="multipart/form-data" name="form-flag-state-crew-documents" method="POST" id="FlagStateCrewDocs"
                    autocomplete="off" onsubmit="return false;" novalidate>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" id="flag_state_crew_documents" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 22%;">Flag Doc Country</th>
                                    <th class="small" style="width: 22%;">Flag Doc Name</th>
                                    <th class="small" style="width: 16%;">Flag Doc Grade</th>
                                    <th class="small" style="width: 15%;">Issue Date</th>
                                    <th class="small" style="width: 15%;">Expiry Date</th>
                                    <th class="small" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($flagStateCrewDocuments as $flagStateCrewDoc)
                                <tr>
                                    <td class="small">{{ $flagStateCrewDoc->flag_doc_country }}</td>
                                    <td class="small">{{ $flagStateCrewDoc->flag_doc_name }}</td>
                                    <td class="small">{{ $flagStateCrewDoc->flag_doc_grade }}</td>
                                    <td class="small">{{ $flagStateCrewDoc->issue_date ? $flagStateCrewDoc->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">
                                        <span title="Created: {{ \Carbon\Carbon::parse($flagStateCrewDoc->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($flagStateCrewDoc->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $flagStateCrewDoc?->added_by ? $flagStateCrewDoc->fname.' '.$flagStateCrewDoc->lname : '' }}" style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                            {{ $flagStateCrewDoc->expiry_date ? $flagStateCrewDoc->expiry_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;" data-id="{{ $flagStateCrewDoc->id }}" class="delete-flag-state-crew-documents text-danger">Delete</a> |
                                        <a href="javascript:;"
                                            data-id="{{ $flagStateCrewDoc->id }}"
                                            class="edit-flag-state-crew-documents text-primary"
                                            data-flag_doc_country="{{ $flagStateCrewDoc->flag_doc_country }}"
                                            data-flag_doc_name="{{$flagStateCrewDoc->flag_doc_name}}"
                                            data-flag_doc_grade="{{$flagStateCrewDoc->flag_doc_grade}}"
                                            data-flag_doc_issue_date="{{$flagStateCrewDoc->issue_date ? $flagStateCrewDoc->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : ''}}"
                                            data-flag_doc_expiry_date="{{$flagStateCrewDoc->expiry_date ? $flagStateCrewDoc->expiry_date->timezone('Asia/Kolkata')->format('d-m-Y') : ''}}">Edit</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                    <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                </form>
            </div>

            {{-- pre-joining travel documents  --}}
            <div class="tab-pane fade mt-2" id="pre-joining-travel-documents" role="tabpanel" aria-labelledby="pre-joining-travel-documents-tab">
                <div class="d-sm-flex align-items-center justify-content-between mb-2">
                    <h6>Pre-Joining Travel Documents</h6>
                    <button name="add-pre-joining-travel-documents" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i
                            class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                </div>
                <form class="needs-validation" enctype="multipart/form-data" name="form-prejoining-travel-documents" method="POST" id="PrejoiningTravelDocs"
                    autocomplete="off" onsubmit="return false;" novalidate>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" id="pre_joining_travel_documents" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 22%;">Document Name</th>
                                    <th class="small" style="width: 18%;">Country Name</th>
                                    <th class="small" style="width: 14%;">Issue Date</th>
                                    <th class="small" style="width: 14%;">Expiry Date</th>
                                    <th class="small" style="width: 14%;">Document File</th>
                                    <th class="small" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($prejoiningTravelDocs as $prejoiningTravelDoc)
                                <tr>
                                    <td class="small">
                                        {{ array_key_exists($prejoiningTravelDoc->document_id, $pre_joining_travel_documents)
                                                ? $pre_joining_travel_documents[$prejoiningTravelDoc->document_id]
                                                : '' }}
                                    </td>
                                    <td class="small">{{ $prejoiningTravelDoc->country_name }}</td>
                                    <td class="small">{{ $prejoiningTravelDoc->issue_date ? $prejoiningTravelDoc->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">
                                        <span title="Created: {{ \Carbon\Carbon::parse($prejoiningTravelDoc->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($prejoiningTravelDoc->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $prejoiningTravelDoc?->added_by ? $prejoiningTravelDoc->fname.' '.$prejoiningTravelDoc->lname : '' }}"
                                            style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                            {{ $prejoiningTravelDoc->expiry_date ? $prejoiningTravelDoc->expiry_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <a href="{{ url(str_replace('public/', 'storage/', $prejoiningTravelDoc->file_path)) }}" target="_blank" class="text-info">View</a>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;" data-id="{{ $prejoiningTravelDoc->id }}" class="delete-prejoining-travel-documents text-danger">Delete</a> |
                                        <a href="javascript:;"
                                            data-id="{{ $prejoiningTravelDoc->id }}"
                                            data-candidate_id="{{$prejoiningTravelDoc->candidate_id}}"
                                            data-country_name="{{$prejoiningTravelDoc->country_name}}"
                                            data-document_id="{{$prejoiningTravelDoc->document_id}}"
                                            data-issue_date="{{$prejoiningTravelDoc->issue_date ? $prejoiningTravelDoc->issue_date->timezone('Asia/Kolkata')->format('m/d/Y') : ''}}"
                                            data-expiry_date="{{$prejoiningTravelDoc->expiry_date ? $prejoiningTravelDoc->expiry_date->timezone('Asia/Kolkata')->format('m/d/Y') : ''}}"
                                            class="edit-prejoining-travel-docs text-primary">Edit</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                    <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                </form>
            </div>

            {{-- post-sign off documents  --}}
            <div class="tab-pane fade mt-2" id="post-sign-off-documents" role="tabpanel" aria-labelledby="post-sign-off-documents-tab">
                <div class="d-sm-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Sign Off Documents</h6>
                    <button name="add-post-sign-off-documents" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i
                            class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                </div>
                <form class="needs-validation" id="signOffForm" enctype="multipart/form-data" name="form-post-signoff-documents" method="POST"
                    autocomplete="off" onsubmit="return false;" novalidate>
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mt-2" id="post_sign_off_documents" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 12%;">Vessel Name</th>
                                    <th class="small" style="width: 6%;">Imo Number</th>
                                    <th class="small" style="width: 12%;">Sign Off Rank</th>
                                    <th class="small" style="width: 8%;">Sign On Date</th>
                                    <th class="small" style="width: 8%;">Sign Off Date</th>
                                    <th class="small" style="width: 12%;">Sign Off Port</th>
                                    <th class="small" style="width: 8%;">Sign Off Country</th>
                                    <th class="small" style="width: 8%;">Arrival Date in Home Country</th>
                                    <th class="small" style="width: 8%;">Contract Completion Date</th>
                                    <th class="small" style="width: 18%;">Sign Off Reason</th>
                                    <th class="small" style="width: 18%;">Remark</th>
                                    <th class="small" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($postSignOffDocs as $postSignOffDoc)
                                <tr>
                                    <td class="small">{{ $postSignOffDoc->vessel_name }}</td>
                                    <td class="small">{{ $postSignOffDoc->imo_number }}</td>
                                    <td class="small">{{ $postSignOffDoc?->rank?->name }}</td>
                                    <td class="small">{{ $postSignOffDoc->sign_on_date ? $postSignOffDoc->sign_on_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $postSignOffDoc->sign_off_date ? $postSignOffDoc->sign_off_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $postSignOffDoc->sign_off_port }}</td>
                                    <td class="small">{{ $postSignOffDoc->country_name }}</td>
                                    <td class="small">
                                        @if ($postSignOffDoc?->arrival_date)
                                        {{ $postSignOffDoc->arrival_date->timezone('Asia/Kolkata')->format('d-m-Y') }}
                                        @endif
                                    </td>
                                    <td class="small">
                                        @if ($postSignOffDoc?->contract_completion_date)
                                        {{ $postSignOffDoc->contract_completion_date->timezone('Asia/Kolkata')->format('d-m-Y') }}
                                        @endif
                                    </td>
                                    <td class="small">{{ $postSignOffDoc->sign_off_reason }}</td>
                                    <td class="small">
                                        <span
                                            title="Remark: {{ strip_tags($postSignOffDoc->remark) }}
Created: {{ \Carbon\Carbon::parse($postSignOffDoc->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($postSignOffDoc->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $postSignOffDoc?->added_by ? $postSignOffDoc?->user->fname.' '.$postSignOffDoc->user->lname : '' }}"
                                            style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                            {{ \Illuminate\Support\Str::limit($postSignOffDoc->remark, 30) }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;"
                                            class="edit-sign-off text-primary"
                                            data-id="{{ $postSignOffDoc->id }}"
                                            data-country_id="{{ $postSignOffDoc->country_id }}"
                                            data-sign_off_rank="{{ $postSignOffDoc->sign_off_rank }}"
                                            data-vessel_name="{{ $postSignOffDoc->vessel_name }}"
                                            data-imo_number="{{ $postSignOffDoc->imo_number }}"
                                            data-sign_off_port="{{ $postSignOffDoc->sign_off_port }}"
                                            data-remark="{{ $postSignOffDoc->remark }}"
                                            data-sign_off_reason="{{ $postSignOffDoc->sign_off_reason}}"
                                            data-issue_date="{{ $postSignOffDoc->issue_date?->format('Y-m-d') }}"
                                            data-sign_off_date="{{ $postSignOffDoc->sign_off_date?->format('Y-m-d') }}"
                                            data-arrival_date="{{ $postSignOffDoc->arrival_date?->format('Y-m-d') }}"
                                            data-contract_completion_date="{{ $postSignOffDoc->contract_completion_date?->format('Y-m-d') }}"
                                            data-sign_on_date="{{ $postSignOffDoc->sign_on_date?->format('Y-m-d') }}">
                                            Edit
                                        </a> |
                                        <a href="javascript:;" data-id="{{ $postSignOffDoc->id }}" class="delete-postsignoff-document text-danger">Delete</a> |
                                        <a href="javascript:void(0);" class="open-signoff-documents-modal" data-signoff-id="{{ $postSignOffDoc->id }}">
                                            Documents
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                    <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                </form>
            </div>

            {{-- Modal for Sign off document add --}}
            <div class="modal fade" id="signOffDocumentsModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content modal-compact">

                        <div class="modal-header py-2 px-3">
                            <h6 class="modal-title">Post Sign-Off Documents</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body p-2">

                            <div class="row mb-2 small">
                                <div class="col-md-4"><strong>Sign Off ID:</strong> <span id="signoff-display"></span></div>
                            </div>

                            <hr class="my-2">

                            <!-- Existing Documents -->
                            <h6 class="mb-2">Documents</h6>
                            <table class="table table-bordered table-sm small mb-2">
                                <thead>
                                    <tr>
                                        <th>Document Name</th>
                                        <th>View</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-signoff-documents-list">
                                    <!-- Loaded dynamically -->
                                </tbody>
                            </table>

                            <hr class="my-2">

                            <!-- Upload New Document -->
                            <form id="add-signoff-document-form" enctype="multipart/form-data" class="small">
                                @csrf
                                <input type="hidden" name="signoff_id" id="form-signoff-id">

                                <div class="form-group mt-1 mb-1">
                                    <label for="document_id" class="mb-1">Select Document</label>
                                    <select name="document_id" id="document_id" class="custom-select form-control form-control-sm" required>
                                        <option value="">Select document</option>
                                        @foreach($post_sign_off_documents as $key => $row)
                                        <option value="{{ $key }}">{{ $row }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group mt-1 mb-1">
                                    <label for="doc_file" class="mb-1">Upload File</label>
                                    <input type="file" class="form-control form-control-sm" name="file_path" required>
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm">Add Document</button>
                            </form>

                        </div>

                    </div>
                </div>
            </div>

            {{-- post-sign on documents  --}}
            <div class="tab-pane fade mt-2" id="post-sign-on-documents" role="tabpanel" aria-labelledby="post-sign-on-documents-tab">
                <div class="d-sm-flex align-items-center justify-content-between">
                    <h6 class="mb-0">Sign On Documents</h6>
                    @if(!($signOffDue && $signOffDue > $today && auth()->user()->role == "user" && $data['candidate']['availabilityStatus']['name'] === 'On-board with us'))
                    <button name="add-post-sign-on-documents" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i
                            class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                    @endif
                </div>
                <form class="needs-validation" id="signOnForm" enctype="multipart/form-data" name="form-post-sign-on-documents" method="POST"
                    autocomplete="off" onsubmit="return false;" novalidate>
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mt-2" id="post_sign_on_documents" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    {{-- <th class="small" style="width: 8%;">Issue Date</th>  --}}
                                    <th class="small" style="width: 12%;">Vessel Name</th>
                                    <th class="small" style="width: 12%;">Imo Number</th>
                                    <th class="small" style="width: 12%;">Sign On Rank</th>
                                    <th class="small" style="width: 8%;">Contract Start Date</th>
                                    <th class="small" style="width: 8%;">Sign On Date</th>
                                    <th class="small" style="width: 12%;">Sign On Port</th>
                                    <th class="small" style="width: 8%;">Sign On Country</th>
                                    <th class="small" style="width: 8%;">Sign Off Due Date</th>
                                    <th class="small" style="width: 8%;">Period</th>
                                    <th class="small" style="width: 18%;">Remark</th>
                                    <th class="small" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($postSignOnDocs as $postSignOnDoc)
                                <tr>
                                    {{-- <td class="small">{{ $postSignOnDoc->issue_date ? $postSignOnDoc->issue_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td> --}}
                                    <td class="small">{{ $postSignOnDoc->vessel_name }}</td>
                                    <td class="small">{{ $postSignOnDoc->imo_number }}</td>
                                    <td class="small">{{ $postSignOnDoc?->rank?->name }}</td>
                                    <td class="small">{{ $postSignOnDoc->contract_start_date ? $postSignOnDoc->contract_start_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $postSignOnDoc->sign_on_date ? $postSignOnDoc->sign_on_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $postSignOnDoc->sign_on_port }}</td>
                                    <td class="small">{{ $postSignOnDoc->country_name }}</td>
                                    <td class="small">{{$postSignOnDoc->sign_off_due ? $postSignOnDoc->sign_off_due->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">
                                        @if ($postSignOnDoc->sign_off_due)
                                        @php
                                        $now = \Carbon\Carbon::now('Asia/Kolkata')->startOfDay();
                                        $dueDate = \Carbon\Carbon::parse($postSignOnDoc->sign_off_due)->timezone('Asia/Kolkata')->startOfDay();

                                        if ($dueDate->lessThanOrEqualTo($now)) {
                                        // Due date is today or already passed
                                        echo '0Y 0M 0D';
                                        } else {
                                        $diff = $now->diff($dueDate);
                                        echo $diff->y . 'Y ' . $diff->m . 'M ' . $diff->d . 'D';
                                        }
                                        @endphp
                                        @else
                                        -
                                        @endif
                                    </td>
                                    <td class="small">
                                        <span
                                            title="Remark: {{ strip_tags($postSignOnDoc->remark) }}
Created: {{ \Carbon\Carbon::parse($postSignOnDoc->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($postSignOnDoc->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $postSignOnDoc?->fname ? $postSignOnDoc->fname.' '.$postSignOnDoc->lname : '' }}"
                                            style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                            {{ \Illuminate\Support\Str::limit($postSignOnDoc->remark, 30) }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;"
                                            class="edit-sign-on text-primary"
                                            data-id="{{ $postSignOnDoc->id }}"
                                            data-country_id="{{ $postSignOnDoc->country_id }}"
                                            data-sign_on_rank="{{ $postSignOnDoc->sign_on_rank }}"
                                            data-vessel_name="{{ $postSignOnDoc->vessel_name }}"
                                            data-imo_number="{{ $postSignOnDoc->imo_number }}"
                                            data-sign_on_port="{{ $postSignOnDoc->sign_on_port }}"
                                            data-remark="{{ $postSignOnDoc->remark }}"
                                            data-issue_date="{{ $postSignOnDoc->issue_date?->format('Y-m-d') }}"
                                            data-sign_on_date="{{ $postSignOnDoc->sign_on_date?->format('Y-m-d') }}"
                                            data-sign_off_due="{{ $postSignOnDoc->sign_off_due?->format('Y-m-d') }}"
                                            data-contract_start_date="{{ $postSignOnDoc->contract_start_date?->format('Y-m-d') }}">
                                            Edit
                                        </a> |
                                        <a href="javascript:;" data-id="{{ $postSignOnDoc->id }}" class="delete-postsignon-document text-danger">Delete</a> |
                                        <a href="javascript:void(0);" class="open-documents-modal" data-signon-id="{{ $postSignOnDoc->id }}">
                                            Documents
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                    <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                </form>
            </div>

            {{-- Modal for Sign on document add --}}
            <div class="modal fade" id="documentsModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content modal-compact">

                        <div class="modal-header py-2 px-3">
                            <h6 class="modal-title">Post Sign-On Documents</h6>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span>&times;</span>
                            </button>
                        </div>

                        <div class="modal-body p-2">

                            <div class="row mb-2 small">
                                <div class="col-md-4"><strong>Sign On ID:</strong> <span id="signon-display"></span></div>
                            </div>

                            <hr class="my-2">

                            <!-- Existing Documents -->
                            <h6 class="mb-2">Documents</h6>
                            <table class="table table-bordered table-sm small mb-2">
                                <thead>
                                    <tr>
                                        <th>Document Name</th>
                                        <th>View</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-documents-list">
                                    <!-- Loaded dynamically -->
                                </tbody>
                            </table>

                            <hr class="my-2">

                            <!-- Upload New Document -->
                            <form id="add-document-form" enctype="multipart/form-data" class="small">
                                @csrf
                                <input type="hidden" name="signon_id" id="form-signon-id">

                                <div class="form-group mt-1 mb-1">
                                    <label for="document_id" class="mb-1">Select Document</label>
                                    <select name="document_id" id="document_id" class="custom-select form-control form-control-sm" required>
                                        <option value="">Select document</option>
                                        @foreach($post_sign_on_documents as $key => $row)
                                        <option value="{{ $key }}">{{ $row }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group mt-1 mb-1">
                                    <label for="doc_file" class="mb-1">Upload File</label>
                                    <input type="file" class="form-control form-control-sm" name="file_path" required>
                                </div>

                                <button type="submit" class="btn btn-primary btn-sm">Add Document</button>
                            </form>

                        </div>

                    </div>
                </div>
            </div>

            {{-- record of sea services  --}}
            <div class="tab-pane fade mt-2" id="record-of-sea-services" role="tabpanel" aria-labelledby="record-of-sea-services-tab">
                <div class="d-sm-flex align-items-center justify-content-between mb-2">
                    <h6 class="mb-0">Record of sea-services</h6>
                    <button name="add-record-of-sea-services" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i
                            class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                </div>
                <form class="needs-validation" enctype="multipart/form-data" name="form-record-of-sea-services" method="POST"
                    autocomplete="off" onsubmit="return false;" novalidate>
                    <div class="table-responsive">
                        <table id="record-of-sea-services" class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 10%;">Rank</th>
                                    <th class="small" style="width: 12%;">Vessel Name</th>
                                    <th class="small" style="width: 10%;">Flag</th>
                                    <th class="small" style="width: 12%;">Vessel Type</th>
                                    <th class="small" style="width: 8%;">GRT</th>
                                    <th class="small" style="width: 8%;">DWT</th>
                                    <th class="small" style="width: 8%;">BHP</th>
                                    <th class="small" style="width: 12%;">Engine Type</th>
                                    <th class="small" style="width: 12%;">Sign on Date</th>
                                    <th class="small" style="width: 12%;">Sign off Date</th>
                                    <th class="small" style="width: 10%;">Period</th>
                                    <th class="small" style="width: 14%;">Reason of Sign off</th>
                                    <th class="small" style="width: 14%;">Owner/Company</th>
                                    <th class="small" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($RecordOfSeaServieces as $RecordOfSeaServiece)
                                <tr>
                                    <td class="small" data-id="{{ $RecordOfSeaServiece->rank }}">
                                        {{ $ranks->firstWhere('id', $RecordOfSeaServiece->rank)?->name ?? $RecordOfSeaServiece->rank }}
                                    </td>
                                    <td class="small">{{ $RecordOfSeaServiece->vessel_name ?? '' }}</td>
                                    <td class="small">{{ $RecordOfSeaServiece->flag ?? '' }}</td>
                                    <td class="small" data-id="{{ $RecordOfSeaServiece->vessel_type }}">
                                        {{ collect($vesselType)->firstWhere('id', $RecordOfSeaServiece->vessel_type)['name'] ?? $RecordOfSeaServiece->vessel_type }}
                                    </td>
                                    <td class="small">{{ $RecordOfSeaServiece->grt ?? '' }}</td>
                                    <td class="small">{{ $RecordOfSeaServiece->dwt ?? '' }}</td>
                                    <td class="small">{{ $RecordOfSeaServiece->bhp ?? '' }}</td>
                                    <td class="small">{{ $RecordOfSeaServiece->engine_type ?? '' }}</td>
                                    <td class="small">{{ $RecordOfSeaServiece->sign_on_date ? $RecordOfSeaServiece->sign_on_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $RecordOfSeaServiece->sign_off_date ? $RecordOfSeaServiece->sign_off_date->timezone('Asia/Kolkata')->format('d-m-Y') : '' }}</td>
                                    <td class="small">{{ $RecordOfSeaServiece->period ?? '' }}</td>
                                    <td class="small" data-id="{{ $RecordOfSeaServiece->reason_of_sign_off }}">
                                        {{ $RecordOfSeaServiece->reason_of_sign_off ?? '' }}
                                    </td>
                                    <td class="small">
                                        <span
                                            title="Created: {{ \Carbon\Carbon::parse($RecordOfSeaServiece->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($RecordOfSeaServiece->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $RecordOfSeaServiece?->added_by ? $RecordOfSeaServiece->fname.' '.$RecordOfSeaServiece->lname : '' }}
Owner Company: {{ $RecordOfSeaServiece->owner_company ?? '' }}"
                                            style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">

                                            {{ \Illuminate\Support\Str::limit($RecordOfSeaServiece->owner_company ?? '', 12, '...') }}
                                        </span>
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;" class="edit-record text-primary" data-id="{{ $RecordOfSeaServiece->id }}">Edit</a> |
                                        <a href="javascript:;" data-id="{{ $RecordOfSeaServiece->id }}" class="delete-record-of-sea-services text-danger">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                    <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                </form>
            </div>

            {{-- record of sea services  --}}
            <div class="tab-pane fade mt-2" id="planings" role="tabpanel" aria-labelledby="planings-tab">
                <div class="d-sm-flex align-items-center justify-content-between mb-2">
                    <h6 class="mb-0">Proposal</h6>
                    <button name="add-planings" class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm"><i
                            class="far fa-file-alt fa-sm text-white-50"></i> Add New</button>
                </div>
                <form class="needs-validation" enctype="multipart/form-data" name="form-planings" method="POST"
                    autocomplete="off" onsubmit="return false;" novalidate>
                    <div class="table-responsive">
                        <table id="planings" class="table table-bordered table-sm" style="font-size: 12px; table-layout: fixed; width: 100%;">
                            <thead>
                                <tr>
                                    <th class="small" style="width: 10%;">Rank</th>
                                    <th class="small" style="width: 12%;">Vessel Name</th>
                                    <th class="small" style="width: 12%;">Contract Duration</th>
                                    <th class="small" style="width: 12%;">Tentative Joining Schedule</th>
                                    <th class="small" style="width: 8%;">Wages</th>
                                    <th class="small" style="width: 8%;">Proposal Status</th>
                                    <th class="small" style="width: 8%;">Proposal Date</th>
                                    <th class="small" style="width: 8%;">Approval Date</th>
                                    <th class="small" style="width: 10%;">Rejection / Cancellation</th>
                                    <th class="small" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($planings as $planing)
                                <tr>
                                    <td class="small" data-field="rank" data-value="{{ $planing->rank }}">
                                        {{ $ranks->firstWhere('id', $planing->rank)?->name ?? '' }}
                                    </td>
                                    <td class="small" data-field="vessel_name" data-value="{{ $planing->vessel_name }}">
                                        {{ $planing->vessel_name }}
                                    </td>
                                    <td class="small" data-field="contract_duration" data-value="{{ $planing->contract_duration }}">
                                        {{ $planing->contract_duration }}
                                    </td>
                                    <td class="small" data-field="tentative_joining_schedule" data-value="{{ $planing->tentative_joining_schedule }}">
                                        {{ $planing->tentative_joining_schedule ? \Carbon\Carbon::parse($planing->tentative_joining_schedule)->format('d-m-Y') : '' }}
                                    </td>
                                    <td class="small" data-field="wages" data-value="{{ $planing->wages }}">
                                        <span
                                            title="Created: {{ \Carbon\Carbon::parse($planing->created_at)->format('d-m-Y H:i') }}
Updated: {{ \Carbon\Carbon::parse($planing->updated_at)->format('d-m-Y H:i') }}
Added By: {{ $planing?->added_by ? $planing->fname.' '.$planing->lname : '' }}"
                                            style="cursor: pointer; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: inline-block; max-width: 200px;">
                                            {{ $planing->wages }}
                                        </span>
                                    </td>
                                    <td class="small" data-field="proposal_status" data-value="{{ $planing->proposal_status }}">
                                        {{ str_replace('_', ' ', ucfirst($planing->proposal_status)) }}
                                    </td>
                                    <td class="small" data-field="proposal_date" data-value="{{ $planing->proposal_date }}">
                                        {{ $planing->proposal_date ? \Carbon\Carbon::parse($planing->proposal_date)->format('d-m-Y') : '' }}
                                    </td>
                                    <td class="small" data-field="approval_date" data-value="{{ $planing->approval_date }}">
                                        {{ $planing->approval_date ? \Carbon\Carbon::parse($planing->approval_date)->format('d-m-Y') : '' }}
                                    </td>
                                    <td class="small" data-field="tentative_travel_date" data-value="{{ $planing->tentative_travel_date }}">
                                        {{ $planing->tentative_travel_date ? \Carbon\Carbon::parse($planing->tentative_travel_date)->format('d-m-Y') : '' }}
                                    </td>
                                    <td class="small">
                                        <a href="javascript:;" class="edit-planing text-primary" data-id="{{ $planing->id }}">Edit</a>
                                        @if($planing->upload_file)
                                        | <a href="{{ url('storage', $planing->upload_file) }}" target="_blank" class="text-info">View</a>
                                        @endif
                                        | <a href="javascript:;" class="delete-planing text-danger" data-id="{{ $planing->id }}">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                    <div class="row-fluid float-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                </form>
            </div>

            {{-- remarks  --}}
            <div class="tab-pane fade" id="remarks" role="tabpanel" aria-labelledby="remarks-tab">
                <!-- <h6 class="mb-0">Remarks</h6> -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4 mt-2">
                    <h6 class="mb-0">Candidate Remarks</h6>
                    <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#addRemarksModal">
                        Add Remark
                    </button>
                </div>
                <div class="modal fade" id="addRemarksModal" tabindex="-1" role="dialog" aria-labelledby="addRemarksModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document"> <!-- modal-lg for bigger editor -->
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addRemarksModalLabel">Add Remark</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <form class="needs-validation" name="form-add-remarks" method="POST" enctype="multipart/form-data" autocomplete="off" onsubmit="return false;" novalidate>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="Remarks">Remarks</label>
                                        <div id="editor"></div>
                                    </div>

                                    <input type="hidden" name="remark">
                                    <div class="form-group">
                                        <label for="file_upload">Upload File</label>
                                        <input type="file" class="form-control" name="file_upload">
                                    </div>

                                    <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered table-sm small mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="small" style="width: 95%">Remarks</th>
                            <th class="small" style="width: 5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($remarks as $remark)
                        <tr>
                            <!-- Remark with hover details -->
                            <td class="small" style="max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; cursor: pointer;"
                                title="Full Remark: {{ strip_tags($remark->remarks) }}
{{ $remark->added_by ? 'Added by: '.$remark->fname.' '.$remark->lname : 'System update' }}
{{ $remark->added_by ? 'Added' : 'Updated' }}: {{ \Carbon\Carbon::parse($remark->created_at)->format('d-m-Y H:i') }}
                                ">
                                {!! $remark->remarks !!}
                            </td>

                            <!-- File -->
                            <td class="small">
                                @if($remark->file_upload)
                                <a href="{{ url('storage/'.$remark->file_upload) }}" target="_blank">View</a>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                                @php
                                $user = auth()->user();
                                @endphp

                                @if($user && ($user->role === 'admin' || in_array($user->id, [6, 15, 16])))
                                <a href="javascript:;" data-id="{{ $remark->id }}" class="delete-remark text-danger">Delete</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
@push('scripts')
<script>
    var quill = new Quill('form[name="form-add-remarks"] #editor', {
        theme: 'snow',
        placeholder: 'Add remark'
    });
    quill.on('text-change', function(delta, oldDelta, source) {
        console.log(quill.container.firstChild.innerHTML)
        $('form[name="form-add-remarks"] input[name="remark"]').val(quill.container.firstChild.innerHTML);
    });
    $("body").on("change", "input[type='file']", function() {
        const files = this.files;
        let name = '';
        for (let i = 0; i < files.length; i++) {
            name += `"${files[i].name}"` + (i !== files.length - 1 ? ", " : "");
        }
        $(this).siblings(".custom-file-label").html(name); // safer than .parent().find()
    });

    $('form[name="form-add-remarks"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        axios({
            method: 'post',
            url: '/ajax/addRemark',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload(1);
        }).catch(error => {
            console.log(error.response.data.errors);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });

    });

    $('button[name="add-new-seafarers-ocs"]').click(function() {
        $('#SeafarersDocsList').append(`
            <div class="form-row w-full">
                <div id="sd_country" class="col-md-2 mb-3">
                    <select name="seafarers_documents[country][]" class="custom-select form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please choose a country.</div>
                </div>
                <div class="col-md-2 mb-3 sd_type">
                    <select name="seafarers_documents[document_type][]" class="custom-select form-control" required>
                        <option value="">Select Document Type</option>
                        @foreach ($documentType as $row)
                            @php
                                $excluded = ['Passport', 'Seaman Book', 'VISA Copy'];
                            @endphp
                            @if (in_array($row['name'], $excluded))
                                @continue
                            @endif
                            <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please choose a document type.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="seafarers_documents[stcw_regulation][]" class="form-control" placeholder="Stcw Code/Regulation" required>
                    <div class="invalid-feedback">Please select stcw code/regulation.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="seafarers_documents[certificate_number][]" class="form-control" placeholder="Certificate Number" required>
                    <div class="invalid-feedback">Please select Certificate Number.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="seafarers_documents[place_of_issue][]" class="form-control" placeholder="Place of Issue" required>
                    <div class="invalid-feedback">Please select Place of Issue.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="seafarers_documents[issue_date][]" class="form-control" data-provide="datepicker" placeholder="Issue Date" required>
                    <div class="invalid-feedback">Please select issue date.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="seafarers_documents[expiry_date][]" class="form-control" data-provide="datepicker" placeholder="Expiry Date" required>
                    <div class="invalid-feedback">Please select issue date.</div>
                </div>
                <div id="sd_file" class="col-md-2 mb-3">
                    <div class="custom-file">
                        <input type="file" name="seafarers_documents[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                        <div class="invalid-feedback">Please choose a document file.</div>
                    </div>
                </div>
                <div class="col-md-1 mb-3">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </div>
            </div>
        `);
    });


    $('button[name="add-new-dce-docs"]').click(function() {
        $('#DceList').append(`
            <div class="form-row w-full">
                <div id="sd_country" class="col-md-2 mb-3">
                    <select name="dce_docs[country][]" class="custom-select form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please choose a country.</div>
                </div>
                <div class="col-md-2 mb-3 sd_type">
                    <select name="dce_docs[document_type][]" class="custom-select form-control" required>
                        <option value="">Select Document Type</option>
                        @foreach ($documentType as $row)
                            @php
                                $excluded = ['Passport', 'Seaman Book', 'VISA Copy'];
                            @endphp
                            @if (in_array($row['name'], $excluded))
                                @continue
                            @endif
                            <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please choose a document type.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="dce_docs[certificate_number][]" class="form-control" placeholder="Certificate Number" required>
                    <div class="invalid-feedback">Please select Certificate Number.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="dce_docs[place_of_issue][]" class="form-control" placeholder="Place of Issue" required>
                    <div class="invalid-feedback">Please select Place of Issue.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="dce_docs[issue_date][]" class="form-control" data-provide="datepicker" placeholder="Issue Date" required>
                    <div class="invalid-feedback">Please select issue date.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="dce_docs[expiry_date][]" class="form-control" data-provide="datepicker" placeholder="Expiry Date" required>
                    <div class="invalid-feedback">Please select issue date.</div>
                </div>
                <div id="sd_file" class="col-md-2 mb-3">
                    <div class="custom-file">
                        <input type="file" name="dce_docs[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                        <div class="invalid-feedback">Please choose a document file.</div>
                    </div>
                </div>
                <div class="col-md-1 mb-3">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </div>
            </div>
        `);
    });

    $('button[name="add-new-value-docs"]').click(function() {
        $('#valueList').append(`
            <div class="form-row w-full">
                <div id="sd_country" class="col-md-2 mb-3">
                    <select name="value_added_docs[country][]" class="custom-select form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please choose a country.</div>
                </div>
                <div class="col-md-2 mb-3 sd_type">
                    <select name="value_added_docs[document_type][]" class="custom-select form-control" required>
                        <option value="">Select Document Type</option>
                        @foreach ($documentType as $row)
                            @php
                                $excluded = ['Passport', 'Seaman Book', 'VISA Copy'];
                            @endphp
                            @if (in_array($row['name'], $excluded))
                                @continue
                            @endif
                            <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please choose a document type.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="value_added_docs[certificate_number][]" class="form-control" placeholder="Certificate Number" required>
                    <div class="invalid-feedback">Please select Certificate Number.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="value_added_docs[place_of_issue][]" class="form-control" placeholder="Place of Issue" required>
                    <div class="invalid-feedback">Please select Place of Issue.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="value_added_docs[issue_date][]" class="form-control" data-provide="datepicker" placeholder="Issue Date" required>
                    <div class="invalid-feedback">Please select issue date.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <input type="text" name="value_added_docs[expiry_date][]" class="form-control" data-provide="datepicker" placeholder="Expiry Date" required>
                    <div class="invalid-feedback">Please select issue date.</div>
                </div>
                <div id="sd_file" class="col-md-2 mb-3">
                    <div class="custom-file">
                        <input type="file" name="value_added_docs[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                        <div class="invalid-feedback">Please choose a document file.</div>
                    </div>
                </div>
                <div class="col-md-1 mb-3">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </div>
            </div>
        `);
    });


    $('button[name="add-new-nok-docs"]').click(function() {
        $('table#nok_docs tbody').append(`
            <tr>
                <input type="hidden" name="candidate_id" value="{{$data['candidate']['id']}}" class="form-control" placeholder="Name" required>
                
                <td class="align-middle">
                    <input type="text" name="nok_docs[name][]" class="form-control" placeholder="Name" required>
                </td>
                <td>
                    <select name="nok_docs[relationship_id][]" class="custom-select form-control" required>
                        <option value="">Select Relationship</option>
                    @foreach ($relationships as $relationship )
                        <option value="{{$relationship->id}}">{{$relationship->relationship}}</option>
                    @endforeach
                    </select>
                </td>
                <td>
                    <select name="nok_docs[gender][]" class="custom-select form-control" required>
                        <option value="">Select Gender</option>
                        <option value="male"  >Male</option>
                        <option value="female" >Female</option>
                    </select>
                
                </td>
                <td>
                    <select name="nok_docs[nok][]" class="custom-select form-control" required>
                        <option value="">NOK</option>
                        <option value="yes" >YES</option>
                        <option value="no" >NO</option>
                    </select>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[beneficiary][]" class="form-control"
                         placeholder="Beneficiary" required>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[emergency_contact][]" class="form-control"
                     placeholder="Emergency Contact" required>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[contact_number][]" class="form-control"
                     placeholder="Contact" required>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[dob][]" class="form-control"
                        data-provide="datepicker" placeholder="Date of Birth" required>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[remark][]" class="form-control"
                         placeholder="Remark" required>
                </td>

                <td>
                    <div class="custom-file">
                        <input type="file" name="nok_docs[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                    </div>
                </td>
                
                <td class="align-middle">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </td>
            </tr>
        `);
    });

    $(document).on('click', '.edit-nok-docs', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
            @csrf
                <input type="hidden" name="nok_docs[id][]" value="${data.id}">
                <td class="align-middle">
                    <input type="text" name="nok_docs[name][]" class="form-control" placeholder="Name" value="${data.name}" required>
                </td>
                
                <td>
                    <select name="nok_docs[relationship_id][]" class="custom-select form-control" required>
                        <option value="">Select Relationship</option>
                    @foreach ($relationships as $relationship )
                        <option value="{{$relationship->id}}"  ${data.relationship_id == {{$relationship->id}} ? 'selected' : ''}>{{$relationship->relationship}}</option>
                    @endforeach
                    </select>
                </td>
                
                <td>
                    <select name="nok_docs[gender][]" class="custom-select form-control" required>
                        <option value="">Select Gender</option>
                        <option value="male"  ${data.gender == 'male' ? 'selected' : ''}>Male</option>
                        <option value="female"  ${data.gender == 'female' ? 'selected' : ''}>Female</option>
                    </select>
                </td>
                
                <td>
                    <select name="nok_docs[nok][]" class="custom-select form-control" required>
                        <option value="">NOK</option>
                        <option value="yes"  ${data.nok == 'yes' ? 'selected' : ''}>YES</option>
                        <option value="no"  ${data.nok == 'no' ? 'selected' : ''}>NO</option>
                    </select>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[beneficiary][]" class="form-control" value=${data.beneficiary}
                         placeholder="Beneficiary" required>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[emergency_contact][]" class="form-control" value="${data.emergency_contact}"
                    required>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[contact_number][]" class="form-control" value="${data.contact_number}"
                    required>
                </td>
                
                <td>
                    <input type="text" name="nok_docs[dob][]" class="form-control" value="${data.dob}"
                    data-provide="datepicker" placeholder="Date of Birth">
                </td>
                
                <td>
                    <input type="text" name="nok_docs[remark][]" value="${data.remark}" class="form-control"  required>
                </td>
                
                <td>
                    <div class="custom-file">
                        <input type="file" name="nok_docs[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                    </div>
                </td>
                
                <td class="align-middle">
                    <a type="button" class="text-primary update-nok-docs" href="javascript:;">Save</a>
                </td>
            </tr>
        `);
    });

    $('form[name="form-nok-docs"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/nokDocs',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    $(document).on('click', '.update-nok-docs', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('nokDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateNokDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    })


    $('.delete-nok-docs').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deleteNokDocs',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });

    $('form[name="form-dce-docs"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/addDceDoc',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    $('form[name="form-value-docs"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/addValueAdded',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    $('form[name="form-seafarers-docs"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/addSeafarersDocs',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    $('button[name="add-new-document_verification"]').click(function() {
        $('#DocumentVerificationList').append(`
            <div class="form-row">
                <input type="hidden" name="candidate_id" value="{{ $data['candidate']['id'] }}">
                <div class="col-md-2 mb-3 sd_type">
                    <select name="document_verification[document_id][]" class="custom-select form-control" required>
                        <option value="">Select Document Type</option>
                        @foreach ($verification_document as $key => $row)
                            <option value="{{ $key }}">{{ $row }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback">Please choose a document type.</div>
                </div>
                <div id="sd_type" class="col-md-2 mb-3">
                    <input type="text" name="document_verification[document_number][]" class="form-control" placeholder="Document Number" required>
                    <div class="invalid-feedback">Please select Document Number.</div>
                </div>
                <div id="sd_type" class="col-md-2 mb-3">
                    <input type="text" name="document_verification[verification_date][]" class="form-control" data-provide="datepicker" placeholder="Verification Date" required>
                    <div class="invalid-feedback">Please select Document Verification.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <select name="document_verification[verification_mode][]" class="custom-select form-control" required>
                        <option value="">Select Verification Mode</option>
                        <option value="by_email">By Email</option>
                        <option value="by_website">By Website</option>
                        <option value="physical_letter">Physical Letter</option>
                        <option value="by_telecon">By Telecon</option>
                        <option value="other">Other</option>
                    </select>
                    <div class="invalid-feedback">Please select verification mode.</div>
                </div>
                <div id="sd_type" class="col-md-1 mb-3">
                    <select name="document_verification[verified][]" class="custom-select form-control" required>
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>
                <div id="sd_type" class="col-md-2 mb-3">
                    <input type="text" name="document_verification[remark][]" class="form-control" placeholder="Remark" required>
                    <div class="invalid-feedback">Please select Remark.</div>
                </div>
                <div id="sd_file" class="col-md-2 mb-3">
                    <div class="custom-file">
                        <input type="file" name="document_verification[file_upload][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                        <div class="invalid-feedback">Please choose a document file.</div>
                    </div>
                </div>
                <div class="col-md-1 mb-3">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </div>
            </div>
        `);
    });

    $('form[name="form-document_verification"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);

        // disable button + spinner
        $(_this).find('button[type="submit"]')
            .prop('disabled', true)
            .append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');

        // remove old validation states
        $(_this).find('.is-invalid').removeClass('is-invalid');

        axios.post('/ajax/addDocumentVerification', bodyFormData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(function(response) {
                $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
                window.location.reload();
            }).catch(error => {
                $(_this).addClass('was-validated');
                alert(error.response.data.message);
                $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            });
    });

    $('button[name="add-pre-joining-medicals"]').on('click', function() {
        $('table#pre_joining_medicals tbody').append(`
            <tr>
                <td class="align-middle">
                    <select name="pre_joining_medical[medical_id][]" class="custom-select form-control" required>
                        <option value="">Select medicals</option>
                        @foreach($pre_joining_medicals as $key=>$row)
                        <option value="{{ $key }}">{{ $row }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="pre_joining_medical[certificate_number][]" class="form-control"
                         placeholder="Certificate Number" required>
                </td>
                <td>
                    <select name="pre_joining_medical[country][]" class="custom-select form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="pre_joining_medical[issue_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Issue Date" required>
                </td>
                <td>
                    <input type="text" name="pre_joining_medical[expiry_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Expiry Date" required>
                </td>
                <td>
                    <div class="custom-file">
                        <input type="file" name="pre_joining_medical[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                    </div>
                </td>
                <td class="align-middle">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </td>
            </tr>
        `);
    });



    $('form[name="form-prejoining-medicals"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/prejoiningMedicals',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    $('button[name="add-flag-state-crew-documents"]').on('click', function() {
        $('table#flag_state_crew_documents tbody').append(`
            <tr>
                <td><input type="text" name="flag_state_crew_documents[flag_doc_country][]" class="form-control" placeholder="Flag Doc Country" required></td>
                <td><input type="text" name="flag_state_crew_documents[flag_doc_name][]" class="form-control" placeholder="Flag Doc Name" required></td>
                <td><input type="text" name="flag_state_crew_documents[flag_doc_grade][]" class="form-control datepicker" placeholder="Flag Doc Grade" required></td>
               <td>
                    <input type="text" name="flag_state_crew_documents[issue_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Issue Date" required>
                </td>
                <td>
                    <input type="text" name="flag_state_crew_documents[expiry_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Expiry Date" required>
                </td>
                <td class="align-middle">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </td>
            </tr>
        `);
    });
    $('form[name="form-flag-state-crew-documents"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/flagStateCrewDocuments',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            console.log('Success', response.data);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    $('.edit-flag-state-crew-documents').on('click', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
            <input type="hidden" name="id" value="${data.id}" >
            <tr>
                <td>
                    <input type="text" name="flag_state_crew_documents[flag_doc_country][]" value="${data.flag_doc_country}" class="form-control" placeholder="Flag Doc Country" required>
                </td>
                <td><input type="text" name="flag_state_crew_documents[flag_doc_name][]" value="${data.flag_doc_name}" class="form-control" placeholder="Flag Doc Name" required></td>
                <td><input type="text" name="flag_state_crew_documents[flag_doc_grade][]" value="${data.flag_doc_grade}" class="form-control datepicker" placeholder="Flag Doc Grade" required></td>
                <td>
                    <input type="text" name="flag_state_crew_documents[issue_date][]" class="form-control" value="${data.flag_doc_issue_date}"
                        data-provide="datepicker" placeholder="Issue Date" required>
                </td>
                <td>
                    <input type="text" name="flag_state_crew_documents[expiry_date][]" class="form-control" value="${data.flag_doc_expiry_date}"
                        data-provide="datepicker" placeholder="Expiry Date" required>
                </td>
                <td class="align-middle">
                    <a type="button" class="text-primary update-flag-state-crew-documents">Save</a>
                </td>
            </tr>
        `)
    })


    $(document).on('click', '.update-flag-state-crew-documents', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let formElement = document.getElementById('FlagStateCrewDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateFlagStateDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Sign Off Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    })

    $('button[name="add-pre-joining-travel-documents"]').on('click', function() {
        $('table#pre_joining_travel_documents tbody').append(`
            <tr>
                <td class="align-middle">
                    <select name="pre_joining_travel_documents[document_id][]" class="custom-select form-control" required>
                        <option value="">Select Documents</option>
                        @foreach($pre_joining_travel_documents as $key=>$row)
                        <option value="{{ $key }}">{{ $row }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="pre_joining_travel_documents[country][]" class="custom-select form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="pre_joining_travel_documents[issue_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Issue Date" required>
                </td>
                <td>
                    <input type="text" name="pre_joining_travel_documents[expiry_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Expiry Date" required>
                </td>
                <td>
                    <div class="custom-file">
                        <input type="file" name="pre_joining_travel_documents[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                    </div>
                </td>
                <td class="align-middle">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </td>
            </tr>
        `);
    });

    $(document).on('click', '.edit-prejoining-travel-docs', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
                <input type="hidden" name="candidate_id" value="${data.candidate_id}" required>
                <input type="hidden" name="id" value="${data.id}" required>
                <td class="align-middle">
                    <select name="prejoining_travel_docs[document_id][]" class="custom-select form-control" required>
                        <option value="">Select Documents</option>
                        @foreach($pre_joining_travel_documents as $key=>$row)
                        <option value="{{ $key }}" ${ data.document_id == {{$key}} ? 'selected' : ''} >{{ $row }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="prejoining_travel_docs[country_name][]" class="custom-select form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}" ${ data.country_name == "{{$row['name']}}" ? 'selected' : ''}>{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="prejoining_travel_docs[issue_date][]" class="form-control" value="${data.issue_date}"
                        data-provide="datepicker" placeholder="Issue Date" required>
                </td>
                <td>
                <input type="text" name="prejoining_travel_docs[expiry_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Expiry Date" value="${data.expiry_date ?? ''}" required>
                </td>
                <td>
                    <div class="custom-file">
                        <input type="file" name="prejoining_travel_docs[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                    </div>
                </td>
                <td class="align-middle">
                    <a type="button" class="text-primary update-prejoining-travel-docs" >Save</a>
                </td>
        `)
    })

    $(document).on('click', '.update-prejoining-travel-docs', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('PrejoiningTravelDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updatePrejoiningTravelDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    })


    $(document).on('click', '.edit-visa-docs', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
                <input type="hidden" name="id" value="${data.id}" required>
                <td class="align-middle">
                    <select name="visa_docs[visa_country][]" class="form-control">
                    <option value="">Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country['id'] }}" ${data.visa_country == {{$country['id']}} ? 'selected' : ''}>
                                {{ $country['name'] }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td class="align-middle">
                    <select name="visa_docs[visa_issue_country][]" class="form-control">
                        <option value="">Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country['id'] }}" ${data.visa_issue_country == {{$country['id']}} ? 'selected' : ''}>
                                {{ $country['name'] }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td class="align-middle">
                    <input 
                        type="text" 
                        name="visa_docs[place_of_issue][]" 
                        class="form-control" 
                        placeholder="Enter Place of Issue" 
                        value="${data.place_of_issue ?? ''}">
                </td>
                <td class="align-middle">
                    <input type="text" name="visa_docs[visa_category][]" class="form-control" value=${data.visa_category}>
                </td>
                <td class="align-middle">
                    <select name="visa_docs[visa_entry_type][]" class="form-control">
                        <option value="">Select Entry</option>
                        <option value="single_entry" ${data.visa_entry_type == "single_entry" ? 'selected' : ''}>Single Entry</option>
                        <option value="multiple_entry" ${data.visa_entry_type == "multiple_entry" ? 'selected' : ''}>Multiple Entry</option>
                    </select>
                </td>
                <td class="align-middle">
                    <input type="text" name="visa_docs[certificate_number][]" class="form-control" value="${data.certificate_number}"
                    placeholder="Certificate Number" required>
                </td>
                <td>
                    <input type="text" name="visa_docs[issue_date][]" class="form-control" value="${data.issue_date}"
                    data-provide="datepicker" placeholder="Issue Date" required>
                </td>
                <td>
                    <input type="text" name="visa_docs[destination_arrival_date][]" class="form-control" value="${data.destination_arrival_date}"
                    data-provide="datepicker" placeholder="Issue Date" required>
                </td>
                <td>
                    <input type="text" name="visa_docs[border_number][]" class="form-control" value="${data.border_number}"
                     placeholder="Border Number" required>
                </td>
                <td>
                    <input type="text" name="visa_docs[expiry_date][]" class="form-control" value="${data.expiry_date}"
                        data-provide="datepicker" placeholder="Expiry Date" required>
                </td>
                <td>
                    <input type="text" name="visa_docs[remark][]" class="form-control" value="${data.remark}"
                     placeholder="Remark" required>
                </td>
                <td>
                    <div class="custom-file">
                        <input type="file" name="visa_docs[file][]" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file...</label>
                    </div>
                </td>
                <td class="align-middle">
                    <a type="button" class="text-primary update-visa-docs" >Save</a>
                </td>
        `)
    })


    $(document).on('click', '.update-visa-docs', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('VisaDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateVisaDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    })


    $('form[name="form-prejoining-travel-documents"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/prejoiningTravelDocs',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            console.log('Success', response.data);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    $('button[name="add-post-sign-off-documents"]').on('click', function() {
        $('table#post_sign_off_documents tbody').append(`
            <tr>
                <td>
                    <input type="text" name="post_sign_off_documents[vessel_name][]" class="form-control" list="vesselList" required>
                </td>
                <td>
                    <input type="text" name="post_sign_off_documents[imo_number][]" class="form-control" required>
                </td>
                <td>
                    <select name="post_sign_off_documents[sign_off_rank][]" class="custom-select form-control" required>
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $row)
                            <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="post_sign_off_documents[sign_on_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Sign On Date" required>
                </td>
                <td>
                    <input type="text" name="post_sign_off_documents[sign_off_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Sign Off Date" required>
                </td>
                <td>
                    <input type="text" name="post_sign_off_documents[sign_off_port][]" class="form-control" required>
                </td>
                <td>
                    <select name="post_sign_off_documents[country][]" class="custom-select form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                            <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="post_sign_off_documents[arrival_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Arrival Date" required>
                </td>
                <td>
                    <input type="text" name="post_sign_off_documents[contract_completion_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Contact" required>
                </td>
                <td>
                    <select name="post_sign_off_documents[sign_off_reason][]" class="form-control" required>
                        <option value="">Select Reason of Sign Off</option>
                        @foreach($reasonOfSignOffs as $reason)
                            <option value="{{ $reason }}">{{ $reason }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="post_sign_off_documents[remark][]" class="form-control" required>
                </td>
                <td>
                    <a type="button" class="text-danger mt-1" onclick="$(this).parent().parent().remove();">Delete</a>
                </td>
            </tr>
        `);
    });
    $('form[name="form-post-signoff-documents"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/postSignOffDocs',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            console.log('Success', response.data);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    // set Imo Number
    const vesselDetails = @json($signon_details);

    $(document).on("input", "input[name='post_sign_off_documents[vessel_name][]']", function() {
        let vesselName = $(this).val();
        let vessel = vesselDetails.find(v => v.vessel_name === vesselName);

        if (vessel) {
            let $row = $(this).closest("tr");

            // Populate fields
            $row.find("input[name='post_sign_off_documents[imo_number][]']")
                .val(vessel.imo_number ?? "");

            // For select fields
            $row.find("select[name='post_sign_off_documents[country][]']")
                .val(vessel.country_id ?? "").trigger("change");

            $row.find("select[name='post_sign_off_documents[sign_off_rank][]']")
                .val(vessel.sign_on_rank ?? "").trigger("change");

            $row.find("input[name='post_sign_off_documents[sign_off_port][]']")
                .val(vessel.sign_on_port ?? "");
        }
    });

    $('button[name="add-post-sign-on-documents"]').on('click', function() {
        $('table#post_sign_on_documents tbody').append(`
            <tr>
                <td>
                    <input type="text" name="post_sign_on_documents[vessel_name][]" class="form-control" list="vesselList" required>
                </td>
                <td>
                    <input type="text" name="post_sign_on_documents[imo_number][]" class="form-control" required>
                </td>
                <td>
                    <select name="post_sign_on_documents[sign_on_rank][]" class="custom-select form-control" required>
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $row)
                            <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="post_sign_on_documents[contract_start_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Contract Start Date" required>
                </td>
                <td>
                    <input type="text" name="post_sign_on_documents[sign_on_date][]" class="form-control"
                        data-provide="datepicker" placeholder="Sign On Date" required>
                </td>
                <td>
                    <input type="text" name="post_sign_on_documents[sign_on_port][]" class="form-control" required>
                </td>
                <td>
                    <select name="post_sign_on_documents[country][]" class="custom-select form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                            <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="text" name="post_sign_on_documents[sign_off_due][]" class="form-control"
                        data-provide="datepicker" placeholder="Sign Off Due Date" required>
                </td>
                <td><input type="text" name="" class="form-control" value="" readonly></td>
                <td>
                    <input type="text" name="post_sign_on_documents[remark][]" class="form-control" required>
                </td>
                <td>
                    <a type="button" class="text-danger mt-1" onclick="$(this).parent().parent().remove();">Delete</a>
                </td>
            </tr>
        `);
    });
    $('form[name="form-post-sign-on-documents"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        console.log(bodyFormData)
        axios({
            method: 'post',
            url: '/ajax/postSignOnDocs',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            console.log('Success', response.data);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert(error.response.data.message);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    const onvesselDetails = @json($vessel_details);

    $(document).on("input", "input[name='post_sign_on_documents[vessel_name][]']", function() {
        let onvesselName = $(this).val();
        let imo = onvesselDetails[onvesselName] ?? "";
        $(this).closest("tr").find("input[name='post_sign_on_documents[imo_number][]']").val(imo);
    });

    $('button[name="add-planings"]').on('click', function() {
        $('table#planings tbody').append(`
            <tr>
                <td>
                    <select name="planings[rank][]" class="form-control" required>
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" name="planings[vessel_name][]" class="form-control" placeholder="Vessel Name" required></td>
                <td>
                    <select name="planings[contract_duration][]" class="form-control" required>
                        <option value="">Select Contract Duration</option>
                        <option value="1 Month">1 Months</option>
                        <option value="2 Month">2 Months</option>
                        <option value="3 Month">3 Months</option>
                        <option value="4 Month">4 Months</option>
                        <option value="5 Month">5 Months</option>
                        <option value="6 Month">6 Months</option>
                        <option value="7 Month">7 Months</option>
                        <option value="8 Month">8 Months</option>
                        <option value="9 Month">9 Months</option>
                        <option value="10 Month">10 Months</option>
                        <option value="11 Month">11 Months</option>
                        <option value="12 Month">12 Months</option>
                    </select>
                </td>
                <td><input type="date" name="planings[tentative_joining_schedule][]" class="form-control"></td>
                <td><input type="text" name="planings[wages][]" class="form-control" placeholder="Wages" required></td>
                <td>
                    <select name="planings[proposal_status][]" class="form-control">
                        <option value="">-- Select Status --</option>
                        <option value="propose_to_client">Propose to client</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="proposal_cancel">Proposal cancel</option>
                        <option value="awaiting_reply client">Awaiting reply client</option>
                    </select>
                </td>
                <td><input type="date" name="planings[proposal_date][]" class="form-control"></td>
                <td><input type="date" name="planings[approval_date][]" class="form-control"></td>
                <td><input type="date" name="planings[tentative_travel_date][]" class="form-control"></td>
                <td><input type="file" name="planings[upload_file][]" class="form-control">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </td>
            </tr>
        `);
    });

    $('button[name="add-record-of-sea-services"]').on('click', function() {
        $('table#record-of-sea-services tbody').append(`
            <tr>
                <td>
                    <select name="record_of_sea_services[rank][]" class="form-control" required>
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank->id }}">{{ $rank->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" name="record_of_sea_services[vessel_name][]" class="form-control" placeholder="Vessel Name" required></td>
                <td><input type="text" name="record_of_sea_services[flag][]" class="form-control" placeholder="Flag" required></td>
                <td>
                    <select name="record_of_sea_services[vessel_type][]" class="form-control" required>
                        <option value="">Select Vessel Type</option>
                        @foreach ($vesselType as $type)
                            <option value="{{ $type['id'] }}">{{ $type['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" name="record_of_sea_services[grt][]" class="form-control" placeholder="GRT" required></td>
                <td><input type="text" name="record_of_sea_services[dwt][]" class="form-control" placeholder="DWT" required></td>
                <td><input type="text" name="record_of_sea_services[bhp][]" class="form-control" placeholder="BHP" required></td>
                <td><input type="text" name="record_of_sea_services[engine_type][]" class="form-control" placeholder="Engine Type" required></td>
                <td><input type="date" name="record_of_sea_services[sign_on_date][]" class="form-control" required></td>
                <td><input type="date" class="form-control sign-off-date" name="record_of_sea_services[sign_off_date][]" required></td>
                <td><input type="text" name="record_of_sea_services[period][]" class="form-control" placeholder="Period" required readonly></td>
                <td>
                    <select name="record_of_sea_services[reason_of_sign_off][]" class="form-control" required>
                        <option value="">Select Reason of Sign Off</option>
                        @foreach($reasonOfSignOffs as $reason)
                            <option value="{{ $reason }}">{{ $reason }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" name="record_of_sea_services[owner_company][]" class="form-control" placeholder="Owner/Company" required></td>
                <td class="align-middle">
                    <a type="button" class="text-danger" onclick="$(this).parent().parent().remove();">Delete</a>
                </td>
            </tr>
        `);
    });

    function calculatePeriod(signOnDate, signOffDate) {
        const start = new Date(signOnDate);
        const end = new Date(signOffDate);

        if (isNaN(start) || isNaN(end) || end < start) return '';

        let years = end.getFullYear() - start.getFullYear();
        let months = end.getMonth() - start.getMonth();
        let days = end.getDate() - start.getDate();

        if (days < 0) {
            months--;
            const previousMonth = new Date(end.getFullYear(), end.getMonth(), 0);
            days += previousMonth.getDate();
        }

        if (months < 0) {
            years--;
            months += 12;
        }

        return `${years}Y ${months}M ${days}D`;
    }

    // When a sign-on or sign-off date changes, recalculate the period
    $(document).on('change', '.sign-off-date, input[name^="record_of_sea_services[sign_on_date]"]', function() {
        const $row = $(this).closest('tr');
        const signOn = $row.find('input[name^="record_of_sea_services[sign_on_date]"]').val();
        const signOff = $row.find('input[name^="record_of_sea_services[sign_off_date]"]').val();

        if (signOn && signOff) {
            const period = calculatePeriod(signOn, signOff);
            $row.find('input[name^="record_of_sea_services[period]"]').val(period);
        }
    });

    $('form[name="form-planings"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/planing',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            console.log('Success', response.data);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            console.error("Axios error:", error);

            if (error.response && error.response.status === 422) {
                const errors = error.response.data.errors;
                console.log("Validation errors:", errors);

                // Loop through all validation errors
                for (const [field, messages] of Object.entries(errors)) {
                    // Handle array fields like planings[contract_duration][0]
                    const input = $(_this).find(`[name="${field}"]`);

                    if (input.length) {
                        input.addClass('is-invalid');

                        // remove old error messages
                        input.next('.invalid-feedback').remove();

                        // add new one
                        input.after(`<div class="invalid-feedback">${messages[0]}</div>`);
                    }
                }
            } else {
                alert("Something went wrong. Check console for details.");
            }

            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    $('form[name="form-record-of-sea-services"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        console.log(bodyFormData)
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/recordOfSeaServices',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            console.log('Success', response.data);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload();
        }).catch(error => {
            $(_this).addClass('was-validated');
            alert("Please add the row to create new record");
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });

    document.querySelectorAll('.sign-off-date').forEach((input, index) => {
        console.log(`Sign-off Date ${index + 1}:`, input.value);
    });

    $('select[name="state"]').change(function() {
        const _this = this;
        $('select[name="city"]').empty();
        $('select[name="city"]').append($('<option>', {
            value: 'Loading',
            text: ' Loading...',
            selected: true
        }));
        axios.get('/ajax/city', {
            params: {
                stateId: _this.value
            }
        }).then(function(response) {
            console.log(response);
            $('select[name="city"] [value="Loading"]').remove()
            $('select[name="city"]').append($('<option>', {
                value: '',
                text: 'Select City'
            }));
            for (const iterator of response.data.city) {
                $('select[name="city"]').append($('<option>', {
                    value: iterator.id,
                    text: iterator.name,
                    selected: (iterator.id == $('select[name="city"]').attr('data-selected-id')) ? true : false
                }));
            }

        }).catch(function(error) {
            console.log(error);
        });
    });
    $('form[name="form-edit-candidate"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/editCandidate',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            window.location.reload(1);
        }).catch(error => {
            if (error.response) {
                console.log(error.response.data.errors);
                for (const key in error.response.data.errors) {
                    if (error.response.data.errors.hasOwnProperty(key)) {
                        $(_this).find('[name=' + key + ']').addClass('is-invalid').parent().find('.invalid-feedback').text(error.response.data.errors[key][0]);
                    }
                }
            }
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
        });
    });
    $("#VesselType").selectize({
        plugins: ["restore_on_backspace", "clear_button"],
        delimiter: " - ",
        persist: false
    });
    $("#EngineMakeType").selectize({
        plugins: ["restore_on_backspace", "clear_button"],
        delimiter: " - ",
        persist: false
    });
    $("#USAVisaStatus").selectize({
        plugins: ["restore_on_backspace", "clear_button"],
        delimiter: " - ",
        persist: false
    });
    $('.delete-prejoining-travel-documents').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deletePrejoiningTravelDocuments',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });
    $('.delete-prejoining-medical').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deletePrejoiningMedical',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });
    $('.delete-flag-state-crew-documents').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deleteflagStateCrewDocuments',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });
    $('.delete-seafarers-document').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deleteSeafarersDocument',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });

    $('.delete-document-verification').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deleteDocumentVerification',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });

    $('.delete-postsignoff-document').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deletePostsignoffDocument',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });
    $('.delete-postsignon-document').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deletePostsignonDocument',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });
    $('.delete-record-of-sea-services').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deleterecordOfSeaServices',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });

    $('.delete-planing').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deletePlaning',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });

    $('.delete-remark').on('click', function() {
        let dataid = $(this).attr('data-id')
        if (confirm('Are you sure want to delete this document?')) {
            axios({
                method: 'post',
                url: '/ajax/deleteRemark',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": dataid,
                    "candidate_id": "{{ $data['candidate']['id'] }}"
                }
            }).then(function(response) {
                window.location.reload();
            }).catch(error => {
                alert(error.response.data.message);
            });
        }
    });

    $(document).on('click', '.delete-licence', function() {
        const id = $(this).data('id');

        if (!confirm('Are you sure you want to delete this licence?')) return;

        $.ajax({
            url: '/ajax/deletelicence',
            type: 'POST',
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    location.reload(); // or remove the row dynamically
                } else {
                    alert('Something went wrong.');
                }
            },
            error: function(xhr) {
                alert('Failed to delete licence.');
                console.error(xhr.responseText);
            }
        });
    });

    $(document).on('click', '.education-delete', function() {
        const id = $(this).data('id');

        if (!confirm('Are you sure you want to delete this education record?')) return;

        $.ajax({
            url: '/ajax/deleteEducation',
            type: 'POST',
            data: {
                id: id,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status === 'success') {
                    alert(response.message);
                    // Option 1: reload
                    location.reload();
                    // Option 2: dynamically remove row (uncomment if preferred)
                    // $(`a.education-delete[data-id="${id}"]`).closest('tr').remove();
                } else {
                    alert('Something went wrong.');
                }
            },
            error: function(xhr) {
                alert('Failed to delete education record.');
                console.error(xhr.responseText);
            }
        });
    });

    //update sign off
    $(document).on('click', '.edit-sign-off', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
            @csrf
            <input type="hidden" name="post_sign_off_documents[id][]" value="${data.id}">
            <input type="hidden" name="post_sign_off_documents[candidate_id][]" value="{{ $data['candidate']['id'] }}">
            {{--  <td><input type="text" name="post_sign_off_documents[issue_date][]" class="form-control datepicker" value="${data.issue_date}"></td>  --}}
            <td><input type="text" name="post_sign_off_documents[vessel_name][]" class="form-control" value="${data.vessel_name}"></td>
            <td><input type="text" name="post_sign_off_documents[imo_number][]" class="form-control" value="${data.imo_number}"></td>
            <td>
                <select name="post_sign_off_documents[sign_off_rank][]" class="form-control">
                    <option value="">Select Rank</option>
                    @foreach ($ranks as $row)
                        <option value="{{ $row['id'] }}" ${data.sign_off_rank == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" name="post_sign_off_documents[sign_on_date][]" class="form-control datepicker" value="${data.sign_on_date}"></td>
            <td><input type="text" name="post_sign_off_documents[sign_off_date][]" class="form-control datepicker" value="${data.sign_off_date}"></td>
            <td><input type="text" name="post_sign_off_documents[sign_off_port][]" class="form-control" value="${data.sign_off_port}"></td>
            <td>
                <select name="post_sign_off_documents[country][]" class="form-control">
                    <option value="">Select Country</option>
                    @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}" ${data.country_id == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" name="post_sign_off_documents[arrival_date][]" class="form-control datepicker" value="${data.arrival_date}"></td>
            <td><input type="text" name="post_sign_off_documents[contract_completion_date][]" class="form-control datepicker" value="${data.contract_completion_date}"></td>
            <td>
                <select name="post_sign_off_documents[sign_off_reason][]" class="form-control sign-off-reason" required>
                    <option value="">Select Reason of Sign Off</option>
                    @foreach($reasonOfSignOffs as $reason)
                        <option value="{{ $reason }}">{{ $reason }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" name="post_sign_off_documents[remark][]" class="form-control" value="${data.remark}"></td>
            <td>
                <a href="javascript:void(0);" class="save-sign-off save-edit mb-1">Save</a>
            </td>
        `);

        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd'
        });
    });

    $(document).on("click", ".edit-sign-off", function() {
        let reason = ($(this).data("sign_off_reason") || "").toString().trim();
        console.log("Reason from data:", reason);

        let $select = $(this).closest("tr").find("select.sign-off-reason");

        if (!$select.length) {
            $select = $("select.sign-off-reason");
        }

        $select.val(reason);
    });



    $(document).on('click', '.save-sign-off', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let formElement = document.getElementById('signOffForm');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateSignOffDocuments',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Sign Off Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    });


    // Edit seafarers document
    $(document).on('click', '.edit-seafarers-document', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();

        row.html(`
            @csrf
            <input type="hidden" name="seafarers_documents[id][]" value="${data.id}">
            <input type="hidden" name="seafarers_documents[candidate_id][]" value="${data.candidate_id}">

            <td class="small">${data.id}</td>
            
            <td class="small">
                <select name="seafarers_documents[country_id][]" class="form-control">
                    <option value="">Select Country</option>
                    @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}" ${data.country_id == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            
            <td class="small">
                <select name="seafarers_documents[document_type_id][]" class="form-control">
                    <option value="">Select Document Type</option>
                    @foreach ($documentType as $row)
                        <option value="{{ $row['id'] }}" ${data.document_type_id == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            
            <td class="small">
                    <input type="text" name="seafarers_documents[stcw_regulation][]" class="form-control" placeholder="Stcw Code/Regulation" value="${data.stcw_regulation}" required>
            </td>
            
            <td class="small"><input type="text" name="seafarers_documents[certificate_number][]" class="form-control" value="${data.certificate_number}"></td>
            <td class="small"><input type="text" name="seafarers_documents[place_of_issue][]" class="form-control" value="${data.place_of_issue}"></td>
            <td class="small"><input type="date" name="seafarers_documents[issue_date][]" class="form-control" value="${data.issue_date}"></td>
            <td class="small"><input type="date" name="seafarers_documents[expiry_date][]" class="form-control" value="${data.expiry_date}"></td>
            <td class="small">
                <div class="custom-file">
                    <input type="file" name="seafarers_documents[file][]" class="custom-file-input">
                    <label class="custom-file-label">Choose file...</label>
                </div>
            </td>
            <td class="small">
                <a href="javascript:void(0);" class="save-seafarers-on mb-1">Save</a>
            </td>
        `);

    });

    $(document).on('click', '.edit-passport-document', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();

        row.html(`
            @csrf
            <input type="hidden" name="passport_documents[id][]" value="${data.id}">
            <td class="small"><input type="text" name="passport_documents[certificate_number][]" class="form-control" value="${data.certificate_number}"></td>
            
            <td class="small"><input type="date" name="passport_documents[issue_date][]" class="form-control" value="${data.issue_date}"></td>
            
            <td class="small"><input type="date" name="passport_documents[expiry_date][]" class="form-control" value="${data.expiry_date}"></td>
            <td class="small">
                <select name="passport_documents[country_id][]" class="form-control">
                    <option value="">Select Country</option>
                    @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}" ${data.country_name == "{{ $row['name'] }}" ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            
            <td class="small"><input type="text" name="passport_documents[place_of_issue][]" class="form-control" value="${data.place_of_issue}"></td>
            <td class="small">
                <div class="custom-file">
                    <input type="file" name="passport_documents[file][]" class="custom-file-input">
                    <label class="custom-file-label">Choose file...</label>
                </div>
            </td>
            <td class="small">
                <a href="javascript:void(0);" class="save-passport-on mb-1">Save</a>
            </td>
        `)
    })


    $(document).on('click', '.edit-cdc-document', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();

        row.html(`
                @csrf
                <input type="hidden" name="cdc_documents[id][]" value="${data.id}">
                <td class="small"><input type="text" name="cdc_documents[certificate_number][]" class="form-control" value="${data.certificate_number}"></td>
                
                <td class="small"><input type="date" name="cdc_documents[issue_date][]" class="form-control" value="${data.issue_date}"></td>
                
                <td class="small"><input type="date" name="cdc_documents[expiry_date][]" class="form-control" value="${data.expiry_date}"></td>
                <td class="small">
                    <select name="cdc_documents[country_id][]" class="form-control">
                        <option value="">Select Country</option>
                        @foreach ($countries as $row)
                            <option value="{{ $row['id'] }}" ${data.country_name == "{{ $row['name'] }}" ? 'selected' : ''}>{{ $row['name'] }}</option>
                        @endforeach
                    </select>
                </td>
                
                <td class="small"><input type="text" name="cdc_documents[place_of_issue][]" class="form-control" value="${data.place_of_issue}"></td>
                <td class="small">
                    <div class="custom-file">
                        <input type="file" name="cdc_documents[file][]" class="custom-file-input">
                        <label class="custom-file-label">Choose file...</label>
                    </div>
                </td>
                <td class="small">
                    <a href="javascript:void(0);" class="save-cdc-on mb-1">Save</a>
                </td>
            `)
    })

    $(document).on('click', '.edit-licence', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
                @csrf
                <input type="hidden" name="licence_documents[id][]" value="${data.id}">
                
                <td class="small">
                    <select name="licence_documents[licence_type][]" class="form-control" required>
                        <option value="">Select Document Type</option>
                        <option value="certificate_of_competency" ${data.licence_type == "certificate_of_competency" ? 'selected' : ''}>Certificate of Competency</option>
                        <option value="certificate_of_endorsement" ${data.licence_type == "certificate_of_endorsement" ? 'selected' : ''}>Certificate of Endorsement</option>
                        <option value="certificate_of_equivalency" ${data.licence_type == "certificate_of_equivalency" ? 'selected' : ''}>Certificate of Equivalency</option>
                    </select>
                </td>
                
                <td class="small">
                    <input type="text" name="licence_documents[document_number][]" class="form-control" value="${data.document_number}">
                </td>
                
                <td class="small">
                    <select name="licence_documents[licence_capacity][]" class="form-control" required>
                        <option value="">Select COC Grade</option>
                        @foreach ($capacities as $key => $label)
                            <option value="{{ $key }}" ${data.licence_capacity == "{{$key}}" ? 'selected' : ''}>{{ $label }}</option>
                        @endforeach
                    </select>
                </td>
                
                <td class="small">
                    <select name="licence_documents[rank][]" id="Rank" class="form-control" required>
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank->name }}" ${data.rank.toLowerCase().replace(/\s+/g,"") == "{{str_replace(' ','',strtolower($rank->name))}}" ? 'selected' : ''} >{{ $rank->name }}</option>
                        @endforeach
                    </select>
                </td>
                
                <td class="small">
                    <input type="date" name="licence_documents[original_issue_date][]" class="form-control" value="${data.original_issue_date}">
                </td>
                
                <td class="small">
                    <input type="date" name="licence_documents[issue_revalidation_date][]" class="form-control" value="${data.issue_revalidation_date}">
                </td>
                
                <td class="small">
                    <input type="date" name="licence_documents[expiry_date][]" class="form-control" value="${data.expiry_date}">
                </td>

                <td class="small">
                    <input type="text" name="licence_documents[issue_place][]" class="form-control" value="${data.issue_place}">
                </td>
                <td class="small">
                    <select name="licence_documents[country_id][]" class="form-control" required>
                        <option value="">Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country['id'] }}" ${data.country_id == "{{$country['id']}}" ? 'selected' : ''} >
                                {{ $country['name'] }}
                            </option>
                        @endforeach
                    </select>
                </td>
                
                <td class="small">
                    <div class="custom-file">
                        <input type="file" name="licence_documents[upload_file][]" class="form-control">
                    </div>
                    <a href="javascript:void(0);" class="save-licence-on mb-1">Save</a>
                </td>
        `)
    })

    $(document).on('click', '.edu-edit', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
                @csrf
                <input type="hidden" name="edu_docs[id][]" value="${data.id}">
                
                <td class="small">
                    <select name="edu_docs[type][]" class="form-control" required>
                        <option value="">Select Education Type</option>
                        <option value="university" ${data.type == "university" ? 'selected' : ''}>University</option>
                        <option value="college" ${data.type == "college" ? 'selected' : ''}>College</option>
                        <option value="board" ${data.type == "board" ? 'selected' : ''}>Board</option>
                    </select>
                </td>
                
                <td class="small">
                    <input type="text" name="edu_docs[name][]" class="form-control" value="${data.name}">
                </td>
                
                <td class="small">
                    <input type="date" name="edu_docs[from_year][]" class="form-control" value="${data.from_year}">
                </td>
                
                <td class="small">
                    <input type="date" name="edu_docs[to_year][]" class="form-control" value="${data.to_year}">
                </td>
                
                <td class="small">
                    <input type="text" name="edu_docs[qualification][]" class="form-control" value="${data.qualification}">
                </td>
                
                <td class="small">
                    <input type="text" name="edu_docs[address][]" class="form-control" value="${data.address}">
                </td>
                
                <td class="small">
                    <input type="text" name="edu_docs[remark][]" class="form-control" value="${data.remark}">
                </td>
                
                <td class="small">
                    <div class="custom-file">
                        <input type="file" name="edu_docs[upload_file][]" class="form-control">
                    </div>
                    <a href="javascript:void(0);" class="save-edu-on mb-1">Save</a>
                </td>
        `)
    })

    $(document).on('click', '.save-edu-on', function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('EduDocs');
        let formData = new FormData(formElement);
        $.ajax({
            url: '/ajax/updateEduDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });

    })

    $(document).on('click', '.save-licence-on', function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('LicenceDocs');
        let formData = new FormData(formElement);
        $.ajax({
            url: '/ajax/updateLicenceDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });

    })

    $(document).on('click', '.save-passport-on', function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('PassportDocs');
        let formData = new FormData(formElement);
        $.ajax({
            url: '/ajax/updatePassportDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    })


    $(document).on('click', '.save-cdc-on', function(e) {
        e.preventDefault();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('CdcDocs');
        let formData = new FormData(formElement);
        $.ajax({
            url: '/ajax/updateCdcDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    })

    // Save edited document
    $(document).on('click', '.save-seafarers-on', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('SeaferalDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateSeafarersDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    });

    // Edit Dce document
    $(document).on('click', '.edit-dce-document', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();

        row.html(`
            @csrf
            <input type="hidden" name="dce_docs[id][]" value="${data.id}">
            <input type="hidden" name="dce_docs[candidate_id][]" value="${data.candidate_id}">

            <td class="small">${data.id}</td>
            
            <td class="small">
                <select name="dce_docs[country_id][]" class="form-control">
                    <option value="">Select Country</option>
                    @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}" ${data.country_id == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            
            <td class="small">
                <select name="dce_docs[document_id][]" class="form-control">
                    <option value="">Select Document Type</option>
                    @foreach ($documentType as $row)
                        <option value="{{ $row['id'] }}" ${data.document_id == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            
            <td class="small"><input type="text" name="dce_docs[certificate_number][]" class="form-control" value="${data.certificate_number}"></td>
            <td class="small"><input type="text" name="dce_docs[place_of_issue][]" class="form-control" value="${data.place_of_issue}"></td>
            <td class="small"><input type="date" name="dce_docs[issue_date][]" class="form-control" value="${data.issue_date}"></td>
            <td class="small"><input type="date" name="dce_docs[expiry_date][]" class="form-control" value="${data.expiry_date}"></td>
            <td class="small">
                <div class="custom-file">
                    <input type="file" name="dce_docs[file][]" class="custom-file-input">
                    <label class="custom-file-label">Choose file...</label>
                </div>
            </td>
            <td class="small">
                <a href="javascript:void(0);" class="save-dce-on mb-1">Save</a>
            </td>
        `);

    });

    // Save edited document
    $(document).on('click', '.save-dce-on', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('DceDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateDceDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    });

    // Edit Dce document
    $(document).on('click', '.edit-value-document', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();

        row.html(`
            @csrf
            <input type="hidden" name="value_added_docs[id][]" value="${data.id}">
            <input type="hidden" name="value_added_docs[candidate_id][]" value="${data.candidate_id}">

            <td class="small">${data.id}</td>
            
            <td class="small">
                <select name="value_added_docs[country_id][]" class="form-control">
                    <option value="">Select Country</option>
                    @foreach ($countries as $row)
                        <option value="{{ $row['id'] }}" ${data.country_id == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            
            <td class="small">
                <select name="value_added_docs[document_id][]" class="form-control">
                    <option value="">Select Document Type</option>
                    @foreach ($documentType as $row)
                        <option value="{{ $row['id'] }}" ${data.document_id == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            
            <td class="small"><input type="text" name="value_added_docs[certificate_number][]" class="form-control" value="${data.certificate_number}"></td>
            <td class="small"><input type="text" name="value_added_docs[place_of_issue][]" class="form-control" value="${data.place_of_issue}"></td>
            <td class="small"><input type="date" name="value_added_docs[issue_date][]" class="form-control" value="${data.issue_date}"></td>
            <td class="small"><input type="date" name="value_added_docs[expiry_date][]" class="form-control" value="${data.expiry_date}"></td>
            <td class="small">
                <div class="custom-file">
                    <input type="file" name="value_added_docs[file][]" class="custom-file-input">
                    <label class="custom-file-label">Choose file...</label>
                </div>
            </td>
            <td class="small">
                <a href="javascript:void(0);" class="save-value-on mb-1">Save</a>
            </td>
        `);

    });

    // Save edited document
    $(document).on('click', '.save-value-on', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('ValueDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateValueAddedDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    });

    //update medicals 

    $(document).on('click', '.edit-prejoining-medicals', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        console.log(data.id);


        row.html(`
            @csrf
            <input type="hidden" name="pre_joining_medical[id][]" value="${data.id}">
            <input type="hidden" name="pre_joining_medical[candidate_id][]" value="${data.candidate_id}">
            <td class="align-middle">
                <select name="pre_joining_medical[medical_id][]" class="custom-select form-control" required>
                    <option value="">Select medicals</option>
                    @foreach($pre_joining_medicals as $key=>$rowMed)
                        <option value="{{ $key }}" ${data.medical_id == {{ $key }} ? 'selected' : ''}>
                            {{ $rowMed }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="text" name="pre_joining_medical[certificate_number][]" class="form-control"
                 placeholder="Certificate Number" value="${data.certificate_number ?? ''}" required>
            </td>
            <td>
                <select name="pre_joining_medical[country_id][]" class="custom-select form-control" required>
                    <option value="">Select Country</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country['id'] }}" ${data.country_id == {{ $country['id'] }} ? 'selected' : ''}>
                            {{ $country['name'] }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="text" name="pre_joining_medical[issue_date][]" class="form-control"
                    data-provide="datepicker" placeholder="Issue Date" value="${data.issue_date ?? ''}" required>
            </td>
            <td>
                <input type="text" name="pre_joining_medical[expiry_date][]" class="form-control"
                    data-provide="datepicker" placeholder="Expiry Date" value="${data.expiry_date ?? ''}" required>
            </td>
            <td>
                <div class="custom-file">
                    <input type="file" name="pre_joining_medical[file][]" class="custom-file-input" required>
                    <label class="custom-file-label">Choose file...</label>
                </div>
            </td>
            <td class="small">
                <a href="javascript:void(0);" class="save-prejoining-medicals mb-1">Save</a>
            </td>
        `);
    });

    $(document).on('click', '.save-prejoining-medicals', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('medicalDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateMedicalDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    });

    // Edit document verification
    $(document).on('click', '.edit-document-verification', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();

        row.html(`
            <input type="hidden" name="document_verification[id][]" value="${data.id}">
            <input type="hidden" name="document_verification[candidate_id][]" value="${data.candidate_id}">

            <td class="small">${data.id}</td>

            <td class="small">
                <select name="document_verification[document_id][]" class="form-control">
                    <option value="">Select Document Type</option>
                    @foreach ($verification_document as $key => $row)
                        <option value="{{ $key }}" ${data.document_id == {{ $key }} ? 'selected' : ''}>
                            {{ $row }}
                        </option>
                    @endforeach
                </select>
            </td>

            <td class="small">
                <input type="text" name="document_verification[document_number][]" 
                    class="form-control" value="${data.document_number}">
            </td>

            <td class="small">
                <input type="date" name="document_verification[verification_date][]" 
                    class="form-control" value="${data.verification_date}">
            </td>

            <td class="small">
                <select name="document_verification[verification_mode][]" class="form-control" required>
                    <option value="">Select Verification Mode</option>
                    <option value="by_email" ${data.verification_mode == 'by_email' ? 'selected' : ''}>By Email</option>
                    <option value="by_website" ${data.verification_mode == 'by_website' ? 'selected' : ''}>By Website</option>
                    <option value="physical_letter" ${data.verification_mode == 'physical_letter' ? 'selected' : ''}>Physical Letter</option>
                    <option value="by_telecon" ${data.verification_mode == 'by_telecon' ? 'selected' : ''}>By Telecon</option>
                    <option value="other" ${data.verification_mode == 'other' ? 'selected' : ''}>Other</option>
                </select>
            </td>

            <td class="small">
                <select name="document_verification[verified][]" class="form-control" required>
                    <option value="0" ${data.verified == 0 ? 'selected' : ''}>No</option>
                    <option value="1" ${data.verified == 1 ? 'selected' : ''}>Yes</option>
                </select>
            </td>

            <td class="small">
                <input type="text" name="document_verification[remark][]" 
                    class="form-control" placeholder="Remark" 
                    value="${data.remark}" required>
            </td>

            <td class="small">
                <div class="custom-file">
                    <input type="file" name="document_verification[file_upload][]" class="custom-file-input">
                    <label class="custom-file-label">Choose file...</label>
                </div>
                <a href="javascript:void(0);" class="save-document-verification text-success">Save</a>
            </td>
        `);

    });

    // Save edited document
    $(document).on('click', '.save-document-verification', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('Verification');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateDocumentVerification',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    });

    //update sign on
    $(document).on('click', '.edit-sign-on', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
            @csrf
            <input type="hidden" name="post_sign_on_documents[id][]" value="${data.id}">
            <input type="hidden" name="post_sign_on_documents[candidate_id][]" value="{{ $data['candidate']['id'] }}">
            <td><input type="text" name="post_sign_on_documents[vessel_name][]" class="form-control" value="${data.vessel_name}"></td>
            <td><input type="text" name="post_sign_on_documents[imo_number][]" class="form-control" value="${data.imo_number}"></td>
            <td>
                <select name="post_sign_on_documents[sign_on_rank][]" class="form-control">
                    <option value="">Select Rank</option>
                    @foreach ($ranks as $row)
                        <option value="{{ $row['id'] }}" ${data.sign_on_rank == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" name="post_sign_on_documents[contract_start_date][]" class="form-control datepicker" value="${data.contract_start_date}"></td>
            <td><input type="text" name="post_sign_on_documents[sign_on_date][]" class="form-control datepicker" value="${data.sign_on_date}"></td>
            <td><input type="text" name="post_sign_on_documents[sign_on_port][]" class="form-control" value="${data.sign_on_port}"></td>
            <td>
                <select name="post_sign_on_documents[country][]" class="form-control">
                    <option value="">Select Country</option>
                    @foreach ($countries as $row)
                    <option value="{{ $row['id'] }}" ${data.country_id == {{ $row['id'] }} ? 'selected' : ''}>{{ $row['name'] }}</option>
                    @endforeach
                </select>
            </td>
            @if(auth()->user()->role == "user")
                <td><input type="text" name="post_sign_on_documents[sign_off_due][]" class="form-control datepicker" value="${data.sign_off_due}" readonly></td>
            @else
                <td><input type="text" name="post_sign_on_documents[sign_off_due][]" class="form-control datepicker" value="${data.sign_off_due}"></td>
            @endif
            <td><input type="text" name="" class="form-control" value="" readonly></td>
            <td><input type="text" name="post_sign_on_documents[remark][]" class="form-control" value="${data.remark}"></td>
            <td>
                <a href="javascript:void(0);" class="save-sign-on on-save-edit mb-1">Save</a>
            </td>
        `);

        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd'
        });
    });

    $(document).on('click', '.save-sign-on', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let formElement = document.getElementById('signOnForm');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateSignOnDocuments',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Sign On Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    });


    $(document).on('click', '.edit-prejoining-medicals', function() {
        let row = $(this).closest('tr');
        let data = $(this).data();
        row.html(`
            @csrf
            <input type="hidden" name="pre_joining_medical[id][]" value="${data.id}">
            <input type="hidden" name="pre_joining_medical[candidate_id][]" value="${data.candidate_id}">
            <td class="align-middle">
                <select name="pre_joining_medical[medical_id][]" class="custom-select form-control" required>
                    <option value="">Select medicals</option>
                    @foreach($pre_joining_medicals as $key=>$rowMed)
                        <option value="{{ $key }}" ${data.medical_id == {{ $key }} ? 'selected' : ''}>
                            {{ $rowMed }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="text" name="pre_joining_medical[certificate_number][]" class="form-control"
                 placeholder="Certificate Number" value="${data.certificate_number ?? ''}" required>
            </td>
            <td>
                <select name="pre_joining_medical[country_id][]" class="custom-select form-control" required>
                    <option value="">Select Country</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country['id'] }}" ${data.country_id == {{ $country['id'] }} ? 'selected' : ''}>
                            {{ $country['name'] }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="text" name="pre_joining_medical[issue_date][]" class="form-control"
                    data-provide="datepicker" placeholder="Issue Date" value="${data.issue_date ?? ''}" required>
            </td>
            <td>
                <input type="text" name="pre_joining_medical[expiry_date][]" class="form-control"
                    data-provide="datepicker" placeholder="Expiry Date" value="${data.expiry_date ?? ''}" required>
            </td>
            <td>
                <div class="custom-file">
                    <input type="file" name="pre_joining_medical[file][]" class="custom-file-input" required>
                    <label class="custom-file-label">Choose file...</label>
                </div>
            </td>
            <td class="small">
                <a href="javascript:void(0);" class="save-prejoining-medicals mb-1">Save</a>
            </td>
        `);
    });

    $(document).on('click', '.save-prejoining-medicals', function(e) {
        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let formElement = document.getElementById('medicalDocs');
        let formData = new FormData(formElement);

        $.ajax({
            url: '/ajax/updateMedicalDocs',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                alert("✅ Document Updated Successfully!");
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert("❌ Something went wrong!");
            }
        });
    });

    // Edit row
    $('table#planings').on('click', '.edit-planing', function() {
        const $row = $(this).closest('tr');
        const planingId = $(this).data('id');
        $row.attr('data-id', planingId);

        const planingFields = [
            'rank',
            'vessel_name',
            'contract_duration',
            'tentative_joining_schedule',
            'wages',
            'proposal_status',
            'proposal_date',
            'approval_date',
            'tentative_travel_date',
            'upload_file'
        ];

        const allRanks = @json($ranks);

        $row.find('td').each(function(index) {
            const field = planingFields[index];
            if (!field) return;

            const value = $(this).data('value') ?? '';
            let input = '';

            if (field === 'rank') {
                input = `<select name="planings[${field}]" class="form-control" required>
                        <option value="">Select Rank</option>`;
                allRanks.forEach(rank => {
                    input += `<option value="${rank.id}" ${String(value) === String(rank.id) ? 'selected' : ''}>${rank.name}</option>`;
                });
                input += `</select>`;
            } else if (field === 'contract_duration') {
                input = `<select name="planings[${field}]" class="form-control" required>
                        <option value="">Select Contract Duration</option>`;
                for (let i = 1; i <= 12; i++) {
                    const opt = `${i} Month`;
                    input += `<option value="${opt}" ${opt === value ? 'selected' : ''}>${i} Month${i > 1 ? 's' : ''}</option>`;
                }
                input += `</select>`;
            } else if (field === 'proposal_status') {
                input = `<select name="planings[${field}]" class="form-control" required>
                        <option value="">-- Select Status --</option>
                        <option value="propose_to_client" ${value === 'propose_to_client' ? 'selected' : ''}>Propose to client</option>
                        <option value="approved" ${value === 'approved' ? 'selected' : ''}>Approved</option>
                        <option value="rejected" ${value === 'rejected' ? 'selected' : ''}>Rejected</option>
                        <option value="proposal_cancel" ${value === 'proposal_cancel' ? 'selected' : ''}>Proposal cancel</option>
                        <option value="awaiting_reply_client" ${value === 'awaiting_reply_client' ? 'selected' : ''}>Awaiting reply client</option>
                    </select>`;
            } else if (['tentative_travel_date', 'tentative_joining_schedule', 'proposal_date', 'approval_date'].includes(field)) {
                let formatted = '';
                if (value) {
                    const dateObj = new Date(value);
                    if (!isNaN(dateObj)) {
                        formatted = dateObj.toISOString().split('T')[0];
                    }
                }
                input = `<input type="date" name="planings[${field}]" value="${formatted}" class="form-control">`;
            } else if (field === 'wages') {
                input = `<input type="number" step="0.01" name="planings[${field}]" value="${value}" class="form-control" placeholder="Wages" required>`;
            } else if (field === 'upload_file') {
                // ✅ Upload file + Save together
                input = `
                <div class="d-flex align-items-center gap-2">
                    <input type="file" name="planings[${field}]" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                    <a type="button" class="text-primary save-planing">Save</a>
                </div>
            `;
            } else {
                input = `<input type="text" name="planings[${field}]" value="${value}" class="form-control" required>`;
            }

            $(this).html(input);
        });

        // Replace last cell with Save button if needed
        const $actionTd = $row.find('td').last();
        if (planingFields[planingFields.length - 1] !== 'upload_file') {
            $actionTd.html(`<a href="javascript:;" class="save-planing text-success" data-id="${planingId}">Save</a>`);
        }
    });


    // Save row
    $('table#planings').on('click', '.save-planing', function() {
        const $row = $(this).closest('tr');
        const recordId = $row.attr('data-id');

        let formData = new FormData();
        formData.append('id', recordId);

        $row.find('input, select').each(function() {
            const name = $(this).attr('name');
            if ($(this).attr('type') === 'file') {
                if (this.files.length > 0) {
                    formData.append(name, this.files[0]); // append file
                }
            } else {
                formData.append(name, $(this).val());
            }
        });

        axios.post('/ajax/updatePlaning', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(response => {
                alert('Record updated successfully.');
                window.location.reload();
            })
            .catch(error => {
                alert('Update failed.');
                console.error(error);
            });
    });

    // update the record of sea service
    const fieldNames = [
        'rank', 'vessel_name', 'flag', 'vessel_type', 'grt',
        'dwt', 'bhp', 'engine_type', 'sign_on_date', 'sign_off_date',
        'period', 'reason_of_sign_off', 'owner_company'
    ];

    $('table#record-of-sea-services').on('click', '.edit-record', function() {
        const $row = $(this).closest('tr');
        const recordId = $(this).data('id');
        $row.attr('data-id', recordId);

        $row.find('td').each(function(index) {
            const fieldName = fieldNames[index];
            const allRanks = @json($ranks);
            const allVesselTypes = @json($vesselType);
            const reasonOfSignOffs = @json($reasonOfSignOffs);
            if (!fieldName) return;

            // Get ID if available, otherwise fallback to text
            const value = $(this).data('id') ?? $(this).text().trim();

            let input = '';

            if (fieldName === 'rank') {
                input = `<select name="record_of_sea_services_existing[${fieldName}]" class="form-control" required>
                <option value="">Select Rank</option>`;
                allRanks.forEach(rank => {
                    input += `<option value="${rank.id}" ${String(value) === String(rank.id) ? 'selected' : ''}>${rank.name}</option>`;
                });
                input += `</select>`;
            } else if (fieldName === 'vessel_type') {
                input = `<select name="record_of_sea_services_existing[${fieldName}]" class="form-control" required>
                <option value="">Select Vessel Type</option>`;
                allVesselTypes.forEach(type => {
                    input += `<option value="${type.id}" ${String(value) === String(type.id) ? 'selected' : ''}>${type.name}</option>`;
                });
                input += `</select>`;
            } else if (fieldName.includes('date')) {
                const parsedDate = new Date(value.split('-').reverse().join('-'));
                const formatted = parsedDate instanceof Date && !isNaN(parsedDate) ?
                    parsedDate.toISOString().split('T')[0] :
                    '';
                input = `<input type="date" name="record_of_sea_services_existing[${fieldName}]" value="${formatted}" class="form-control" required>`;
            } else if (fieldName === 'reason_of_sign_off') {
                input = `<select name="record_of_sea_services_existing[${fieldName}]" class="form-control" required>
                        <option value="">Select Reason of Sign Off</option>`;

                reasonOfSignOffs.forEach(reason => {
                    const isSelected = String(value).trim().toLowerCase() === String(reason).trim().toLowerCase();
                    input += `<option value="${reason}" ${isSelected ? 'selected' : ''}>${reason}</option>`;
                });


                input += `</select>`;
            } else {
                input = `<input type="text" name="record_of_sea_services_existing[${fieldName}]" value="${value}" class="form-control" required>`;
            }

            $(this).html(input);
        });

        $(this).text('Save').removeClass('edit-record').addClass('save-record');
    });

    function calculateFormattedPeriod(signOn, signOff) {
        if (!signOn || !signOff) return '';

        const start = new Date(signOn);
        const end = new Date(signOff);
        if (isNaN(start) || isNaN(end)) return '';

        let years = end.getFullYear() - start.getFullYear();
        let months = end.getMonth() - start.getMonth();
        let days = end.getDate() - start.getDate();

        if (days < 0) {
            months -= 1;
            const previousMonth = new Date(end.getFullYear(), end.getMonth(), 0);
            days += previousMonth.getDate();
        }

        if (months < 0) {
            years -= 1;
            months += 12;
        }

        return `${years}Y ${months}M ${days}D`;
    }

    $(document).on('change', 'input[name$="[sign_on_date]"], input[name$="[sign_off_date]"]', function() {
        const $row = $(this).closest('tr');
        const signOn = $row.find('input[name$="[sign_on_date]"]').val();
        const signOff = $row.find('input[name$="[sign_off_date]"]').val();

        const period = calculateFormattedPeriod(signOn, signOff);
        $row.find('input[name$="[period]"]').val(period);
    });

    $('table#record-of-sea-services').on('click', '.save-record', function() {
        const $row = $(this).closest('tr');
        const recordId = $row.attr('data-id');

        let formData = new FormData();
        formData.append('id', recordId);

        $row.find('input, select').each(function() {
            const name = $(this).attr('name');
            const value = $(this).val();
            console.log(value, name)
            formData.append(name, value);
        });

        axios.post('/ajax/updateRecordOfSeaService', formData)
            .then(response => {
                alert('Record updated successfully.');
                window.location.reload();
            })
            .catch(error => {
                alert('Update failed.');
                console.error(error);
            });
    });
</script>
<datalist id="vesselList">
    @foreach ($vessel_details as $key=>$vessel_detail)
    <option value="{{ $key }}">{{$key}}</option>
    @endforeach
</datalist>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('editButton').addEventListener('click', function() {
            // Text Inputs
            document.getElementById('Surname')?.removeAttribute('readonly');
            document.getElementById('GivenName')?.removeAttribute('readonly');
            document.getElementById('MiddleName')?.removeAttribute('readonly');
            document.getElementById('Dob')?.removeAttribute('readonly');
            document.getElementById('PlaceOfBirth')?.removeAttribute('readonly');
            document.getElementById('passportNumber')?.removeAttribute('readonly');
            document.getElementById('passportIssueDate')?.removeAttribute('readonly');
            document.getElementById('passportExpiryDate')?.removeAttribute('readonly');
            document.getElementById('cdcNumber')?.removeAttribute('readonly');
            document.getElementById('cdcIssueDate')?.removeAttribute('readonly');
            document.getElementById('cdcExpiryDate')?.removeAttribute('readonly');
            document.getElementById('cdcExpiryDate')?.removeAttribute('readonly');
            document.getElementById('indos_number')?.removeAttribute('readonly');
            document.getElementById('followUpDate')?.removeAttribute('readonly');
            document.getElementById('AvailabilityDate')?.removeAttribute('readonly');

            // File Inputs (use disabled instead of readonly for file inputs)
            document.getElementById('photoUpload')?.removeAttribute('disabled');
            document.getElementById('cvUpload')?.removeAttribute('disabled');

            // Select dropdowns
            document.getElementById('License')?.removeAttribute('disabled');
            document.getElementById('Rank')?.removeAttribute('disabled');
            document.getElementById('Nationality')?.removeAttribute('disabled');
            document.getElementById('Religion')?.removeAttribute('disabled');
            document.getElementById('Gender')?.removeAttribute('disabled');
            document.getElementById('MaritalStatus')?.removeAttribute('disabled');
            document.getElementById('AvailabilityStatus')?.removeAttribute('disabled');
            document.getElementById('vesselTypeDisplay')?.removeAttribute('disabled');
            document.getElementById('AramcoCharter')?.removeAttribute('disabled');

            // Enable Save button
            document.getElementById('basicDetailButton')?.removeAttribute('disabled');
        });

        function showBasicSection(sectionIdToShow) {
            const sections = ['BasicDetail', 'AddressDetail', 'NokDetail', 'AdditionalInfoDetail'];
            sections.forEach(sectionId => {
                const section = document.getElementById(sectionId);
                if (sectionId === sectionIdToShow) {
                    section.removeAttribute('hidden');
                } else {
                    section.setAttribute('hidden', true);
                }
            });
        }

        document.getElementById('AddressButton').addEventListener('click', function() {
            showBasicSection('AddressDetail');
        });

        document.getElementById('NokButton').addEventListener('click', function() {
            showBasicSection('NokDetail');
        });

        document.getElementById('AdditionalInfoButton').addEventListener('click', function() {
            showBasicSection('AdditionalInfoDetail');
        });

        function showDocSection(sectionIdToShow) {
            console.log(sectionIdToShow)
            const sections = ['Documents', 'Passport', 'Cdc', 'Licence', 'Visa', 'EducationalDocuments', 'Documents', 'DocumentVerification', 'DceDoc', 'ValueAddedDoc'];
            sections.forEach(sectionId => {
                const section = document.getElementById(sectionId);
                if (sectionId === sectionIdToShow) {
                    section.removeAttribute('hidden');
                } else {
                    section.setAttribute('hidden', true);
                }
            });
        }

        document.getElementById('PassportButton').addEventListener('click', function() {
            showDocSection('Passport');
        });

        document.getElementById('CdcButton').addEventListener('click', function() {
            showDocSection('Cdc');
        });

        document.getElementById('LicenceButton').addEventListener('click', function() {
            showDocSection('Licence');
        });

        document.getElementById('DocumentsButton').addEventListener('click', function() {
            showDocSection('Documents');
        });

        document.getElementById('DceButton').addEventListener('click', function() {
            showDocSection('DceDoc');
        });

        document.getElementById('ValueAddedCourseButton').addEventListener('click', function() {
            showDocSection('ValueAddedDoc');
        });

        document.getElementById('VisaButton').addEventListener('click', function() {
            showDocSection('Visa');
        });

        document.getElementById('EducationDocumnetsButton').addEventListener('click', function() {
            showDocSection('EducationalDocuments');
        });

        document.getElementById('DocumentVerificationButton').addEventListener('click', function() {
            showDocSection('DocumentVerification');
        });
    });

    document.getElementById('basic_details-tab').addEventListener('click', function(e) {
        e.preventDefault(); // prevent default tab behavior if needed
        location.reload(); // reload the page
    });

    // Open modal and load docs
    $(document).on('click', '.open-documents-modal', function() {
        let signonId = $(this).data('signon-id');

        $('#modal-documents-list').html('');
        $('#signon-display').text(signonId);
        $('#modal-signon-id').val(signonId);
        $('#form-signon-id').val(signonId);

        $.ajax({
            url: '/ajax/getPostSignOnDocs',
            type: 'GET',
            data: {
                signon_id: signonId
            },
            success: function(response) {
                $('#modal-documents-list').html('');

                if (response.documents.length > 0) {
                    response.documents.forEach(function(doc) {
                        let filePath = doc.file_path;
                        if (filePath.startsWith('public/')) {
                            filePath = filePath.replace('public/', 'storage/');
                        }

                        $('#modal-documents-list').append(`
                                <tr>
                                    <td>${doc.name ? doc.name.toUpperCase() : ''}</td>
                                    <td><a href="/${filePath}" target="_blank">View</a></td>
                                    <td>
                                        <a href="javascript:void(0);" 
                                        class="text-danger delete-document" 
                                        data-id="${doc.id}">
                                        Delete
                                        </a>
                                    </td>
                                    </td>
                                </tr>
                            `);
                    });
                } else {
                    $('#modal-documents-list').append(`<tr><td colspan="2">No documents found</td></tr>`);
                }

                $('#documentsModal').modal('show');
            }
        });
    });

    // When clicking "View Documents"
    $(document).on('click', '.open-documents-modal', function() {
        let signonId = $(this).data('signon-id');
        $('#form-signon-id').val(signonId); // set hidden input
        $('#documentsModal').modal('show'); // open modal if using Bootstrap modal
    });

    // Add document via form
    $('#add-document-form').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: '/ajax/addPostSignOnDoc',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // Append new doc to table
                let filePath = response.file_path.replace('public/', 'storage/');

                $('#modal-documents-list').append(`
                        <tr>
                            <td>${response.document_name}</td>
                            <td><a href="/${filePath}" target="_blank">View</a></td>
                            <td>
                                <a href="javascript:void(0);" 
                                class="text-danger delete-document" 
                                data-id="${response.id}">
                                Delete
                                </a>
                            </td>
                        </tr>
                    `);
                // Reset form
                $('#add-document-form')[0].reset();
            },
            error: function(xhr) {
                alert(xhr.responseJSON.message || 'Error adding document');
            }
        });
    });

    $(document).on('click', '.delete-document', function() {
        let id = $(this).data('id');

        if (!confirm("Are you sure you want to delete this document?")) {
            return;
        }

        $.ajax({
            url: `/ajax/documents/${id}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $(`#doc-row-${id}`).remove();
                    alert(response.message);
                } else {
                    alert("Failed to delete document");
                }
            },
            error: function(xhr) {
                alert("Error deleting document");
            }
        });
    });

    // Open modal and load sign off docs
    $(document).on('click', '.open-signoff-documents-modal', function() {
        let signoffId = $(this).data('signoff-id');

        $('#modal-signoff-documents-list').html('');
        $('#signoff-display').text(signoffId);
        $('#modal-signoff-id').val(signoffId);
        $('#form-signoff-id').val(signoffId);

        $.ajax({
            url: '/ajax/getPostSignOffDocs',
            type: 'GET',
            data: {
                signoff_id: signoffId
            },
            success: function(response) {
                $('#modal-signoff-documents-list').html('');

                if (response.documents.length > 0) {
                    response.documents.forEach(function(doc) {
                        let filePath = doc.file_path;
                        if (filePath.startsWith('public/')) {
                            filePath = filePath.replace('public/', 'storage/');
                        }

                        $('#modal-signoff-documents-list').append(`
                                <tr>
                                    <td>${doc.name ? doc.name.toUpperCase() : ''}</td>
                                    <td><a href="/${filePath}" target="_blank">View</a></td>
                                    <td>
                                        <a href="javascript:void(0);" 
                                        class="text-danger delete-signoff-document" 
                                        data-id="${doc.id}">
                                        Delete
                                        </a>
                                    </td>
                                    </td>
                                </tr>
                            `);
                    });
                } else {
                    $('#modal-signoff-documents-list').append(`<tr><td colspan="2">No documents found</td></tr>`);
                }

                $('#signOffDocumentsModal').modal('show');
            }
        });
    });

    // When clicking "View Documents of sign off"
    $(document).on('click', '.open-signoff-documents-modal', function() {
        let signoffId = $(this).data('signoff-id');
        $('#form-signoff-id').val(signoffId); // set hidden input
        $('#signOffDocumentsModal').modal('show'); // open modal if using Bootstrap modal
    });

    // Add document via form
    $('#add-signoff-document-form').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: '/ajax/addPostSignOffDoc',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // Append new doc to table
                let filePath = response.file_path.replace('public/', 'storage/');

                $('#modal-signoff-documents-list').append(`
                        <tr>
                            <td>${response.document_name}</td>
                            <td><a href="/${filePath}" target="_blank">View</a></td>
                            <td>
                                <a href="javascript:void(0);" 
                                class="text-danger delete-signoff-document" 
                                data-id="${response.id}">
                                Delete
                                </a>
                            </td>
                        </tr>
                    `);
                // Reset form
                $('#add-signoff-document-form')[0].reset();
            },
            error: function(xhr) {
                console.log(xhr.responseJSON);
                alert(xhr.responseJSON.message || 'Error adding document');
            }
        });
    });

    $(document).on('click', '.delete-signoff-document', function() {
        let id = $(this).data('id');

        if (!confirm("Are you sure you want to delete this document?")) {
            return;
        }

        $.ajax({
            url: `/ajax/SignOffDocumentDelete/${id}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $(`#doc-row-${id}`).remove();
                    alert(response.message);
                } else {
                    alert("Failed to delete document");
                }
            },
            error: function(xhr) {
                alert("Error deleting document");
            }
        });
    });


    $(document).ready(function() {
        // Load states when country changes
        $('#country_id').on('change', function() {
            let countryId = $(this).val();
            $('#state_id').html('<option value="">Select State</option>');
            $('#city_id').html('<option value="">Select City</option>');

            if (countryId) {
                $.get(`/get-states/${countryId}`, function(data) {
                    data.forEach(state => {
                        $('#state_id').append(`<option value="${state.id}">${state.name}</option>`);
                    });
                });
            }
        });

        // Load cities when state changes
        $('#state_id').on('change', function() {
            let stateId = $(this).val();
            $('#city_id').html('<option value="">Select City</option>');

            if (stateId) {
                $.get(`/get-cities/${stateId}`, function(data) {
                    data.forEach(city => {
                        $('#city_id').append(`<option value="${city.id}">${city.name}</option>`);
                    });
                });
            }
        });
    });

    $(document).ready(function() {
        if ($('#country_id').val()) {
            $('#country_id').trigger('change');
        }
        if ($('#state_id').val()) {
            setTimeout(() => {
                $('#state_id').trigger('change');
            }, 500);
        }
    });
</script>
@endpush