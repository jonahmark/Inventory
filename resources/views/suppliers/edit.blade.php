@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Edit Supplier</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('suppliers.update',$supplier) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Company Name</label>
                <input
                    type="text"
                    name="company_name"
                    class="form-control"
                    value="{{ $supplier->company_name }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Contact Person</label>
                <input
                    type="text"
                    name="contact_person"
                    class="form-control"
                    value="{{ $supplier->contact_person }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="{{ $supplier->phone }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ $supplier->email }}">
            </div>

            <div class="mb-3">
                <label>Address</label>

                <textarea
                    name="address"
                    class="form-control">{{ $supplier->address }}</textarea>

            </div>

            <button class="btn btn-primary">
                Update Supplier
            </button>

            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection