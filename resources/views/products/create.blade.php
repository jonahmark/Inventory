@extends('layouts.app')

@section('content')

<h2>Add Product</h2>

<form method="POST" action="{{ route('products.store') }}">
    @csrf

    <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Product Name" required>
    </div>

    <div class="mb-3">
        <input type="text" name="sku" class="form-control" placeholder="SKU" required>
    </div>

    <div class="mb-3">
        <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
    </div>

    <div class="mb-3">
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
    </div>

    <div class="mb-3">
        <textarea name="description" class="form-control" placeholder="Description"></textarea>
    </div>
    <div class="mb-3">
    <select name="category_id" class="form-control" required>
        <option value="">Select Category</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach

    </select>
</div>

    <button class="btn btn-success">Save Product</button>
</form>

    

@endsection