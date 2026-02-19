@extends('layouts.admin')

@section('content')

<h5 class="mb-3">

Edit City

</h5>


<div class="card shadow-sm">

<div class="card-body">


<form method="POST"
action="{{ route('admin.city.update',$city) }}">

@csrf
@method('PUT')


<div class="row">


{{-- STATE DROPDOWN --}}

<div class="col-md-4 mb-3">

<label>State</label>

<select name="state_id"
class="form-control">

<option value="">

Select State

</option>

@foreach($states as $id => $name)

<option value="{{ $id }}"

{{ old('state_id',$city->state_id)==$id ? 'selected':'' }}>

{{ $name }}

</option>

@endforeach

</select>


@error('state_id')

<small class="text-danger">

{{ $message }}

</small>

@enderror

</div>



{{-- CITY ENGLISH --}}

<div class="col-md-4 mb-3">

<label>Name (English)</label>

<input type="text"
name="name_en"
value="{{ old('name_en',$city->name_en) }}"
class="form-control">


@error('name_en')

<small class="text-danger">

{{ $message }}

</small>

@enderror

</div>



{{-- CITY HINDI --}}

<div class="col-md-4 mb-3">

<label>Name (Hindi)</label>

<input type="text"
name="name_hi"
value="{{ old('name_hi',$city->name_hi) }}"
class="form-control">


@error('name_hi')

<small class="text-danger">

{{ $message }}

</small>

@enderror

</div>



{{-- STATUS --}}

<div class="col-md-4 mb-3">

<label>Status</label>

<select name="status"
class="form-control">


<option value="1"

{{ old('status',$city->status)==1 ? 'selected':'' }}>

Active

</option>


<option value="0"

{{ old('status',$city->status)==0 ? 'selected':'' }}>

Inactive

</option>


</select>

</div>



</div>



<button class="btn btn-primary">

Update

</button>


<a href="{{ route('admin.city.index') }}"
class="btn btn-danger">

Back

</a>


</form>

</div>

</div>

@endsection
