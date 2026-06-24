<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $stockIns = StockIn::with(['product','supplier'])->latest()->get();

    return view('stock-ins.index', compact('stockIns'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $products = Product::all();
    $suppliers = Supplier::all();

    return view('stock-ins.create', compact('products', 'suppliers'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'supplier_id' => 'required',
        'quantity' => 'required|integer|min:1',
        'unit_cost' => 'required',
        'received_date' => 'required'
    ]);

    StockIn::create($request->all());

    $product = Product::findOrFail($request->product_id);
    $product->quantity += $request->quantity;
    $product->save();

    return redirect()->route('stock-ins.index')
        ->with('success', 'Stock added successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(StockIn $stockIn)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockIn $stockIn)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockIn $stockIn)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockIn $stockIn)
    {
        //
    }

    
}
