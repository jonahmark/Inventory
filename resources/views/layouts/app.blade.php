<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">

    <a class="navbar-brand" href="{{ route('dashboard') }}">
        Inventory System
    </a>

    <div class="navbar-nav ms-3">

        <a class="nav-link text-white" href="{{ route('dashboard') }}">
            Dashboard
        </a>

        <a class="nav-link text-white" href="{{ route('products.index') }}">
            Products
        </a>

        <a class="nav-link text-white" href="{{ route('suppliers.index') }}">
            Suppliers
        </a>

        <a class="nav-link text-white" href="{{ route('stock-ins.index') }}">
            Stock In
        </a>

        <a class="nav-link text-white" href="{{ route('stock-outs.index') }}">
            Stock Out
        </a>

    </div>

    <div class="ms-auto">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>
    </div>

</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
