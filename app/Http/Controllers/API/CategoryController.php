<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource .
     *
     *
     */
    public function index()
    {
        $categories = Category::all();
        return response()->json(
            [
                "message" => 'Categories retrieved successfully',
                'data' => $categories
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $category = new Category();
        $request->validate([
            'title' => 'required|string|min:3|max:255',
            'description' => 'required|string|min:3|max:255',
        ]);
        $category->title = $request->title;
        $category->description = $request->description;
        $category->save();
        return response()->json(
            [
                "message" => 'Category created successfully',
                'data' => $category
            ]
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::find($id);
        return response()->json([
            "message" => "Category Retrieved Successfully",
            "data" => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id);
        $request->validate([
            'title' => 'sometimes|string|min:3|max:255',
            'description' => 'sometimes|string|min:3|max:255',
        ]);
        $category->title = $request->title;
        $category->description = $request->description;
        $category->save();
        return response()->json([
            "message" => "Category Updated Successfully",
            "data" => $category
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);
        $category->delete();
        return response()->json([
            "message" => "Category Deleted Successfully",
            "data" => null
        ]);
    }
}
