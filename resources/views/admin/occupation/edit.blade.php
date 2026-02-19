@extends('layouts.admin')

@section('content')

<h5 class="mb-3">Edit Occupation</h5>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.occupation.update', $occupation) }}">
            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Name (English)</label>
                    <input type="text"
                           name="name_en"
                           value="{{ $occupation->name_en }}"
                           class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Name (Hindi)</label>
                    <input type="text"
                           name="name_hi"
                           value="{{ $occupation->name_hi }}"
                           class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1" {{ $occupation->status ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$occupation->status ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-primary">Update</button>
			<a href="{{ route('admin.occupation.index') }}"
			   class="btn btn-danger">
				Back
			</a>
        </form>

    </div>
</div>

@endsection
