@extends('layouts/app')

@section('title', 'Add Candidate')
@section('content')
<!-- Page Heading -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Add Candidate</h6>
    </div>
   <div class="card-body">
        <form class="needs-validation" method="POST" action="{{ route('candidate.add') }}" enctype="multipart/form-data" autocomplete="off">
            @csrf
            {{-- First Row --}}
            <div class="form-row">
                <div class="form-group col-2">
                    <label for="Surname" class="small">SURNAME</label>
                    <input name="surname" type="text" class="form-control @error('surname') is-invalid @enderror" id="Surname" value="{{ old('surname') }}">
                    @error('surname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-2">
                    <label for="Name" class="small">NAME</label>
                    <input name="given_name" type="text" class="form-control @error('given_name') is-invalid @enderror" id="Name" value="{{ old('given_name') }}">
                    @error('given_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-2">
                    <label for="MiddleName" class="small">MIDDLE NAME</label>
                    <input name="middle_name" type="text" class="form-control @error('middle_name') is-invalid @enderror" id="MiddleName" value="{{ old('middle_name') }}">
                    @error('middle_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-2">
                    <label for="Rank" class="small">RANK</label>
                    <select name="rank" class="custom-select form-control @error('rank') is-invalid @enderror" id="Rank">
                        <option value="">Select Rank</option>
                        @foreach ($ranks as $rank)
                            <option value="{{ $rank['id'] }}" {{ old('rank') == $rank['id'] ? 'selected' : '' }}>{{ $rank['name'] }}</option>
                        @endforeach
                    </select>
                    @error('rank')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="License" class="small">LICENSE AUTHORITY</label>
                    <select name="license" id="License" class="custom-select form-control @error('licese') is-invalid @enderror">
                        <option value="">-- Select License --</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country['id'] }}" 
                                {{ (old('license', $data['candidate']['license'] ?? '') == $country['id']) ? 'selected' : '' }}>
                                {{ $country['name'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('license')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group col-2">
                    <label class="small">VESSEL TYPE</label>
                    <input type="text" 
                        id="vesselTypeDisplay" 
                        class="custom-select form-control @error('vessel_type') is-invalid @enderror" 
                        placeholder="Select..."
                        data-toggle="modal"
                        data-target="#vesselTypeModal" required>
                        <input type="hidden" name="vessel_type[]" id="vesselTypeHidden">
                </div>
            </div>

            {{-- Second Row --}}
            <div class="form-row">
                <div class="form-group col-2">
                    <label for="AramcoCharter" class="small">Aramco Charter</label>
                    <select name="aramco_charter" class="custom-select form-control @error('aramco_charter') is-invalid @enderror" id="AramcoCharter" required>
                        <option value="">Select Aramco Charter</option>
                        <option value="yes" {{ old('aramco_charter') == 'yes' ? 'selected' : '' }}>YES</option>
                        <option value="no" {{ old('aramco_charter') == 'no' ? 'selected' : '' }}>NO</option>
                    </select>
                    @error('aramco_charter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="dob" class="small">DOB</label>
                    <input name="date_of_birth" type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="dob" value="{{ old('date_of_birth') }}" required>
                    @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="pob" class="small">PlACE OF BIRTH</label>
                    <input name="place_of_birth" type="text" class="form-control @error('place_of_birth') is-invalid @enderror" id="pob" value="{{ old('place_of_birth') }}">
                    @error('place_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="Nationality" class="small">NATIONALITY</label>
                    <select name="nationality" class="custom-select form-control @error('nationality') is-invalid @enderror" id="Nationality">
                        <option value="">Select Country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country['id'] }}" {{ old('nationality') == $country['id'] ? 'selected' : '' }}>{{ $country['name'] }}</option>
                        @endforeach
                    </select>
                    @error('nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-2">
                    <label for="Religion" class="small">RELIGION</label>
                    <select name="religion" class="custom-select form-control @error('religion') is-invalid @enderror" id="Religion">
                        <option value="">Select Religion</option>
                        <option value="hindu" {{ old('religion') == 'hindu' ? 'selected' : '' }}>Hindu</option>
                        <option value="muslim" {{ old('religion') == 'muslim' ? 'selected' : '' }}>Muslim</option>
                        <option value="christian" {{ old('religion') == 'christian' ? 'selected' : '' }}>Christian</option>
                    </select>
                    @error('religion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="Gender" class="small">GENDER</label>
                    <select name="gender" class="custom-select form-control @error('gender') is-invalid @enderror" id="Gender">
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Third Row --}}
            <div class="form-row">
                <div class="form-group col-2">
                    <label for="MaritalStatus" class="small">MARITAL STATUS</label>
                    <select name="marital_status" class="custom-select form-control @error('marital_status') is-invalid @enderror" id="MaritalStatus">
                        <option value="">Select Marital Status</option>
                        <option value="married" {{ old('marital_status') == 'married' ? 'selected' : '' }}>Married</option>
                        <option value="single" {{ old('marital_status') == 'single' ? 'selected' : '' }}>Single</option>
                    </select>
                    @error('marital_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="PassportNumber" class="small">PASSPORT NUMBER</label>
                    <input name="passport_number" type="text" class="form-control @error('passport_number') is-invalid @enderror" id="PassportNumber" value="{{ old('passport_number') }}" required>
                    @error('passport_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="PassportIssueDate" class="small">PASSPORT ISSUE</label>
                    <input name="passport_issue_date" type="date" class="form-control @error('passport_issue_date') is-invalid @enderror" id="PassportIssueDate" value="{{ old('passport_issue_date') }}">
                    @error('passport_issue_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="PassportExpiryDate" class="small">PASSPORT EXPIRY</label>
                    <input name="passport_expiry_date" type="date" class="form-control @error('passport_expiry_date') is-invalid @enderror" id="PassportExpiryDate" value="{{ old('passport_expiry_date') }}">
                    @error('passport_expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="CdcNumber" class="small">CDC NUMBER</label>
                    <input name="cdc_number" type="text" class="form-control @error('cdc_number') is-invalid @enderror" id="CdcNumber" value="{{ old('cdc_number') }}" required>
                    @error('cdc_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="CdcIssueDate" class="small">CDC DATE OF ISSUE</label>
                    <input name="cdc_issue_date" type="date" class="form-control @error('cdc_issue_date') is-invalid @enderror" id="CdcIssueDate" value="{{ old('cdc_issue_date') }}">
                    @error('cdc_issue_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Fourth Row --}}
            <div class="form-row">
                
                <div class="form-group col-2">
                    <label for="CdcExpiryDate" class="small">CDC DATE OF EXPIRY</label>
                    <input name="cdc_expiry_date" type="date" class="form-control @error('cdc_expiry_date') is-invalid @enderror" id="CdcExpiryDate" value="{{ old('cdc_expiry_date') }}">
                    @error('cdc_expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="indos_number" class="small">INDOS NUMBER</label>
                    <input name="indos_number" type="text" class="form-control @error('indos_number') is-invalid @enderror" id="IndosNumber" value="{{ old('indos_number') }}" required>
                    @error('indos_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="AvailabilityStatus" class="small">STATUS</label>
                    <select name="availability_status" class="custom-select form-control @error('availability_status') is-invalid @enderror" id="AvailabilityStatus">
                        <option value="">Select Availability Status</option>
                        @foreach ($availabilityStatus as $status)
                            <option value="{{ $status['id'] }}" {{ old('availability_status') == $status['id'] ? 'selected' : '' }}>{{ $status['name'] }}</option>
                        @endforeach
                    </select>
                    @error('availability_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="AvailabilityDate" class="small">AVAILABILITY DATE</label>
                    <input name="availability_date" type="date" class="form-control @error('availability_date') is-invalid @enderror" id="AvailabilityDate" value="{{ old('availability_date') }}" required>
                    @error('availability_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group col-2">
                    <label for="FollowUpDate" class="small">Follow-Up Date</label>
                    <input name="followup_date" type="date" class="form-control @error('followup_date') is-invalid @enderror" id="FollowUpDate" value="{{ old('followup_date') }}">
                    @error('followup_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="form-group col-2">
                    <label for="PhotoUpload" class="small">Upload Photo</label>
                    <input name="photo_upload" type="file" class="form-control-file @error('photo_upload') is-invalid @enderror" id="PhotoUpload">
                    @error('photo_upload')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group col-2">
                    <label for="CVUpload" class="small">CV Upload</label>
                    <input name="cv_upload" type="file" class="form-control-file @error('cv_upload') is-invalid @enderror" id="CVUpload">
                    @error('cv_upload')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection
<div class="modal fade" id="vesselTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title">Select Vessel Types</h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-2" style="max-height:200px; overflow-y:auto;">
                @foreach ($vesselType as $type)
                <div class="form-check">
                    <input class="form-check-input vessel-type-option" 
                        type="checkbox" 
                        value="{{ $type['id'] }}">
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
    $('form[name="form-add-candidate"]').submit(function(e) {
        e.preventDefault();
        const _this = this;
        const bodyFormData = new FormData(_this);
        $(_this).find('button[type="submit"]').prop('disabled', true).append('<i class="fas fa-spinner fa-fw fa-spin" aria-hidden="true"></i>');
        $(_this).find('.is-invalid').removeClass('is-invalid');
        axios({
            method: 'post',
            url: '/ajax/addCandidate',
            data: bodyFormData,
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        }).then(function(response) {
            //handle success
            console.log('Success', response.data);
            $(_this).find('button[type="submit"]').prop('disabled', false).find('i').remove();
            if (response.data.id) {
                window.location = '/editCandidate/' + response.data.id;
            }

        }).catch(error => {
            if (error.response) {
                for (const key in error.response.data.errors) {
                    if (error.response.data.errors.hasOwnProperty(key)) {
                        if (key.indexOf('.') == -1) {
                            $(_this).find('[name=' + key + ']').addClass('is-invalid').parent().find('.invalid-feedback').text(error.response.data.errors[key][0]);
                        } else {
                            let keys = key.split('.');
                            if (keys[0] == 'seafarers_documents' && keys[1] == 'country') {
                                $($('#SeafarersDocsList > div').get(0)).find('#sd_country').addClass('is-invalid');
                            }
                            //$($('[name="seafarers_documents\\[document_type\\]\\[\\]"]')[0]).val();
                            console.log('[name="' + keys[0] + '\\\\[' + keys[1] + '\\\\]\\\\[\\\\]"]');
                            console.log($($('[name="' + keys[0] + '\\[' + keys[1] + '\\]\\[\\]"]')[0]));
                            //$($('table#SeafarersDocuments tbody tr')[0]).find('td').get(keys[3]).append(error.response.data.errors[key][0]);
                        }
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
</script>
@endpush