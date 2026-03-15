@extends('layouts/app')

@section('title', 'Add Vessels')
@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Add Vessel</h6>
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
        <form class="needs-validation bg-light p-4 rounded shadow-sm compact-form" method="POST" action="{{ isset($vessel) ? url('/vessel/save/' . $vessel->id) : url('/vessel/save') }}" enctype="multipart/form-data">
            @csrf
            <h5 class="mt-3 mb-2 font-weight-bold text-primary">Section: Ship Details</h5>

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="employer" class="font-weight-bold">Employer</label>
                    <select name="employer" class="form-control form-control-sm bg-light border-dark" id="employer">
                        <option value="">Select Employer</option>
                        @foreach ($employers as $employer)
                            <option value="{{ $employer }}" 
                                {{ (isset($vessel) && $vessel->employer == $employer) ? 'selected' : '' }}>
                                {{ strtoupper(str_replace('_', ' ', $employer)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label for="ship_name" class="font-weight-bold">Name of ship <span class="text-danger">*</span></label>
                    <input name="ship_name" type="text" class="form-control form-control-sm bg-light border-dark"
                        id="ship_name"
                        list="shipsList"
                        value="{{ old('ship_name', $vessel->ship_name ?? '') }}">

                    <datalist id="shipsList">
                        @foreach ($ships as $ship)
                            <option value="{{ $ship }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div class="form-group col-md-3">
                    <label for="imo_number" class="font-weight-bold">IMO Number <span class="text-danger">*</span></label>
                    <input name="imo_number" type="text" class="form-control form-control-sm bg-light border-dark" id="imo_number" value="{{ old('imo_number', $vessel->imo_number ?? '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="official_number" class="font-weight-bold">Official Number</label>
                    <input name="official_number" type="text" class="form-control form-control-sm bg-light border-dark" id="official_number" value="{{ old('official_number', $vessel->official_number ?? '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="call_sign" class="font-weight-bold">Call Sign <span class="text-danger">*</span></label>
                    <input name="call_sign" type="text" class="form-control form-control-sm bg-light border-dark" id="call_sign" value="{{ old('call_sign', $vessel->call_sign ?? '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="gross_tonnage" class="font-weight-bold">Gross Tonnage <span class="text-danger">*</span></label>
                    <input name="gross_tonnage" type="text" class="form-control form-control-sm bg-light border-dark" id="gross_tonnage" value="{{ old('gross_tonnage', $vessel->gross_tonnage ?? '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="kilo_watt" class="font-weight-bold">Kilo Watt <span class="text-danger">*</span></label>
                    <input name="kilo_watt" type="text" class="form-control form-control-sm bg-light border-dark" id="kilo_watt" value="{{ old('kilo_watt', $vessel->kilo_watt ?? '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="ship_type" class="font-weight-bold">Ship Type <span class="text-danger">*</span></label>
                    <select name="ship_type" id="ship_type" class="form-control form-control-sm bg-light border-dark">
                        <option value="">Select Ship Type</option>
                        @foreach ($vesselType as $type)
                            <option value="{{ $type->id }}" 
                                {{ old('ship_type', $vessel->ship_type ?? '') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label for="ship_flag" class="font-weight-bold">Ship Flag <span class="text-danger">*</span></label>
                    <select name="ship_flag" id="ship_flag" class="form-control form-control-sm bg-light border-dark">
                        <option value="">Select Ship Flag</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" 
                                {{ old('ship_flag', $vessel->ship_flag ?? '') == $country->id ? 'selected' : '' }}>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-3">
                    <label for="sea_document" class="font-weight-bold">SEA <span class="text-danger">*</span></label>
                    <input type="file" class="form-control-file form-control- border p-2 bg-light border-dark" name="sea_document" id="sea_document" accept="application/pdf">
                    @if(!empty($vessel->sea_document))
                        <small><a href="{{ url('storage/'.$vessel->sea_document) }}" target="_blank">View PDF</a></small>
                    @endif
                </div>

                <div class="form-group col-md-3">
                    <label class="font-weight-bold d-block">SEA refer to CBA?</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="is_cba" id="is_cba_yes" value="1" {{ old('is_cba', $vessel->is_cba ?? '') == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_cba_yes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="is_cba" id="is_cba_no" value="0" {{ old('is_cba', $vessel->is_cba ?? '') == 0 ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_cba_no">No</label>
                    </div>
                </div>

                <div class="form-group col-md-3">
                    <label for="cba_document" class="font-weight-bold">CBA Document</label>
                    <input type="file" class="form-control-file form-control-sm border p-2 bg-light border-dark" name="cba_document" id="cba_document" accept="application/pdf">
                    @if(!empty($vessel->cba_document))
                        <small><a href="{{ url('storage/'.$vessel->cba_document) }}" target="_blank">View PDF</a></small>
                    @endif
                </div>
            </div>

            <h5 class="mt-3 mb-2 font-weight-bold text-primary">Section: P & I Details</h5>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="policy_number" class="font-weight-bold">P & I Policy Number <span class="text-danger">*</span></label>
                    <input name="policy_number" type="text" class="form-control form-control-sm bg-light border-dark" id="policy_number" value="{{ old('policy_number', $vessel->policy_number ?? '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="policy_validity" class="font-weight-bold">Policy Date <span class="text-danger">*</span></label>
                    <input name="policy_validity" type="date" class="form-control form-control-sm bg-light border-dark" id="policy_validity" value="{{ old('policy_validity', isset($vessel->policy_validity) ? $vessel->policy_validity->format('Y-m-d') : '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="policy_document" class="font-weight-bold">Policy Document</label>
                    <input type="file" class="form-control-file form-control-sm border p-2 bg-light border-dark" id="policy_document" name="policy_document" accept="application/pdf">
                    @if(!empty($vessel->policy_document))
                        <small><a href="{{ url('storage/'.$vessel->policy_document) }}" target="_blank">View PDF</a></small>
                    @endif
                </div>
            </div>

            <h5 class="mt-3 mb-2 font-weight-bold text-primary">Section: MLC Details</h5>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="mlc_certificate_number" class="font-weight-bold">MLC Certificate No.</label>
                    <input name="mlc_certificate_number" type="text" class="form-control form-control-sm bg-light border-dark" id="mlc_certificate_number" value="{{ old('mlc_certificate_number', $vessel->mlc_certificate_number ?? '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="mlc_issue_date" class="font-weight-bold">MLC Issue Date</label>
                    <input name="mlc_issue_date" type="date" class="form-control form-control-sm bg-light border-dark" id="mlc_issue_date" value="{{ old('mlc_issue_date', isset($vessel->mlc_issue_date) ? $vessel->mlc_issue_date->format('Y-m-d') : '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="mlc_certificate" class="font-weight-bold">MLC Certificate</label>
                    <input type="file" class="form-control-file form-control-sm border p-2 bg-light border-dark" name="mlc_certificate" id="mlc_certificate" accept="application/pdf">
                    @if(!empty($vessel->mlc_certificate))
                        <small><a href="{{ url('storage/'.$vessel->mlc_certificate) }}" target="_blank">View PDF</a></small>
                    @endif
                </div>

                <div class="form-group col-md-3">
                    <label for="financial_security_document_number" class="font-weight-bold">Financial Security No.</label>
                    <input name="financial_security_document_number" type="text" class="form-control form-control-sm bg-light border-dark" id="financial_security_document_number" value="{{ old('financial_security_document_number', $vessel->financial_security_document_number ?? '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="financial_security_document" class="font-weight-bold">Financial Security Doc</label>
                    <input type="file" class="form-control-file form-control-sm border p-2 bg-light border-dark" name="financial_security_document" id="financial_security_document" accept="application/pdf">
                    @if(!empty($vessel->financial_security_document))
                        <small><a href="{{ url('storage/'.$vessel->financial_security_document) }}" target="_blank">View PDF</a></small>
                    @endif
                </div>

                <div class="form-group col-md-3">
                    <label for="financial_security_document_validity" class="font-weight-bold">Financial Validity</label>
                    <input name="financial_security_document_validity" type="date" class="form-control form-control-sm bg-light border-dark" id="financial_security_document_validity" value="{{ old('financial_security_document_validity', isset($vessel->financial_security_document_validity) ? $vessel->financial_security_document_validity->format('Y-m-d') : '') }}">
                </div>

                <div class="form-group col-md-3">
                    <label for="dmlc_part_1" class="font-weight-bold">DMLC Part 1</label>
                    <input type="file" class="form-control-file form-control-sm border p-2 bg-light border-dark" name="dmlc_part_1" id="dmlc_part_1" accept="application/pdf">
                    @if(!empty($vessel->dmlc_part_1))
                        <small><a href="{{ url('storage/'.$vessel->dmlc_part_1) }}" target="_blank">View PDF</a></small>
                    @endif
                </div>

                <div class="form-group col-md-3">
                    <label for="dmlc_part_2" class="font-weight-bold">DMLC Part 2</label>
                    <input type="file" class="form-control-file form-control-sm border p-2 bg-light border-dark" name="dmlc_part_2" id="dmlc_part_2" accept="application/pdf">
                    @if(!empty($vessel->dmlc_part_2))
                        <small><a href="{{ url('storage/'.$vessel->dmlc_part_2) }}" target="_blank">View PDF</a></small>
                    @endif
                </div>
            </div>

            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary btn-sm mr-2">{{ isset($owner) ? 'Update' : 'Add' }}</button>
                <a href="{{ url('/owner/form') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>
@endsection