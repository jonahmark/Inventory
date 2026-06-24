
@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Inventory Dashboard</h2>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Products</h5>
                    <h2>{{ $products }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
    <div class="card text-white bg-danger">
        <div class="card-body">
            <h5>Stock Out</h5>
            <h2>{{ $stockOuts }}</h2>
        </div>
    </div>
</div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Suppliers</h5>
                    <h2>{{ $suppliers }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5>Stock In</h5>
                    <h2>{{ $stockIns }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5>Low Stock</h5>
                    <h2>{{ $lowStock }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-4">

        <div class="col-md-12">
            <div class="card text-white bg-dark">
                <div class="card-body text-center">
                    <h4>Total Inventory Value</h4>
                    <h1>${{ number_format($inventoryValue, 2) }}</h1>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection

<script>
    setInterval(function () {
        window.location.reload();
    }, 10000); // refresh every 10 seconds
</script>