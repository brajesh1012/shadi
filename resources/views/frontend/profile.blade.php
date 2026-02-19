@extends('layouts.frontend')

@section('content')


<div class="container py-5">


<div class="card shadow p-4">


<div class="row">


{{-- PHOTO --}}

<div class="col-md-4 text-center">


<img src="https://randomuser.me/api/portraits/{{ $id%2?'men':'women' }}/{{ $id+20 }}.jpg"

class="img-fluid rounded"

style="height:350px;object-fit:cover;">


<h5 class="mt-3">

Profile ID :

BV00{{$id}}

</h5>


<button class="btn btn-danger">

Express Interest ❤️

</button>

</div>



{{-- DETAILS --}}

<div class="col-md-8">


<h3>

{{ $id%2?'Rahul':'Priya' }} Vaishnav

</h3>


<hr>


<div class="row">


<div class="col-md-6">

<p>

<b>Age :</b>

{{ rand(23,32) }}

</p>


<p>

<b>Religion :</b>

Hindu

</p>


<p>

<b>Caste :</b>

Bairagi Vaishnav

</p>


<p>

<b>Occupation :</b>

Software Engineer

</p>

</div>



<div class="col-md-6">


<p>

<b>Education :</b>

B.Tech

</p>


<p>

<b>Location :</b>

Indore, Madhya Pradesh

</p>


<p>

<b>Height :</b>

5.7 Ft

</p>


<p>

<b>Marital Status :</b>

Unmarried

</p>


</div>


</div>



<hr>


<h5>

About Me ❤️

</h5>


<p>

Simple and family oriented person looking for life partner within samaj.

</p>



<h5>

Partner Preference ❤️

</h5>


<p>

Educated partner from Bairagi Vaishnav Samaj.

</p>


</div>

</div>

</div>

</div>

@endsection
