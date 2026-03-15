@extends('layouts/app')

@section('title', 'Owner/Principal')
@section('content')
<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Owners/Principle List</h6>
        <a href="owner/form" class="btn btn-primary btn-sm">Add Owner/Principle</a>
    </div>
</div>
<div class="card-body">
        @if (count($owners) > 0)
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-sm" id="dataTable" style="font-size: 10px;">
                <thead class="thead-light">
                    <tr>
                        <th>Name Of Employer</th>
                        <th>Email</th>
                        <th>Registered ship owner Address</th>
                        <th>Contact</th>
                        <th>Validity Type</th>
                        <th>Validity Date</th>
                        <th>Agreement Type</th>
                        <th>Agreement</th>
                        <th>Manning Agreement</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($owners as $owner)
                        <tr>
                            <td>{{ strtoupper($owner->principle_name?? 'NA') }}</td>
                            <td>{{ $owner->email }}</td>
                            <td>{{ strtoupper($owner->registered_ship_owner_address ?? 'NA')}}</td>
                            <td>{{$owner->contact_number}}</td>
                            <td>{{strtoupper(str_replace('_',' ',$owner->validity_type) ?? 'NA')}}</td>
                            <td>{{$owner->validity_date}}</td>
                            <td>
                                @if ($owner->agreement)
                                    <a href="{{ url('storage/'.$owner->agreement) }}" class="text-success" target="_blank" download>Download</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if ($owner->manager_chain_agreement)
                                    <a href="{{ url('storage/'.$owner->manager_chain_agreement) }}" class="text-success" target="_blank" download>Download</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if ($owner->other_document)
                                    <a href="{{ url('storage/'.$owner->other_document) }}" class="text-success" target="_blank" download>Download</a>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('owner.edit', $owner->id) }}" class="text-primary">
                                    Edit
                                </a>
                                
                                @if(auth()->user()->role == "admin")
                                    <a href="{{ route('owner.delete', $owner->id) }}" class="text-danger">
                                        Delete
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{$owners->links()}}
        </div>
        @else
            <p>No Result</p>
        @endif
    </div>

@endsection