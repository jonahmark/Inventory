<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;
    $totalProducts = Product::count();
    $totalStock = Product::sum('quantity');
    $totalValue = Product::sum(DB::raw('quantity * price'));

    $products = Product::where('name', 'like', "%{$search}%")
        ->orWhere('sku', 'like', "%{$search}%")
        ->get();
    

    return view('products.index', compact(
    'products',
    'search',
    'totalProducts',
    'totalStock',
    'totalValue'
));
}

    

public function create()
{
    $categories = Category::all();
    return view('products.create', compact('categories'));
}

    public function store(Request $request)
    {
        Product::create($request->all());
        return redirect()->route('products.index');
    }
    public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('products.edit', compact('product'));
}

public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);
    $product->update($request->all());

    return redirect()->route('products.index');
}

public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return redirect()->route('products.index');
}
}