<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockOut;
use App\Models\StockIn;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::count();

        $suppliers = Supplier::count();

        $stockOuts = StockOut::count();

        $stockIns = StockIn::count();

        $lowStock = Product::where('quantity', '<=', 5)->count();

        // Only use this if your products table has a price column
        $inventoryValue = Product::sum(DB::raw('quantity * price'));

        return view('dashboard', compact(
            'products',
            'suppliers',
            'stockIns',
            'stockOuts',
            'lowStock',
            'inventoryValue'
        ));
    }
}
