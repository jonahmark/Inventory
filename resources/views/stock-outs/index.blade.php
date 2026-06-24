@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Stock Out (Issued Items)</h2>

    <a href="{{ route('stock-outs.create') }}" class="btn btn-primary">
        + Issue Stock
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th>Customer</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @forelse($stockOuts as $out)
            <tr>
                <td>{{ $out->product->name }}</td>
                <td>{{ $out->quantity }}</td>
                <td>{{ $out->customer ?? '-' }}</td>
                <td>{{ $out->issued_date }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">No stock issued yet</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection