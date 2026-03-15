@extends('layouts/app')

@section('title', 'Seafarers Document Type')
@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Manage Seafarers Document Type</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Seafarers Document Type List</h6>
    </div>
    <div class="card-body">
        @if (session('message'))
        <div class="alert alert-success" role="alert">
            {{ session('message') }}
        </div>
        @endif
        <div class="col text-right">
            <a href="{{route('seafarers_document_type.create')}}">Add Seafarers Document Type</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Course Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Course Name</th>
                        <th>Action</th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($seafarers_document_type as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->name}}</td>
                        <td>{{ isset($course_categories[$row->course_name]) ? $course_categories[$row->course_name] : ''}}</td>
                        <td>
                            <a href="{{route('seafarers_document_type.edit',['id'=>$row->id])}}" class="btn btn-info btn-sm">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
@endpush