@extends('layouts.app')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>Issue Stock</h3>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('stock-outs.store') }}">
            @csrf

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

            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Customer</label>
                <input type="text" name="customer" class="form-control">
            </div>

            <div class="mb-3">
                <label>Issue Date</label>
                <input type="date" name="issued_date" class="form-control" required>
            </div>

            <button class="btn btn-success">Issue Stock</button>
            <a href="{{ route('stock-outs.index') }}" class="btn btn-secondary">Back</a>

        </form>

    </div>
</div>

@endsection