<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        

        $search = $request->search;

        $products = Product::where('product_name', 'like', '%'.$search.'%')
                    ->get();
                    

        return view('product.index', compact('products', 'search'));
    }


    

    public function create()
    {
        $categories = category::all();

        return view('product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'stock' => 'required'
        ]);

        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock
        ]);

        return redirect()->route('products.index')
                            ->with('success', 'Data berhasil ditambahkan');
    }


    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('product.edit', compact('product', 'categories'));
    }


    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'stock' => 'required'
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock
        ]);

        return redirect()->route('product.index')
                            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('product.index')
                            ->with('success', 'Data berhasil dihapus');
    }




}
