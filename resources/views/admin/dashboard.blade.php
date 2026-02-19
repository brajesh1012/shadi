@extends('layouts.admin')

@section('content')

<h4 class="mb-4">Dashboard Overview</h4>

<div class="row g-4">

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Profiles</h6>
                <h3>0</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Pending Approvals</h6>
                <h3>0</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6 class="text-muted">Total Interests</h6>
                <h3>0</h3>
            </div>
        </div>
    </div>

</div>

@endsection
