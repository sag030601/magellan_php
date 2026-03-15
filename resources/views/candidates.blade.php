@extends('layouts/app')

@section('title', 'Candidates')
@section('content')
<!-- Page Heading -->
<h1 class="h3 text-gray-800">Candidates</h1>
<p>Search</p>
<div class="card mx-auto" style="max-width: 100%;">
    <div class="card-body">
        <form>
            <div class="form-row">
                <div class="form-group col-md-2 mb-2">
                    <select name="rank" class="custom-select form-control custom-select-sm" id="Rank">
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $rank)
                        <option value="{{ $rank['id'] }}" {{ Request::get('rank') == $rank->id ? 'selected="selected"' : '' }}>{{ $rank['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="nationality" class="custom-select form-control custom-select-sm" id="Nationality">
                        <option value="">Select Nationality</option>
                        @foreach ($countries as $country)
                        <option value="{{ $country['id'] }}" {{ Request::get('nationality') == $country->id ? 'selected="selected"' :'' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="given_name" placeholder="Given Name" value="{{ Request::get('given_name') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="surname" placeholder="Surname" value="{{ Request::get('surname') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="passport_number" placeholder="Passport Number" value="{{ Request::get('passport_number') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="cdc_number" placeholder="CDC Number" value="{{ Request::get('cdc_number') }}">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="indos_number" placeholder="Indos Number" value="{{ Request::get('indos_number') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="contact_no" placeholder="Contact No" value="{{ Request::get('contact_no') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="email" placeholder="Email ID" value="{{ Request::get('email') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="vessel_type" class="custom-select form-control custom-select-sm" id="Engine Make/Type">
                        <option value="">Select Vessel Type</option>
                        @foreach ($vesselTypes as $vesselType)
                        <option value="{{ $vesselType['id'] }}" {{ Request::get('vessel_type') == $vesselType->id ? 'selected="selected"' :'' }}>{{ $vesselType->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="license_authority" class="custom-select form-control custom-select-sm" id="LicenseAuthority">
                        <option value="">Select License Authority</option>
                        @foreach ($countries as $country)
                        <option value="{{ $country['id'] }}" {{ Request::get('license_authority') == $country->id ? 'selected="selected"' :'' }}>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="engine_make" class="custom-select form-control custom-select-sm" id="Engine Make/Type">
                        <option value="">Select Engine Make/Type</option>
                        @foreach ($engineMakes as $engineMake)
                        <option value="{{ $engineMake['id'] }}" {{ Request::get('engine_make') == $engineMake->id ? 'selected="selected"' :'' }}>{{ $engineMake->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-2 mb-2">
                    <select name="availability_status" class="custom-select form-control custom-select-sm" id="Engine Make/Type">
                        <option value="">Select Availability Status</option>
                        @foreach ($availabilityStatus as $avbltyStatus)
                        <option value="{{ $avbltyStatus['id'] }}" {{ Request::get('availability_status') == $avbltyStatus->id ? 'selected="selected"' :'' }}>{{ $avbltyStatus->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="availability_from" id="availability_from" placeholder="Availability From" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" value="{{ Request::get('availability_from') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="availability_to" id="availability_to" placeholder="Availability To" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" value="{{ Request::get('availability_to') }}">
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="USAvisa_status" class="custom-select form-control custom-select-sm" id="Engine Make/Type">
                        <option value="">Select USA Visa Status</option>
                        @foreach ($USAVisaStatus as $USVisaStatus)
                        <option value="{{ $USVisaStatus['id'] }}" {{ Request::get('USAvisa_status') == $USVisaStatus->id ? 'selected="selected"' :'' }}>{{ $USVisaStatus->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="aramco_charter" class="custom-select form-control custom-select-sm" id="aramco_charter">
                        <option value="">Aramco Charter</option>
                        <option value="yes" {{ Request::get('aramco_charter') == 'yes' ? 'selected' : '' }}>YES</option>
                        <option value="no" {{ Request::get('aramco_charter') == 'no' ? 'selected' : '' }}>NO</option>
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <input type="text" class="form-control form-control-sm" name="candidate_id" placeholder="MCM crew ID" value="{{ Request::get('candidate_id') }}">
                </div>
            </div>
            {{--  <div class="form-row">
                <div class="form-group col-md-2 mb-2">
                    <select name="state" class="custom-select form-control custom-select-sm">
                        <option value="">Select State</option>
                        @foreach ($states as $state)
                        <option value="{{ $state->id }}" {{ Request::get('state') == $state->id ? 'selected="selected"' : '' }}>{{ $state->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2 mb-2">
                    <select name="city" class="custom-select form-control custom-select-sm">
                        <option value="">Select City</option>
                        @foreach ($cities as $city)
                        <option value="{{ $city->id }}" {{ Request::get('city') == $city->id ? 'selected="selected"' : '' }}>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>  --}}
            <div class="form-row float-right">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </div>
        </form>
    </div>
</div>

<!-- DataTales Example -->
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="font-weight-bold text-primary">Candidates List</h6>
        <form action="{{ route('export.reports') }}" method="POST" class="form-inline d-flex align-items-center">
            @csrf
            <div class="form-group mx-2">
                <label class="mr-2">From</label>
                <input type="date" class="form-control form-control-sm" name="from_date" value="{{ Request::get('from_date') }}" required>
            </div>
            <div class="form-group mx-2">
                <label class="mr-2">To</label>
                <input type="date" class="form-control form-control-sm" name="to_date" value="{{ Request::get('to_date') }}" required>
            </div>
            <button class="btn btn-success btn-sm ml-2">Export Remarks</button>
        </form>
    </div>
    <div class="card-body">
        @if (count($candidates) > 0)
        <div class="table-responsive">
            <table class="table table-sm table-bordered table-hover" style="font-size:13px;">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>CID</th>
                        <th>Name</th>
                        <th>Nationality</th>
                        <th>Rank</th>
                        <th>Availability Status</th>
                        <th>Availability Date</th>
                        <th>Follow Up Date</th>
                        <th>Contact No1.</th>
                        <th>Vessel Type</th>
                        <th>Current Vessel Name</th>
                        <th>Remarks</th>
                        @if(auth()->user()->role == "admin")
                            <th>Action</th>
                        @endif
                    </tr>
                </thead>
                <tfoot class="bg-primary text-white">
                    <tr>
                        <th>CID</th>
                        <th>Name</th>
                        <th>Nationality</th>
                        <th>Rank</th>
                        <th>Availability Status</th>
                        <th>Availability Date</th>
                        <th>Follow Up Date</th>
                        <th>Contact No1.</th>
                        <th>Vessel Type</th>
                        <th>Current Vessel Name</th>
                        <th>Remarks</th>
                        @if(auth()->user()->role == "admin")
                            <th>Action</th>
                        @endif
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($candidates as $candidate)
                    <tr>
                        <td class="small">
                            <a href="/editCandidate/{{ $candidate->id }}">{{ $candidate->id }}</a><br>
                        </td>
                        <td class="small">{{ strtoupper($candidate->given_name) }} {{ strtoupper($candidate->surname) }}</td>
                        <td class="small">{{ strtoupper($candidate->nationality) }}</td>
                        <td class="small">{{ strtoupper($candidate->rank) }}</td>
                        <td class="small">{{ strtoupper($candidate->availability_status) }}</td>
                        <td class="small">{{ $candidate->availability_date ? date('d-m-Y', strtotime($candidate->availability_date)) : '' }}</td>
                        <td class="small">{{ $candidate->followup_date ? date('d-m-Y', strtotime($candidate->followup_date)) : '' }}</td>
                        <td class="small">{{ $candidate->contact_no_1 }}</td>
                        <td class="small">{{ strtoupper($candidate->vessel_name) }}</td>
                        <td class="small">{{$candidate->signOnDocs()->latest('id')->first()?->vessel_name ? $candidate->signOnDocs()->latest('id')->first()?->vessel_name : $candidate->services()->latest('sign_on_date')->first()?->vessel_name}}</td>
                        <td class="text-nowrap">
                            @if($candidate->cv_upload_path)
                            <a href="{{url( str_replace('public/','storage/',$candidate->cv_upload_path))}}" target="_blank"><small>View CV</small></a> <br>
                            @else
                            <small>--</small><br>
                            @endif
                            <a href="/editCandidate/{{ $candidate->id }}#remarks"><small>View Remark</small></a><small> - {{ array_key_exists($candidate->id,$CandidateRemarks)? \Carbon\Carbon::parse($CandidateRemarks[$candidate->id]->created_at)->setTimezone('Asia/Kolkata')->format('M j, Y, g:i a'):''}}</small>
                        </td>
                        @if(auth()->user()->role == "admin")
                            <td>
                                <a href="deleteCandidate/{{ $candidate->id }}" class="delete-seafarers-document text-danger">Delete</a>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{$candidates->links()}}
        </div>
        @else
        <p>No Result</p>
        @endif
    </div>
</div>
@endsection
@push('scripts')
<script>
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
                text: 'Select City',
                selected: true
            }));
            for (const iterator of response.data.city) {
                $('select[name="city"]').append($('<option>', {
                    value: iterator.id,
                    text: iterator.name
                }));
            }

        }).catch(function(error) {
            console.log(error);
        });
    });
</script>
@endpush