@extends('layouts.admin')

@section('content')

<h5 class="mb-3">Add Occupation</h5>

<div class="card shadow-sm">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.occupation.store') }}">
            @csrf

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Name (English)</label>
                    <input type="text" name="name_en" class="form-control">
                    @error('name_en') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Name (Hindi)</label>
                    <input type="text" name="name_hi" class="form-control">
                    @error('name_hi') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-primary">Save</button>
			 
			 <a href="{{ route('admin.occupation.index') }}"
			   class="btn btn-danger">
				Back
			</a>
        </form>

    </div>
</div>

@endsection
