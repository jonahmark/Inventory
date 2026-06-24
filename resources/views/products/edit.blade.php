@extends('layouts.app')

@section('content')

<h2>Edit Product</h2>

<form method="POST" action="{{ route('products.update', $product->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <input type="text" name="name" class="form-control" value="{{ $product->name }}">
    </div>

    <div class="mb-3">
        <input type="text" name="sku" class="form-control" value="{{ $product->sku }}">
    </div>

    <div class="mb-3">
        <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}">
    </div>

    <div class="mb-3">
        <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}">
    </div>

    <div class="mb-3">
        <textarea name="description" class="form-control">{{ $product->description }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection