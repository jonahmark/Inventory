<?php

namespace App\Http\Controllers;

use App\Models\Stockout;
use App\Models\Product;
use Illuminate\Http\Request;


class StockoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
public function index()
{
    $stockOuts = StockOut::with('product')->latest()->get();

    return view('stock-outs.index', compact('stockOuts'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $products = Product::all();

    return view('stock-outs.create', compact('products'));
}

    /**
     * Store a newly created resource in storage.
     */


public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'quantity' => 'required|integer|min:1',
        'issued_date' => 'required'
    ]);

    $product = Product::findOrFail($request->product_id);

    // ❗ CHECK STOCK BEFORE ISSUING
    if ($request->quantity > $product->quantity) {
        return back()->with('error', 'Not enough stock available!');
    }

    // Save stock out record
    StockOut::create($request->all());

    // Reduce product quantity
    $product->quantity -= $request->quantity;
    $product->save();

    return redirect()->route('stock-outs.index')
        ->with('success', 'Stock issued successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(Stockout $stockout)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stockout $stockout)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stockout $stockout)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stockout $stockout)
    {
        //
    }
    
}
