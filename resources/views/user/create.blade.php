@extends('layouts/app')

@section('title', 'Update User')
@section('content')
<style>
    .masked-input {
        font-family: 'Arial', sans-serif;
        font-size: 16px;
        -webkit-text-security: disc;
        /* Chrome, Safari, Edge */
        text-security: disc;
        /* Standard syntax */
    }
</style>
<div class="row">
    <div class="col">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add User</h6>

            </div>
            <div class="card-body">
                @if (session('message'))
                <div class="alert alert-success" role="alert">
                    {{ session('message') }}
                </div>
                @endif
                <form class="col-6" name="form-user" method="POST" action="{{route('user.store')}}" autocomplete="off">
                    @csrf
                    <div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{old('email')}}" placeholder="Email Id" autocomplete="off" required>
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="fname">First name</label>
                            <input name="fname" type="text" class="form-control @error('fname') is-invalid @enderror" autocomplete="off" id="fname" value="{{old('fname')}}" placeholder="First Name">
                            @error('fname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="lname">Last name</label>
                            <input name="lname" type="text" class="form-control @error('lname') is-invalid @enderror" autocomplete="off" id="lname" value="{{old('lname')}}" placeholder="Last Name">
                            @error('lname')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select name="role" class="form-control @error('role') is-invalid @enderror" id="role">
                                <option value="admin">Admin</option>
                                <option value="user" selected>User</option>
                            </select>
                            @error('role')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="Name">Password</label>
                            <input name="password" type="text" class="masked-input form-control @error('password') is-invalid @enderror" autocomplete="new-password" placeholder="Password" required>
                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong> 
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="Name">Confirm Password</label>
                            <input name="confirm_password" type="text" class="masked-input form-control @error('confirm_password') is-invalid @enderror" autocomplete="new-password" placeholder="Confirm Password" required>
                            @error('confirm_password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')

@endpush