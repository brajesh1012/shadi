@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Gotra List</h5>

    <a href="{{ route('admin.gotra.create') }}"
       class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Add Gotra
    </a>
</div>

<div class="d-flex justify-content-end mb-3">
    <form method="GET" action="{{ route('admin.gotra.index') }}" class="d-flex">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               class="form-control form-control-sm me-2"
               placeholder="Search Gotra">

        <button class="btn btn-sm btn-outline-primary me-2">
            <i class="bi bi-search"></i>
        </button>

        <a href="{{ route('admin.gotra.index') }}"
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

        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th>Name (EN)</th>
                        <th>Name (HI)</th>
                        <th width="100">Status</th>
                        <th width="160" class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gotras as $gotra)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td title="{{ $gotra->name_en }}">{{ $gotra->name_en }}</td>
                            <td title="{{ $gotra->name_hi }}">{{ $gotra->name_hi }}</td>
                            <td>
                                @if($gotra->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">

                                <a href="{{ route('admin.gotra.edit', $gotra) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.gotra.destroy', $gotra) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this Gotra?')">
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
</div>

<div class="mt-3 d-flex justify-content-end">
    {{ $gotras->links() }}
</div>

@endsection
