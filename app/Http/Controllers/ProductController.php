<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products= Product::simplePaginate(5);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $products=Product::all();
        $categories=Category::all();
        return view('products.create', compact('products', 'categories'))->with('info','The product is created successfully.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name'=>['bail','required','string','max:255'],
            'detail'=>['bail','required','string'],
            'price'=>['bail','required','numeric','min:0'],
            'sku'=>['bail','required','string','max:100','unique:products,sku'],
            'stock_quantity'=>['bail','required','integer','min:0'],
            'category_id'=>['bail','required','integer','exists:categories,id']
        ]);
        
        Product::create($validateData);
        
        return to_route('products.index')->with('info','The product is created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
        return view('products.show', compact('product'));
    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view("products.edit", compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
        $validateData=$request->validate([
            'name'=>['bail','required','string','max:255'],
            'description'=>['bail','required','string'],
            'price'=>['bail','required','numeric','min:0'],
            'sku'=>['bail','required','string','max:100','unique:products,sku,'.$product->id],
            'stock_quantity'=>['bail','required','integer','min:0'],
            'category_id'=>['bail','required','integer','exists:categories,id']
        ]);
        $product->update($validateData);
        return to_route('products.index')->with('info','The product is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return to_route('products.index')->with('info','The product is deleted successfully.');
    }
    public function search(Request $request)
    {
        $query = $request->input('query');

        $products = Product::where('name', 'like', '%' . $query . '%')
            ->orWhere('sku', 'like', '%' . $query . '%')
            ->simplePaginate(5);

        return view('products.index', compact('products'));
    }
}
