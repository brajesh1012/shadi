@extends('layouts.admin')

@section('content')

<h4 class="mb-4">Dashboard Overview</h4>

{{-- STATS CARDS --}}
<div class="row g-4 mb-4">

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

{{-- GENERATE BIODATA PDF --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <h5 class="mb-3">📄 Generate Biodata PDF</h5>

        <form action="{{ route('admin.biodata.pdf') }}" method="GET" target="_blank">
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-bold">Select Profile</label>
                    <select name="profile_id" class="form-select" required>
                        <option value="">-- Choose Profile --</option>
                        {{-- Replace with DB query --}}
                        <option value="1">BV001 — Priya Vaishnav</option>
                        <option value="2">BV002 — Rahul Vaishnav</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-danger w-100">
                        📥 Generate Biodata PDF
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

@endsection