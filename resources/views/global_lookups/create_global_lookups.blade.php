@extends('layouts/app')
@section('title', 'Add Global Lookup')
@section('content')

<div class="row">
    <div class="col">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Global Lookup - {{ $lookup->name }}</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('global_lookups.save', $lookup->id ?? null) }}">
                    @csrf

                    <div class="form-group">
                        <label>Type</label>
                        <select name="type" class="form-control">
                            <option value="">-- Select Type --</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}" {{ old('type', $lookup->type ?? '') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Option</label>
                        <input type="text" name="option" value="{{ old('option', $lookup->option ?? '') }}" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ $lookup ? 'Update' : 'Create' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')

@endpush