<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Cache\Repository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return response()->json([
            'message'=>'get all products successfully!',
            'products'=>$products
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'=>'required|integer',
            'name'=>'required|string|max:100',
            'price'=>'required',
            'quantity'=>'required',
            'image'=>'nullable|file|mimes:jpg,png,jpeg,svg,webp|max:2048'
        ]);
        if($request->hasFile('image')){
            $path = $request->file('image')->store('products', 'public');
            $validated['image']=$path;
        }
        $product = Product::create($validated);
        return response()->json([
            'message'=>'Created product succeffully!',
            'product'=>$product
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        if($product){
            return response()->json([
                'message'=>'Get product by id success',
                'product'=>$product
            ], 200);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'=>'required|integer',
            'name'=>'required|string|max:100',
            'price'=>'required',
            'quantity'=>'required',
            'image'=>'nullable|file|mimes:jpg,png,jpeg,svg,webp|max:2048'
        ]);

        if($request->hasFile('image')){
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }else{
            unset($validated['image']);
        }

        $product ->update($validated);
        return response()->json([
            'message'=>'Updated product succeffully!',
            'product'=>$product
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return response()->json(['message'=>'Delete product successfull'],200);
    }
}
