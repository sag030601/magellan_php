@extends('layouts/app')

@section('title', 'Update User')
@section('content')
<div class="row">
    <div class="col">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Update User</h6>
            </div>
            <div class="card-body">
                @if(empty($user))
                <p>User does not exist</p>
                @else

                <form class="col-6" name="form-edit-candidate" method="POST" action="{{route('user.update',['id'=>$user->id])}}" autocomplete="off">
                    @method('put')
                    @csrf
                    <div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="email" class="form-control" autocomplete="off" value="{{$user->email}}" disabled>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-group">
                            <label for="fname">First name</label>
                            <input name="fname" type="text" class="form-control @error('fname') is-invalid @enderror" autocomplete="off" id="fname" value="{{$user->fname}}">
                            @error('fname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="lname">Last name</label>
                            <input name="lname" type="text" class="form-control @error('lname') is-invalid @enderror" autocomplete="off" id="lname" value="{{$user->lname}}">
                            @error('lname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select name="role" class="form-control @error('role') is-invalid @enderror" id="role">
                                <option value="admin" {{$user->role=='admin'?'selected':''}}>Admin</option>
                                <option value="user" {{$user->role=='user'?'selected':''}}>User</option>
                            </select>
                            @error('role')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="Name">Password</label>
                            <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" autocomplete="off">
                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="Name">Confirm Password</label>
                            <input name="confirm_password" type="password" class="form-control @error('confirm_password') is-invalid @enderror" autocomplete="off">
                            @error('confirm_password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="javascript:;" id="delete-user" class="text-danger">Delete</a>
                        </div>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
<form name="form-user-delete" action="{{route('user.delete',['id'=>$user->id])}}" method="post">
    @method('delete')
    @csrf
</form>
@endsection
@push('scripts')
<script>
    $('a#delete-user').on('click', function() {
        if (confirm('Are you Sure want to delete this user?')) {
            $('form[name="form-user-delete"]').submit();
        }
    });
</script>
@endpush