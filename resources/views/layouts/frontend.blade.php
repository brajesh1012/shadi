<!DOCTYPE html>
<html>

<head>

<title>Bairagi Vaishnav Samaj Matrimonial</title>

<meta name="viewport"
content="width=device-width,initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

/* HERO */

.hero{

height:95vh;

background-size:cover;

background-position:center;

position:relative;

}

.overlay{

background:rgba(0,0,0,.50);

position:absolute;

width:100%;
height:100%;

}

/* Sticky Navbar */

.navbar{

position:sticky;

top:0;

z-index:9999;

}

</style>

</head>

<body>


{{-- NAVBAR --}}

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">


<a class="navbar-brand"

href="{{ route('home') }}">

🪔 Bairagi Vaishnav Samaj

</a>


<button class="navbar-toggler"

data-bs-toggle="collapse"

data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>


<div class="collapse navbar-collapse"

id="menu">


<ul class="navbar-nav ms-auto align-items-center">


<li class="nav-item">

<a class="nav-link"

href="#">

{{ session('lang')=='hi'
?'होम'
:'Home' }}

</a>

</li>


<li class="nav-item">

<a class="nav-link"

href="#">

{{ session('lang')=='hi'
?'प्रोफाइल खोजें'
:'Search Profiles' }}

</a>

</li>


<li class="nav-item">

<a class="nav-link"

href="#">

{{ session('lang')=='hi'
?'समाचार'
:'News' }}

</a>

</li>



{{-- LANGUAGE DROPDOWN --}}

<li class="nav-item dropdown ms-3">

<a class="btn btn-light dropdown-toggle"

data-bs-toggle="dropdown">

🌐 Language

</a>


<ul class="dropdown-menu">


<li>

<a class="dropdown-item"

href="{{ route('lang.switch','en') }}">

English

</a>

</li>


<li>

<a class="dropdown-item"

href="{{ route('lang.switch','hi') }}">

हिंदी

</a>

</li>


</ul>

</li>



<li class="nav-item ms-2">

<a class="btn btn-warning btn-sm">

Register

</a>

</li>


</ul>

</div>

</div>

</nav>



@yield('content')


<footer class="bg-dark text-white text-center p-4 mt-5">

© {{ date('Y') }}

Bairagi Vaishnav Samaj Matrimonial

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
