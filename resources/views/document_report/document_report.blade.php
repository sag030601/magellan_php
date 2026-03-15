@extends('layouts.app')

@section('title', 'CandidateReport')

@section('content')
<div class="card shadow mb-1">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Report List</h6>
    </div>
</div>

<div class="card mx-auto" style="max-width: 100%;">
    <div class="card-body">
        <form id="filterForm" method="GET" action="{{ route('document-filter') }}">
            <div class="form-row">
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="candidate_id" placeholder="MCM crew ID" value="{{ Request::get('candidate_id') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="rank" class="custom-select form-control custom-select-sm" id="Rank">
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $rank)
                        <option value="{{ $rank['id'] }}" {{ request('rank') == $rank->id ? 'selected="selected"' : '' }}>{{ $rank['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="status" class="custom-select form-control custom-select-sm" id="status">
                        <option value="">Select Status</option>
                        @foreach ($status as $status)
                            <option value="{{ $status['id'] }}">{{ $status['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="vessel_name" class="custom-select form-control custom-select-sm" id="VesselName">
                        <option value="">Select Vessel Name</option>
                        @foreach ($vesselNames as $vesselName)
                        <option value="{{ $vesselName }}" {{ request('vessel_name') == $vesselName ? 'selected="selected"' :'' }}>{{ $vesselName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="document_category" class="custom-select form-control custom-select-sm" id="DocumentCategory" required>
                        <option value="">Select Ducument Category</option>
                        @foreach ($documentCategory as $category)
                        <option value="{{ $category }}" {{ request('document_category') == $category ? 'selected="selected"' : '' }}>
                            {{ $category }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="document_name" class="custom-select form-control custom-select-sm" id="DocumentName">
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="date" class="form-control form-control-sm" name="from_date" placeholder="From" value="{{ request('from_date') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="date" class="form-control form-control-sm" name="to_date" placeholder="To" value="{{ request('to_date') }}">
                </div>
            </div>
            <div class="form-row float-right">
                <button type="submit" class="btn btn-primary btn-sm">Generate</button>
            </div>
        </form>
    </div>
</div>

{{-- Report Section (appears only if records are set and not empty) --}}
@if(isset($records))
<div class="card shadow mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex flex-column">
            <h6 class="m-0 font-weight-bold text-primary">Report Details</h6>
            @if($from && $to)
                <p class="m-0 text-muted">Period - {{ date('d/m/Y', strtotime($from)) }} to {{ date('d/m/Y', strtotime($to)) }}</p>
            @endif
        </div>
        <form action="{{ route('document.export.pdf') }}" method="POST" target="_blank" style="display: inline;">
            @csrf
            <input type="hidden" name="document_category" value="{{ request('document_category') }}">
            <input type="hidden" name="document_name" value="{{ request('document_name') }}">
            <input type="hidden" name="candidate_id" value="{{ request('candidate_id') }}">
            <input type="hidden" name="rank" value="{{ request('rank') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <input type="hidden" name="from_date" value="{{ request('from_date') }}">
            <input type="hidden" name="to_date" value="{{ request('to_date') }}">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Export PDF
            </button>
        </form>
    </div>
    <div class="table-responsive">
        @if(in_array($reportType, ['Passport', 'CDC']))
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="bg-primary text-white">
                        <th class="small">Candidate No.</th>
                        <th class="small">Candidate Name</th>
                        <th class="small">Rank</th>
                        <th class="small">Nationality</th>
                        <th class="small">Status</th>
                        <th class="small">Vessel Name</th>
                        <th class="small">Date Of Birth</th>
                        <th class="small">{{ $reportType }} No.</th>
                        <th class="small">{{ $reportType }} Issue Date</th>
                        <th class="small">{{ $reportType }} Expiry Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                        <tr>
                            <td class="small"><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                            <td class="small">{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->availabilityStatus->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->vessel_name ?? '') }}</td>
                            <td class="small">
                                {{ optional($record->candidate)->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}
                            </td>
                            <td class="small">{{ $record->certificate_number ?? '' }}</td>
                            <td class="small">{{ $record->issue_date ? date('d-m-Y', strtotime($record->issue_date)) : '' }}</td>
                            <td class="small">{{ $record->expiry_date ? date('d-m-Y', strtotime($record->expiry_date)) : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif (in_array($reportType, ['STCW', 'DCE', 'Value Added Course', 'Other']))
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="bg-primary text-white">
                        <th class="small">Candidate No.</th>
                        <th class="small">Candidate Name</th>
                        <th class="small">Rank</th>
                        <th class="small">Nationality</th>
                        <th class="small">Status</th>
                        <th class="small">Vessel Name</th>
                        <th class="small">Date Of Birth</th>
                        <th class="small">Document Category</th>
                        <th class="small">Document Name/Type</th>
                        @if($reportType == 'STCW')
                            <th class="small">STCW Code/Regulation</th>
                        @endif
                        <th class="small">Certificate Number</th>
                        <th class="small">Issue Date</th>
                        <th class="small">Expiry Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                        <tr>
                            <td class="small"><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                            <td class="small">{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->availabilityStatus->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->vessel_name ?? '') }}</td>
                            <td class="small">
                                {{ optional($record->candidate)->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}
                            </td>
                            <td class="small">{{ $reportType ?? '' }}</td>
                            <td class="small">{{ $record->documentType->name ?? '' }}</td>
                            @if ($reportType == 'STCW')
                                <td class="small">{{ $record->stcw_regulation ?? '' }}</td>
                            @endif
                            <td class="small">{{ $record->certificate_number ?? '' }}</td>
                            <td class="small">{{ $record->issue_date ? date('d-m-Y', strtotime($record->issue_date)) : '' }}</td>
                            <td class="small">{{ $record->expiry_date ? date('d-m-Y', strtotime($record->expiry_date)) : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif ($reportType == 'Licence')
            {{-- Content for Licence --}}
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="bg-primary text-white">
                        <th class="small">Candidate No.</th>
                        <th class="small">Candidate Name</th>
                        <th class="small">Rank</th>
                        <th class="small">Nationality</th>
                        <th class="small">Date Of Birth</th>
                        <th class="small">Passport No.</th>
                        <th class="small">Status</th>
                        <th class="small">Vessel Name</th>
                        <th class="small">License Type</th>
                        <th class="small">License Number</th>
                        <th class="small">Capacity</th>
                        <th class="small">Date of Issue</th>
                        <th class="small">Date of Expiry</th>
                        <th class="small">Issue Revalidation Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                        <tr>
                            <td class="small"><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                            <td class="small">{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                            <td class="small">
                                {{ optional($record->candidate)->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}
                            </td>
                            <td class="small">{{ strtoupper($record->candidate->passport_number ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->availabilityStatus->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->vessel_name ?? '') }}</td>
                            <td class="small">{{ str_replace('_', ' ', strtoupper($record->type)) ?? '' }}</td>
                            <td class="small">{{ $record->document_number ?? '' }}</td>
                            <td class="small">{{ str_replace('_', ' ', strtoupper($record->capacity)) ?? '' }}</td>
                            <td class="small">{{ $record->original_issue_date ? date('d-m-Y', strtotime($record->original_issue_date)) : '' }}</td>
                            <td class="small">{{ $record->expiry_date ? date('d-m-Y', strtotime($record->expiry_date)) : '' }}</td>
                            <td class="small">{{ $record->issue_revalidation_date ? date('d-m-Y', strtotime($record->issue_revalidation_date)) : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif ($reportType == 'Visa')
            {{-- Content for Visa --}}
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead>
                    <tr class="bg-primary text-white">
                        <th class="small">Candidate No.</th>
                        <th class="small">Candidate Name</th>
                        <th class="small">Rank</th>
                        <th class="small">Nationality</th>
                        <th class="small">Date Of Birth</th>
                        <th class="small">Passport No.</th>
                        <th class="small">Visa No.</th>
                        <th class="small">Status</th>
                        <th class="small">Visa Entry Category</th>
                        <th class="small">Visa Type</th>
                        <th class="small">Border/ Ref No.</th>
                        <th class="small">Date of Issue Visa</th>
                        <th class="small">Date of Expiry Visa</th>
                        <th class="small">Date of Arrival</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $record)
                        <tr>
                            <td class="small"><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                            <td class="small">{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                            <td class="small">
                                {{ optional($record->candidate)->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}
                            </td>
                            <td class="small">{{ strtoupper($record->candidate->passport_number ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->certificate_number) ?? '' }}</td>
                            <td class="small">{{ strtoupper($record->candidate->availabilityStatus->name ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->visa_category) ?? '' }}</td>
                            <td class="small">{{ str_replace('_', ' ', strtoupper($record->visa_entry_type)) ?? '' }}</td>
                            <td class="small">{{ $record->border_number ?? '' }}</td>
                            <td class="small">{{ $record->issue_date ? date('d-m-Y', strtotime($record->issue_date)) : '' }}</td>
                            <td class="small">{{ $record->expiry_date ? date('d-m-Y', strtotime($record->expiry_date)) : '' }}</td>
                            <td class="small">{{ $record->visa_arrival_date ? date('d-m-Y', strtotime($record->visa_arrival_date)) : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endif
@php
    $passportOptions = $documentType->where('name', 'Passport')->pluck('name', 'id')->toArray();
    $cdcOptions = $documentType->where('name', 'Seaman Book')->pluck('name', 'id')->toArray();
    $visaOptions = ['Single Entry', 'Multiple Entry'];
    $stcwOptions = $documentType->whereNotIn('name', [
        'VISA Copy', 'Seaman Book', 'Passport', 'SID', 'PAN Card', 'AADHAR Card'
    ])->pluck('name', 'id')->toArray();
    $otherOptions = $documentType->whereIn('name', [
        'SID', 'PAN Card', 'AADHAR Card'
    ])->pluck('name', 'id')->toArray();
    $licenseOptions = ['Certificate of Competency','Certificate of Endorsement','Certificate of Equivalency']
@endphp

<script>
    function populateDocumentNames(categoryValue, selectedDocumentName = '') {
        const selectElement = document.getElementById('DocumentName');
        selectElement.innerHTML = '<option value="">Select Document Name</option>';

        // ✅ Convert PHP arrays to JSON safely
        const passportOptions = @json($passportOptions);
        const cdcOptions = @json($cdcOptions);
        const visaOptions = @json($visaOptions);
        const stcwOptions = @json($stcwOptions);
        const otherOptions = @json($otherOptions);
        const licenseOptions = @json($licenseOptions);
        const dceOptions = stcwOptions;
        const valueAddedOptions = stcwOptions;

        let options = {};

        if (categoryValue === 'Passport') options = passportOptions;
        else if (categoryValue === 'CDC') options = cdcOptions;
        else if (categoryValue === 'Visa') options = visaOptions;
        else if (categoryValue === 'STCW') options = stcwOptions;
        else if (categoryValue === 'Other') options = otherOptions;
        else if (categoryValue === 'DCE') options = dceOptions;
        else if (categoryValue === 'Licence') options = licenseOptions;
        else if (categoryValue === 'Value Added Course') options = valueAddedOptions;

        for (const [key, value] of Object.entries(options)) {
            const newOption = new Option(value, value);
            if (value === selectedDocumentName) newOption.selected = true;
            selectElement.add(newOption);
        }
    }

    // Trigger on change
    document.getElementById('DocumentCategory').addEventListener('change', function () {
        populateDocumentNames(this.value);
    });

    // Trigger on load (retain selections)
    document.addEventListener('DOMContentLoaded', function () {
        const selectedCategory = "{{ request('document_category') }}";
        const selectedDocumentName = "{{ request('document_name') }}";

        if (selectedCategory) {
            populateDocumentNames(selectedCategory, selectedDocumentName);
        }
    });
</script>
@endsection