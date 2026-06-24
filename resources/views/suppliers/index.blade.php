@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Suppliers</h2>

    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
        + Add Supplier
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Company</th>
            <th>Contact Person</th>
            <th>Phone</th>
            <th>Email</th>
            <th width="180">Actions</th>
        </tr>
    </thead>

    <tbody>

    @forelse($suppliers as $supplier)

        <tr>

            <td>{{ $supplier->company_name }}</td>

            <td>{{ $supplier->contact_person }}</td>

            <td>{{ $supplier->phone }}</td>

            <td>{{ $supplier->email }}</td>

            <td>

                <a href="{{ route('suppliers.edit',$supplier) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('suppliers.destroy',$supplier) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="5" class="text-center">
                No suppliers found.
            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection