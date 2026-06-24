@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Stock In (Received Items)</h2>

    <a href="{{ route('stock-ins.create') }}" class="btn btn-primary">
        + Add Stock
    </a>
</div>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Product</th>
            <th>Supplier</th>
            <th>Quantity</th>
            <th>Unit Cost</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @forelse($stockIns as $in)
            <tr>
                <td>{{ $in->product->name }}</td>
                <td>{{ $in->supplier->company_name }}</td>
                <td>{{ $in->quantity }}</td>
                <td>{{ $in->unit_cost }}</td>
                <td>{{ $in->received_date }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No stock received yet</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection