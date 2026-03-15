@extends('layouts/app') @section('title', 'Users') @section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Manage cities</h1>

<!-- DataTales country -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">City List</h6>
    </div>
    <div class="card-body">
        <form name="form-filter">
            <div class="row mb-3">
                <div class="col-md-3">
                    <select name="country_id" class="form-control" id="filterSelect">
                        <option value="">Country</option>
                        @foreach($countries as $country)
                        <option value="{{$country->id}}" {{Request::get('country_id')==$country->id?'selected':''}}>{{$country->name}}</option>
                        @endforeach
                    </select>

                </div>
                <div class="col-md-3">
                    <select name="state_id" class="form-control" id="filterSelect">
                        <option value="">State</option>
                        @foreach($states as $state)
                        <option value="{{$state->id}}" {{Request::get('state_id')==$state->id?'selected':''}}>{{$state->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 text-right">
                    <a href="{{route('city.create')}}?country_id={{Request::get('country_id')}}&state_id={{Request::get('state_id')}}">Add City</a>
                </div>
            </div>
        </form>
        @if($cities)
        <div class="table-responsive">
            <table class="table table-striped table-sm" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cities as $city)
                    <tr>
                        <td>{{ $city->id }}</td>
                        <td>{{ $city->name }}</td>
                        <td>
                            <a
                                href="{{ route('city.edit', $city->id) }}">Edit</a> |
                            <form
                                action="{{ route('city.delete', $city->id) }}"
                                method="POST"
                                style="display: inline-block">
                                @csrf @method('DELETE')
                                <a href="javascript:;" class="delete-city text-danger">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                </a>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $cities->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
@push('scripts')
<script>
    $('select[name="country_id"]').on('change', function() {
        $('form[name="form-filter"]').submit();
    });
    $('select[name="state_id"]').on('change', function() {
        $('form[name="form-filter"]').submit();
    });
    $('a.delete-city').on('click', function() {
        if (confirm('Are you sure want to delete this City?')) {
            $(this).parent().submit();
        }
    });
</script>
@endpush