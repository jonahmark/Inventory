@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>Add Supplier</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('suppliers.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Company Name</label>
                <input type="text" name="company_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Contact Person</label>
                <input type="text" name="contact_person" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>

            <button class="btn btn-success">
                Save Supplier
            </button>

            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

@endsection