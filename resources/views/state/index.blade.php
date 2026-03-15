@extends('layouts/app') @section('title', 'Users') @section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Manage Location</h1>

<!-- DataTales country -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">State List</h6>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3">
                <form name="form-filter">
                    <select name="country_id" class="form-control" id="filterSelect">
                        <option value="">Country</option>
                        @foreach($countries as $country)
                        <option value="{{$country->id}}" {{Request::get('country_id')==$country->id?'selected':''}}>{{$country->name}}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="col-md-9 text-right">
                <a href="{{route('state.create')}}?country_id={{Request::get('country_id')}}">Add State</a>
            </div>
        </div>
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
                    @foreach($states as $state)
                    <tr>
                        <td>{{ $state->id }}</td>
                        <td>{{ $state->name }}</td>
                        <td>
                            <a
                                href="{{ route('state.edit', $state->id) }}">Edit</a> |
                            <form
                                action="{{ route('state.delete', $state->id) }}"
                                method="POST"
                                style="display: inline-block">
                                @csrf @method('DELETE')
                                <a class="text-danger" href="javascript:;">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                </a>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $states->links() }}
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $('select[name="country_id"]').on('change', function() {
        $('form[name="form-filter"]').submit();
    });
</script>
@endpush