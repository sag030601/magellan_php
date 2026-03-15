@extends('layouts/app')

@section('title', 'Users')
@section('content')
<!-- Page Heading -->
<h1 class="h3 mb-2 text-gray-800">Manage users</h1>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">User List</h6>
    </div>
    <div class="card-body">
        @if (session('message'))
        <div class="alert alert-success" role="alert">
            {{ session('message') }}
        </div>
        @endif
        <div class="col text-right">
            <a href="{{route('user.create')}}">Add User</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Login</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Login</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Action</th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->email}}</td>
                        <td>{{ $user->fname}} {{ $user->lname}}</td>
                        <td>{{ $user->role }}</td>
                        <td><a href="{{route('user.edit',['id'=>$user->id])}}" class="btn btn-info btn-sm">Edit</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
    $('select[name="state"]').change(function() {
        const _this = this;
        $('select[name="city"]').empty();
        $('select[name="city"]').append($('<option>', {
            value: 'Loading',
            text: ' Loading...',
            selected: true
        }));
        axios.get('/ajax/city', {
            params: {
                stateId: _this.value
            }
        }).then(function(response) {
            console.log(response);
            $('select[name="city"] [value="Loading"]').remove()
            $('select[name="city"]').append($('<option>', {
                value: '',
                text: 'Select City',
                selected: true
            }));
            for (const iterator of response.data.city) {
                $('select[name="city"]').append($('<option>', {
                    value: iterator.id,
                    text: iterator.name
                }));
            }

        }).catch(function(error) {
            console.log(error);
        });
    });
</script>
@endpush