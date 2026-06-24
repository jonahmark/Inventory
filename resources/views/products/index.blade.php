@extends('layouts.app')

@section('content')
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5>Total Products</h5>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5>Total Stock</h5>
                <h2>{{ $totalStock }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-dark">
            <div class="card-body">
                <h5>Inventory Value</h5>
                <h2>${{ number_format($totalValue, 2) }}</h2>
            </div>
        </div>
    </div>

</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Products</h2>

    <a href="{{ route('products.create') }}" class="btn btn-primary">
        + Add Product
    </a>
</div>

<form action="{{ route('products.index') }}" method="GET" class="mb-4">
    <div class="input-group">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Search by product name or SKU..."
            value="{{ $search }}"
        >

        <button class="btn btn-success" type="submit">
            Search
        </button>
    </div>
</form>

@if($products->count())
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>

                        <p class="card-text">
                            <strong>SKU:</strong> {{ $product->sku }} <br>
                            <strong>Category:</strong> {{ $product->category->name ?? 'No Category' }} <br>
                            <strong>Qty:</strong> {{ $product->quantity }} <br>
                            <strong>Price:</strong> ${{ $product->price }}
                        </p>

                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p>No products found.</p>
@endif

@endsection