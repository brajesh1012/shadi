@extends('layouts.admin')

@section('content')

<h5 class="mb-3">Add State</h5>

<div class="card shadow-sm">

<div class="card-body">

<form method="POST"
      action="{{ route('admin.state.store') }}">

@csrf

<div class="row">


<div class="col-md-6 mb-3">

<label>Name (English)</label>

<input type="text"
       name="name_en"
       value="{{ old('name_en') }}"
       class="form-control">

@error('name_en')

<small class="text-danger">

{{ $message }}

</small>

@enderror

</div>



<div class="col-md-6 mb-3">

<label>Name (Hindi)</label>

<input type="text"
       name="name_hi"
       value="{{ old('name_hi') }}"
       class="form-control">

@error('name_hi')

<small class="text-danger">

{{ $message }}

</small>

@enderror

</div>



<div class="col-md-4 mb-3">

<label>Status</label>

<select name="status"
        class="form-control">

<option value="1"
{{ old('status') == '1' ? 'selected' : '' }}>

Active

</option>

<option value="0"
{{ old('status') == '0' ? 'selected' : '' }}>

Inactive

</option>

</select>

</div>


</div>



<button class="btn btn-primary">

Save

</button>


<a href="{{ route('admin.state.index') }}"
   class="btn btn-danger">

Back

</a>

</form>

</div>

</div>

@endsection
