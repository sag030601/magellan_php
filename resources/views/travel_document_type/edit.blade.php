@extends('layouts/app')
@section('title', 'Travel Document Type') 
@section('content')

<div class="row">
    <div class="col">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Travel Document Type - {{ $travel_document_type->name }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('travel_document_type.update',['id'=>$travel_document_type->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" value="{{ $travel_document_type->name }}" class="form-control @error('name') is-invalid @enderror" id="name" aria-describedby="name" placeholder="Name">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="javascript:;" id="delete-record" class="text-danger">Delete</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<form name="form-delete" action="{{route('travel_document_type.delete',['id'=>$travel_document_type->id])}}" method="post">
    @method('delete')
    @csrf
</form>
@endsection
@push('scripts')
<script>
    $('a#delete-record').on('click', function() {
        if (confirm('Are you Sure want to delete this Travel Document Type?')) {
            $('form[name="form-delete"]').submit();
        }
    });
</script>
@endpush