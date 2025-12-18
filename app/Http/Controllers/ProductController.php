<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        $products = Product::get();
        return view("products.index", compact("products"));
    }
    public function create(Request $request)
    {
        return view("products.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'detail' => 'required|min:5',
        ]);

        Product::create([
            'name' => $request->name,
            'detail' => $request->detail,
        ]);

        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    public function show(Request $request, $id)
    {
        $product = Product::find($id);
        return view('products.show', compact('product'));
    }
    public function edit(Request $request, $id)
    {
        $product = Product::find($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|min:3',
            'detail' => 'required|min:5',
        ]);


        $product = Product::findOrFail($id);

        $product->update([
            'name' => $request->name,
            'detail' => $request->detail,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }
}
