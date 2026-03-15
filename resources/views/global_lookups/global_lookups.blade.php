@extends('layouts/app')

@section('title', 'Global Lookup')
@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Manage Global Lookups</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Global Lookups List</h6>
    </div>
    <div class="card-body">
        @if (session('message'))
        <div class="alert alert-success" role="alert">
            {{ session('message') }}
        </div>
        @endif
        <div class="col text-right">
            <a href="{{route('create_global_lookups.create')}}">Add Global Lookup</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lookups as $lookup)
                        <tr>
                            <td>{{ $lookup->id }}</td>
                            <td>{{ $lookup->type }}</td>
                            <td>{{ $lookup->option }}</td>
                            <td>
                                <a href="{{ route('global_lookups.edit', ['id' => $lookup->id]) }}" class="btn btn-info btn-sm">Edit</a>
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