@extends('layouts/app') @section('title', 'Users') @section('content')


<div class="row">
    <div class="col">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Availability Status - {{ $availability_status->name }}</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('availability_status.update',['id'=>$availability_status->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" value="{{ $availability_status->name }}" class="form-control @error('name') is-invalid @enderror" id="name" aria-describedby="name" placeholder="Name">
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
<form name="form-delete" action="{{route('availability_status.delete',['id'=>$availability_status->id])}}" method="post">
    @method('delete')
    @csrf
</form>
@endsection
@push('scripts')
<script>
    $('a#delete-record').on('click', function() {
        if (confirm('Are you Sure want to delete this Availability Status?')) {
            $('form[name="form-delete"]').submit();
        }
    });
</script>
@endpush