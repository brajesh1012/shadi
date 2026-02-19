@extends('layouts.frontend')

@section('content')


{{-- SEARCH FILTER HEADER --}}

<div class="bg-light py-4 border-bottom">


<div class="container">


<form method="GET"

action="{{ route('search') }}">


<div class="row g-2 align-items-center">


{{-- Gender --}}

<div class="col-md-2">

<select name="gender"

class="form-control">

<option value="">

Looking For

</option>

<option value="Bride"

{{ request('gender')=='Bride'?'selected':'' }}>

Bride

</option>


<option value="Groom"

{{ request('gender')=='Groom'?'selected':'' }}>

Groom

</option>

</select>

</div>



{{-- AGE FROM --}}

<div class="col-md-2">

<input type="number"

name="age_from"

class="form-control"

placeholder="Age From"

value="{{ request('age_from') }}">

</div>



{{-- AGE TO --}}

<div class="col-md-2">

<input type="number"

name="age_to"

class="form-control"

placeholder="Age To"

value="{{ request('age_to') }}">

</div>



{{-- STATE --}}

<div class="col-md-2">

<select name="state"

class="form-control">

<option>

State

</option>

<option

{{ request('state')=='MP'?'selected':'' }}>

MP

</option>

</select>

</div>



{{-- CITY --}}

<div class="col-md-2">

<select name="city"

class="form-control">

<option>

City

</option>

<option

{{ request('city')=='Indore'?'selected':'' }}>

Indore

</option>

</select>

</div>



{{-- SUBMIT --}}

<div class="col-md-2">

<button

class="btn btn-danger w-100">

Search

</button>

</div>


</div>


</form>

</div>

</div>



{{-- SEARCH RESULT PROFILES --}}

<div class="container py-5">


<h4 class="mb-4">

Search Results ❤️

</h4>



<div class="row">


@for($i=1;$i<=8;$i++)

<div class="col-md-6 mb-4">


<div class="card shadow p-3">


<div class="row">


{{-- PHOTO --}}

<div class="col-md-4 text-center">


<img src="https://randomuser.me/api/portraits/{{ $i%2?'men':'women' }}/{{ $i+20 }}.jpg"

class="img-fluid rounded"

style="height:180px;object-fit:cover;">


<a class="btn btn-danger btn-sm mt-2">

Express Interest

</a>

</div>



{{-- DETAILS --}}

<div class="col-md-8">


<ul class="list-unstyled">


<li>

<b>Profile ID :</b>

BV00{{$i}}

</li>


<li>

<b>Name :</b>

{{ $i%2?'Rahul':'Priya' }} Vaishnav

</li>


<li>

<b>Age :</b>

{{ rand(23,32) }} Years

</li>


<li>

<b>Caste :</b>

Bairagi Vaishnav

</li>


<li>

<b>Occupation :</b>

Software Engineer

</li>


<li>

<b>Location :</b>

Indore , MP

</li>


</ul>


<div class="bg-light p-2 rounded">

<b>Partner Preference :</b>

Looking educated partner.

</div>


<a href="{{ route('profile.view',$i) }}"

class="btn btn-outline-primary btn-sm">

View Profile

</a>


</div>


</div>

</div>

</div>

@endfor


</div>


{{-- PAGINATION DUMMY --}}

<div class="text-center mt-4">

<nav>

<ul class="pagination justify-content-center">


<li class="page-item">

<a class="page-link">

Previous

</a>

</li>


<li class="page-item active">

<a class="page-link">

1

</a>

</li>


<li class="page-item">

<a class="page-link">

2

</a>

</li>


<li class="page-item">

<a class="page-link">

Next

</a>

</li>


</ul>

</nav>

</div>



</div>

@endsection
