@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Education List</h5>

    <a href="{{ route('admin.education.create') }}"
       class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Add Education
    </a>
</div>

<div class="d-flex justify-content-end mb-3">
    <form method="GET" action="{{ route('admin.education.index') }}" class="d-flex">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               class="form-control form-control-sm me-2"
               placeholder="Search Education">

        <button class="btn btn-sm btn-outline-primary me-2">
            <i class="bi bi-search"></i>
        </button>

        <a href="{{ route('admin.education.index') }}"
           class="btn btn-sm btn-outline-secondary">
            Reset
        </a>

    </form>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">

        <table class="table table-sm table-hover mb-0 align-middle table-fixed">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">#</th>
                    <th style="width: 35%;">Name (EN)</th>
                    <th style="width: 35%;">Name (HI)</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 160px;" class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($educations as $education)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td title="{{ $education->name_en }}">{{ $education->name_en }}</td>
                        <td title="{{ $education->name_hi }}">{{ $education->name_hi }}</td>
                        <td>
                            @if($education->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">

                            <a href="{{ route('admin.education.edit', $education) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.education.destroy', $education) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this Education?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-3">
                            No records found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

<div class="mt-3 d-flex justify-content-end">
    {{ $educations->links() }}
</div>

@endsection
