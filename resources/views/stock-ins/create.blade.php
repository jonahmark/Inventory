@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>Add Stock (Stock In)</h3>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('stock-ins.store') }}">
            @csrf

            {{-- Product --}}
            <div class="mb-3">
                <label>Product</label>
                <select name="product_id" class="form-control" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }} (Stock: {{ $product->quantity }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Supplier --}}
            <div class="mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control" required>
                    <option value="">Select Supplier</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">
                            {{ $supplier->company_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Quantity --}}
            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" required>
            </div>

            {{-- Unit Cost --}}
            <div class="mb-3">
                <label>Unit Cost</label>
                <input type="number" step="0.01" name="unit_cost" class="form-control" required>
            </div>

            {{-- Date --}}
            <div class="mb-3">
                <label>Received Date</label>
                <input type="date" name="received_date" class="form-control" required>
            </div>

            <button class="btn btn-success">
                Save Stock
            </button>

            <a href="{{ route('stock-ins.index') }}" class="btn btn-secondary">
                Back
            </a>

        </form>

    </div>
</div>

@endsection