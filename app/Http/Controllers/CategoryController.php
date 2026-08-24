<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return response()->json([
            'mesaage'=>"Get all categories succesfuly",
            'categories'=>$categories
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required|string|max:100',
        ]);

        $category = Category::create($validated);
        return response()->json([
            'message'=>'Created category sucessfully!',
            'category'=>$category
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return response()->json([
            'message'=>'Get category by id successfully!',
            'category'=>$category,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $category->update($validated);
        return response()->json([
            'message'=>'Updated category successfully!',
            'category'=>$category,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json([
            'message'=>'Deleted category successfully',
        ], 200);
    }
}
