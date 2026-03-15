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
        <form id="filterForm" method="GET" action="{{ route('filter') }}">
            <div class="form-row">
                <div class="form-group col-md-2 mb-2">
                    <select name="rank" class="custom-select form-control custom-select-sm" id="Rank">
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $rank)
                        <option value="{{ $rank['id'] }}" {{ request('rank') == $rank->id ? 'selected="selected"' : '' }}>{{ $rank['name'] }}</option>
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
                    <select name="status" class="custom-select form-control custom-select-sm" id="status" required>
                        <option value="">Select Status</option>
                        <option value="sign-on" {{ request('status') == 'sign-on' ? 'selected="selected"' : '' }}>Signed on</option>
                        <option value="13" {{ request('status') == '13' ? 'selected="selected"' : '' }}>Onboard with us</option>
                        <option value="14" {{ request('status') == '14' ? 'selected="selected"' : '' }}>Signed off</option>
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="date" class="form-control form-control-sm" name="from_date" placeholder="From" value="{{ request('from_date') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="date" class="form-control form-control-sm" name="to_date" placeholder="To" value="{{ request('to_date') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="nationality" class="custom-select form-control custom-select-sm" id="Nationality">
                        <option value="">Select Nationality</option>
                        @foreach ($countries as $country)
                        <option value="{{ $country['id'] }}" {{ request('nationality') == $country->id ? 'selected="selected"' :'' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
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
        <div>
            <a class="btn btn-danger btn-sm" href="{{ route('export.pdf', ['reportType' => request('status')] + request()->query()) }}" target="_blank">Print PDF</a>
        </div>
    </div>
    <div class="card-body">
        @if(count($records) > 0)
            <div class="table-responsive">
                @if ($reportType == 'signOn')
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead>
                        <tr class="bg-primary text-white">
                            <th class="small">Crew ID</th>
                            <th class="small">Crew Name</th>
                            <th class="small">Rank</th>
                            <th class="small">Nationality</th>
                            <th class="small">Date of Birth</th>
                            <th class="small">Place of Birth</th>
                            <th class="small">Passsport No.</th>
                            <th class="small">PPT Issue Date</th>
                            <th class="small">PPT Expiry Date</th>
                            <th class="small">CDC No.</th>
                            <th class="small">CDC Issue Date</th>
                            <th class="small">CDC Expiry Date</th>
                            <th class="small">Sign On Date</th>
                            <th class="small">Sign Off Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                            <tr>
                                <td class="small"><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                                <td class="small">{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                                <td class="small">{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                                <td class="small">{{ strtoupper($record->candidate->nationality->name ?? '') }}</td>
                                <td class="small">{{ $record->candidate->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}</td>
                                <td class="small">{{ strtoupper($record->candidate->place_of_birth ?? '') }}</td>
                                <td class="small">{{ $record->candidate->passport_number}}</td>
                                <td class="small">{{ $record->candidate->passport_issue_date ? date('d-m-Y', strtotime($record->candidate->passport_issue_date)) : '' }}</td>
                                <td class="small">{{ $record->candidate->passport_expiry_date ? date('d-m-Y', strtotime($record->candidate->passport_expiry_date)) : '' }}</td>
                                <td class="small">{{ $record->candidate->cdc_number}}</td>
                                <td class="small">{{ $record->candidate->cdc_issue_date ? date('d-m-Y', strtotime($record->candidate->cdc_issue_date)) : '' }}</td>
                                <td class="small">{{ $record->candidate->cdc_expiry_date ? date('d-m-Y', strtotime($record->candidate->cdc_expiry_date)) : '' }}</td>
                                <td class="small">{{ $record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                                <td class="small">{{ $record->sign_off_due ? date('d-m-Y', strtotime($record->sign_off_due)) : '' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
                
                {{-- ALL SIGN ON TABLE --}}
                @if($reportType == 'allSignOn')
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead>
                        <tr class="bg-primary text-white">
                            <th class="small">Crew ID</th>
                            <th class="small">Crew Name</th>
                            <th class="small">Rank</th>
                            <th class="small">DOB</th>
                            <th class="small">Current Ship</th>
                            <th class="small">Status</th>
                            <th class="small">Contract Start</th>
                            <th class="small">Sign On Date</th>
                            <th class="small">Sign Off Due</th>
                            <th class="small">Days Remaining</th>
                            <th class="small">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                            <tr>
                                <td class="small"><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                                <td class="small">{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                                <td class="small">{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                                <td class="small">{{ $record->candidate->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}</td>
                                <td class="small">{{ strtoupper($record->vessel_name ?? '') }}</td>
                                <td class="small">
                                    @php
                                        $to_date = request('to_date') ? strtotime(request('to_date')) : '';
                                        $sign_off_due = $record->sign_off_due ? strtotime($record->sign_off_due) : '';
                                        $sign_on_date = $record->sign_on_date ? strtotime($record->sign_on_date) : '';
                                    @endphp
                                    @if($from && $to)
                                        @if($to_date >= $sign_on_date && $to_date <= $sign_off_due)
                                            ON-BOARD
                                        @else
                                            ON-LEAVE
                                        @endif
                                    @else
                                        {{ $record->candidate->availabilityStatus->name }}
                                    @endif
                                </td>
                                <td class="small">{{ $record->contract_start_date ? date('d-m-Y', strtotime($record->contract_start_date)) : '' }}</td>
                                <td class="small">{{ $record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                                <td class="small">{{ $record->sign_off_due ? date('d-m-Y', strtotime($record->sign_off_due)) : '' }}</td>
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
                                <td class="small">{{ strtoupper($record->remark ?? '') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif

                @if($reportType == 'signOff')
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead>
                        <tr class="bg-primary text-white">
                            <th class="small">Crew ID</th>
                            <th class="small">Crew Name</th>
                            <th class="small">Rank</th>
                            <th class="small">DOB</th>
                            <th class="small">Current/Previous Ship</th>
                            <th class="small">Status</th>
                            <th class="small">Sign On Date</th>
                            <th class="small">Sign Off Date</th>
                            <th class="small">Contract Days</th>
                            <th class="small">Sign Off Reason</th>
                            <th class="small">Availability</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                        <tr>
                            <td class="small"><a href="/editCandidate/{{ $record->candidate_id }}">{{ strtoupper($record->candidate_id) }}</a></td>
                            <td class="small">{{ strtoupper($record->candidate->given_name ?? '') }} {{ strtoupper($record->candidate->surname ?? '') }}</td>
                            <td class="small">{{ strtoupper($record->candidate->rank->name ?? '') }}</td>
                            <td class="small">{{ $record->candidate->date_of_birth ? date('d-m-Y', strtotime($record->candidate->date_of_birth)) : '' }}</td>
                            <td class="small">{{ strtoupper($record->vessel_name ?? '') }}</td>
                            <td class="small">ON-LEAVE</td>
                            <td class="small">{{$record->sign_on_date ? date('d-m-Y', strtotime($record->sign_on_date)) : '' }}</td>
                            <td class="small">{{ $record->sign_off_date ? date('d-m-Y', strtotime($record->sign_off_date)) : '' }}</td>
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
                            <td class="small">{{ strtoupper($record->sign_off_reason ?? '') }}</td>
                            <td class="small">{{ $record->candidate->availability_date ? date('d-m-Y', strtotime($record->candidate->availability_date)) : '' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        @else
            <div class="alert alert-info">No records found for the selected criteria.</div>
        @endif
    </div>
</div>
@endif
@endsection