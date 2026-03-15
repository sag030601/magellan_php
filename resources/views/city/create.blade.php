@extends('layouts/app') @section('title', 'Users') @section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Manage City</h1>

<!-- DataTales state -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Add City</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('city.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Country</label>
                <select name="country_id" class="form-control @error('country_id') is-invalid @enderror" id="filterSelect">
                    <option value="">Country</option>
                    @foreach($countries as $country)
                    <option value="{{$country->id}}" {{Request::get('country_id')==$country->id?'selected':''}}>{{$country->name}}</option>
                    @endforeach
                </select>
                @error('country_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <div class="form-group">
                <label for="name">State</label>
                <select name="state_id" class="form-control @error('state_id') is-invalid @enderror" id="filterSelect">
                    <option value="">State</option>
                    @foreach($states as $state)
                    <option value="{{$state->id}}" {{Request::get('state_id')==$state->id?'selected':''}}>{{$state->name}}</option>
                    @endforeach
                </select>
                @error('state_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            @if(Request::get("state_id"))
            <div class="form-group">
                <label for="name">City Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" id="name" aria-describedby="name" placeholder="City Name">
                @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Add</button>
            @endif
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $('select[name="country_id"]').on('change', function() {
        window.location = '/city/create?country_id=' + $(this).val();
    });
    $('select[name="state_id"]').on('change', function() {
        window.location = '/city/create?country_id={{Request::get("country_id")}}&state_id=' + $(this).val();
    });
</script>
@endpush