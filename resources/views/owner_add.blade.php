@extends('layouts/app')

@section('title', 'Add Owner')
@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Add Agreement And Contract Detail</h6>
    </div>
    <div>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="container-fluid" style="max-height: 90vh; overflow-y: auto;">
            <form class="needs-validation bg-light p-3 rounded shadow-sm" method="POST" action="{{ isset($owner) ? url('/owner/save/' . $owner->id) : url('/owner/save') }}" enctype="multipart/form-data">
                @csrf

                {{-- Row 1 --}}
                <div class="form-row g-2">
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Registered Ship Owner Name <span class="text-danger">*</span></label>
                        <input name="registered_ship_owner" type="text" class="form-control form-control-sm bg-light border-dark" autocomplete="off" value="{{ old('registered_ship_owner', $owner->registered_ship_owner ?? '') }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Ship Owner Representative Name <span class="text-danger">*</span></label>
                        <input name="ship_owner_representative" type="text" class="form-control form-control-sm bg-light border-dark" autocomplete="off" value="{{ old('ship_owner_representative', $owner->ship_owner_representative ?? '') }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Principle Name <span class="text-danger">*</span></label>
                        <input name="principle_name" type="text" class="form-control form-control-sm bg-light border-dark" autocomplete="off" value="{{ old('principle_name', $owner->principle_name ?? '') }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Contact Number <span class="text-danger">*</span></label>
                        <input name="contact_number" type="number" class="form-control form-control-sm bg-light border-dark" autocomplete="off" value="{{ old('contact_number', $owner->contact_number ?? '') }}">
                    </div>
                </div>

                {{-- Row 2 --}}
                <div class="form-row g-2 mt-2">
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Email <span class="text-danger">*</span></label>
                        <input name="email" type="text" class="form-control form-control-sm bg-light border-dark" autocomplete="off" value="{{ old('email', $owner->email ?? '') }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Registered Ship Owner Address <span class="text-danger">*</span></label>
                        <textarea name="registered_ship_owner_address" class="form-control form-control-sm bg-light border-dark" rows="2">{{ old('registered_ship_owner_address', $owner->registered_ship_owner_address ?? '') }}</textarea>
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Ship Owner Representative Address <span class="text-danger">*</span></label>
                        <textarea name="ship_owner_representative_address" class="form-control form-control-sm bg-light border-dark" rows="2">{{ old('ship_owner_representative_address', $owner->ship_owner_representative_address ?? '') }}</textarea>
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Principle Address <span class="text-danger">*</span></label>
                        <textarea name="principle_address" class="form-control form-control-sm bg-light border-dark" rows="2">{{ old('principle_address', $owner->principle_address ?? '') }}</textarea>
                    </div>
                </div>

                {{-- Row 3 --}}
                <div class="form-row g-2 mt-2">
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Validity Type</label>
                        <select name="validity_type" class="form-control form-control-sm bg-light border-dark">
                            <option value="">Select Validity Type</option>
                            <option value="validity_not_mentioned" {{ old('validity_type', $owner->validity_type ?? '') == 'validity_not_mentioned' ? 'selected' : '' }}>Validity not Mentioned</option>
                            <option value="validity_till" {{ old('validity_type', $owner->validity_type ?? '') == 'validity_till' ? 'selected' : '' }}>Validity Till</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Validity Date <span class="text-danger">*</span></label>
                        <input name="validity_date" type="date" class="form-control form-control-sm bg-light border-dark" value="{{ old('validity_date', isset($owner->validity_date) ? $owner->validity_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Agreement Type</label>
                        <select name="agreement_type" class="form-control form-control-sm bg-light border-dark">
                            <option value="">Select Agreement Type</option>
                            <option value="agreement_with_ship_owner_directly" {{ old('agreement_type', $owner->agreement_type ?? '') == 'agreement_with_ship_owner_directly' ? 'selected' : '' }}>Agreement with Ship Owner Directly</option>
                            <option value="agreement_with_ship_owner_through_agent/chartered/third_party" {{ old('agreement_type', $owner->agreement_type ?? '') == 'agreement_with_ship_owner_through_agent/chartered/third_party' ? 'selected' : '' }}>Agreement via Agent/Chartered/Third Party</option>
                        </select>
                    </div>
                </div>

                {{-- Row 4: Uploads --}}
                <div class="form-row g-2 mt-2">
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Agreement (Form VII)</label>
                        <input type="file" class="form-control-file form-control-m border p-1 bg-light border-dark" name="agreement" accept="application/pdf">
                        @if(!empty($owner->agreement))
                            <small>Current: <a href="{{ url('storage/'.$owner->agreement) }}" target="_blank">View PDF</a></small>
                        @endif
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Supported by Manning or Manager Chain</label>
                        <input type="file" class="form-control-file form-control-m border p-1 bg-light border-dark" name="manager_chain_agreement" accept="application/pdf">
                        @if(!empty($owner->manager_chain_agreement))
                            <small>Current: <a href="{{ url('storage/'.$owner->manager_chain_agreement) }}" target="_blank">View PDF</a></small>
                        @endif
                    </div>
                    <div class="form-group col-md-3">
                        <label class="font-weight-bold small">Other Document (PDF Only) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control-file form-control-m border p-1 bg-light border-dark" name="other_document" accept="application/pdf">
                        @if(!empty($owner->other_document))
                            <small>Current: <a href="{{ url('storage/'.$owner->other_document) }}" target="_blank">View PDF</a></small>
                        @endif
                    </div>
                </div>
                <div class="form-group col-md-3">
                    <label class="font-weight-bold small text-danger">Note</label>
                    <div class="text-danger small">Upload only PDF file</div>
                </div>

                {{-- Submit Buttons --}}
                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-primary btn-sm mr-2">{{ isset($owner) ? 'Update' : 'Add' }}</button>
                    <a href="{{ url('/owner/form') }}" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection