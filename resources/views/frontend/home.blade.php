@extends('layouts.frontend')

@section('content')


{{-- HERO SLIDER --}}

<div id="heroSlider"
class="carousel slide"
data-bs-ride="carousel">


<div class="carousel-inner">


<div class="carousel-item active">

<div class="hero"

style="background-image:url('https://images.unsplash.com/photo-1606800052052-a08af7148866?q=80&w=2070');">

<div class="overlay"></div>

<div class="container h-100 d-flex align-items-center justify-content-center text-center text-white">

<div>

<h1>

Bairagi Vaishnav Samaj Matrimonial ❤️

</h1>

<p>

Find Perfect Life Partner Within Community

</p>

<a class="btn btn-warning">

Register Free

</a>

</div>

</div>

</div>

</div>


<div class="carousel-item">

<div class="hero"

style="background-image:url('https://images.unsplash.com/photo-1519741497674-611481863552');">

<div class="overlay"></div>

</div>

</div>

</div>

</div>

{{-- SEARCH CRITERIA --}}

<div class="container py-5">


<div class="card shadow-lg p-4">


<h4 class="text-center mb-4">

Search Your Perfect Match ❤️

</h4>


<form method="GET"

action="{{ route('search') }}">


<div class="row">


{{-- Looking For --}}

<div class="col-md-2">

<select name="gender"

class="form-control">

<option value="">

Looking For

</option>

<option value="Bride">

Bride

</option>

<option value="Groom">

Groom

</option>

</select>

</div>



{{-- AGE FROM --}}

<div class="col-md-2">

<input type="number"

name="age_from"

class="form-control"

placeholder="Age From">

</div>



{{-- AGE TO --}}

<div class="col-md-2">

<input type="number"

name="age_to"

class="form-control"

placeholder="Age To">

</div>



{{-- STATE --}}

<div class="col-md-2">

<select name="state"

class="form-control">

<option>

State

</option>

<option>

Madhya Pradesh

</option>

<option>

Gujarat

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

<option>

Indore

</option>

<option>

Ujjain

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


{{-- PROFILES --}}

<div class="container py-5">

<h3 class="text-center mb-4">

Latest Bride & Groom Profiles ❤️

</h3>


<div class="row">


@for($i=1;$i<=6;$i++)

<div class="col-md-6 mb-4">


<div class="card shadow p-3">


<div class="row">


<div class="col-md-4 text-center">


<img src="https://randomuser.me/api/portraits/{{ $i%2?'men':'women' }}/{{ $i+20 }}.jpg"

class="img-fluid rounded"

style="height:180px;object-fit:cover;">


<a class="btn btn-danger btn-sm mt-2">

Express Interest

</a>

</div>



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

Indore, MP

</li>

</ul>


<div class="bg-light p-2 rounded">

<b>Partner Preference :</b>

Looking educated partner from samaj.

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

</div>



{{-- SUCCESS STORIES --}}

<div class="bg-light py-5">

<div class="container">

<h3 class="text-center">

Success Stories ❤️

</h3>


<div class="row mt-4">


@for($i=1;$i<=3;$i++)

<div class="col-md-4">


<div class="card shadow">


<img src="https://picsum.photos/500/300?random={{$i}}"

style="height:220px;object-fit:cover;">


<div class="card-body">


<h5>

Couple {{$i}}

</h5>


<p>

Married through Bairagi Vaishnav Matrimonial.

</p>

</div>

</div>

</div>

@endfor


</div>

</div>

</div>



{{-- TESTIMONIALS --}}

<div class="container py-5 text-center">

<h3>

Member Testimonials ⭐⭐⭐⭐⭐

</h3>


<div class="row mt-4">


<div class="col-md-4">

<p>

Very trusted matrimonial platform.

</p>

<b>

Vaishnav Family

</b>

</div>


<div class="col-md-4">

<p>

Easy profile search.

</p>

<b>

Mahesh Ji

</b>

</div>


<div class="col-md-4">

<p>

Highly recommended.

</p>

<b>

Indore Samaj

</b>

</div>


</div>

</div>



{{-- SAMAJ NEWS --}}

<div class="bg-light py-5">

<div class="container">

<h3 class="text-center">

Samaj News & Events 🪔

</h3>


<div class="row mt-4">


<div class="col-md-4">

<div class="card shadow p-3">

<h5>

Vaishnav Sammelan

</h5>

<p>

Indore Annual Sammelan 2026.

</p>

</div>

</div>


<div class="col-md-4">

<div class="card shadow p-3">

<h5>

Mass Marriage

</h5>

<p>

Community Wedding Function.

</p>

</div>

</div>


<div class="col-md-4">

<div class="card shadow p-3">

<h5>

Youth Meet

</h5>

<p>

Networking Event.

</p>

</div>

</div>


</div>

</div>

</div>



{{-- MEDIA GALLERY --}}

<div class="container py-5">

<h3 class="text-center">

Samaj Media Gallery 📸

</h3>


<div class="row mt-4">


@for($i=1;$i<=8;$i++)

<div class="col-md-3 mb-4">


<div class="card shadow">


<img src="https://picsum.photos/400/300?random={{$i+10}}"

style="height:200px;object-fit:cover;">


<div class="card-body text-center">

Sammelan {{$i}}

</div>

</div>

</div>

@endfor


</div>

</div>



@endsection
