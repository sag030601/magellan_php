@extends('layouts/app')
@section('title', 'Add Seafarers Document Type')
@section('content')

<div class="row">
    <div class="col">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Add Seafarers Document Type</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('seafarers_document_type.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" id="name" aria-describedby="name" placeholder="Seafarers Document Type">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="course_name">Course Name</label>
                        <select name="course_name" id="course_name" 
                                class="form-control @error('course_name') is-invalid @enderror">
                            <option value="">Select Course</option>
                            @foreach ($course_categories as $category)
                                <option value="{{ $category->id }}" {{ old('course_name') == $category->id ? 'selected' : '' }}>
                                    {{ $category->option }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')

@endpush