@extends('layouts/app') @section('title', 'Users') @section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Manage City</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">City - {{ $city->name }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('city.update',['id'=>$city->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" value="{{ $city->name }}" class="form-control @error('name') is-invalid @enderror" id="name" aria-describedby="name" placeholder="Enter City">
                @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
@endpush